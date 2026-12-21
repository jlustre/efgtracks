<?php

namespace App\Services\Finance;

use App\Models\Finance\BusinessProfile;
use App\Models\Finance\Expense;
use App\Models\Finance\FinancialAuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ExpenseService
{
    public function create(BusinessProfile $profile, User $actor, array $data): Expense
    {
        return DB::transaction(function () use ($profile, $actor, $data): Expense {
            $amount = $this->decimalAmount($data['amount'] ?? 0);
            $percent = max(0, min(100, (float) ($data['business_use_percent'] ?? 100)));
            $businessAmount = round($amount * $percent / 100, 4);

            $expense = Expense::query()->create([
                ...$data,
                'business_profile_id' => $profile->id,
                'created_by' => $actor->id,
                'updated_by' => $actor->id,
                'amount' => $amount,
                'business_use_percent' => $percent,
                'business_amount' => $businessAmount,
                'personal_amount' => round($amount - $businessAmount, 4),
                'expense_number' => $data['expense_number'] ?? $this->nextExpenseNumber($profile),
                'status' => $data['status'] ?? 'paid',
            ]);

            $this->audit($profile, $actor, $expense, 'created', null, $expense->getAttributes());

            return $expense;
        });
    }

    public function update(Expense $expense, User $actor, array $data): Expense
    {
        return DB::transaction(function () use ($expense, $actor, $data): Expense {
            if ($expense->voided_at !== null) {
                throw new \DomainException('A voided expense cannot be changed.');
            }

            $before = $expense->getAttributes();
            $amount = $this->decimalAmount($data['amount'] ?? $expense->amount);
            $percent = max(0, min(100, (float) ($data['business_use_percent'] ?? $expense->business_use_percent)));
            $businessAmount = round($amount * $percent / 100, 4);

            $expense->update([
                ...$data,
                'updated_by' => $actor->id,
                'amount' => $amount,
                'business_use_percent' => $percent,
                'business_amount' => $businessAmount,
                'personal_amount' => round($amount - $businessAmount, 4),
            ]);

            $this->audit(
                $expense->businessProfile,
                $actor,
                $expense,
                'updated',
                $before,
                $expense->getAttributes(),
            );

            return $expense->refresh();
        });
    }

    public function void(Expense $expense, User $actor, string $reason): Expense
    {
        return DB::transaction(function () use ($expense, $actor, $reason): Expense {
            if ($expense->voided_at !== null) {
                throw new \DomainException('The expense is already voided.');
            }

            $before = $expense->getAttributes();
            $expense->update([
                'status' => 'void',
                'voided_at' => now(),
                'voided_by' => $actor->id,
                'updated_by' => $actor->id,
                'void_reason' => $reason,
            ]);

            $this->audit($expense->businessProfile, $actor, $expense, 'voided', $before, $expense->getAttributes());

            return $expense->refresh();
        });
    }

    private function nextExpenseNumber(BusinessProfile $profile): string
    {
        $year = now()->format('Y');
        $count = Expense::withTrashed()
            ->where('business_profile_id', $profile->id)
            ->whereYear('created_at', $year)
            ->count();

        return 'EXP-'.$year.'-'.str_pad((string) ($count + 1), 5, '0', STR_PAD_LEFT);
    }

    private function decimalAmount(mixed $amount): float
    {
        return round((float) $amount, 4);
    }

    private function audit(
        BusinessProfile $profile,
        User $actor,
        Expense $expense,
        string $action,
        ?array $before,
        ?array $after,
    ): void {
        FinancialAuditLog::query()->create([
            'business_profile_id' => $profile->id,
            'user_id' => $actor->id,
            'affected_type' => Expense::class,
            'affected_id' => $expense->id,
            'action' => $action,
            'before' => $before,
            'after' => $after,
            'ip_address' => request()?->ip(),
        ]);
    }
}
