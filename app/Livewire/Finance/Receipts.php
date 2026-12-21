<?php

namespace App\Livewire\Finance;

use App\Models\Finance\BusinessProfile;
use App\Models\Finance\ExpenseAttachment;
use App\Models\Finance\ReceiptInbox;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithFileUploads;

class Receipts extends Component
{
    use WithFileUploads;

    public $files = [];

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('finance.receipts.manage'), 403);
    }

    public function upload(): void
    {
        $this->validate([
            'files.*' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf,heic', 'max:10240'],
        ]);

        $profile = $this->profile();
        foreach ($this->files as $file) {
            $path = $file->store('finance/receipts/inbox/'.$profile->id, 'local');
            ReceiptInbox::query()->create([
                'business_profile_id' => $profile->id,
                'uploaded_by' => auth()->id(),
                'disk' => 'local',
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
                'processing_status' => 'pending',
            ]);
        }
        $this->reset('files');
        $this->dispatch('notify', message: 'Receipts uploaded to the private inbox.');
    }

    public function archive(int $receiptId): void
    {
        $receipt = ReceiptInbox::query()->where('business_profile_id', $this->profile()->id)->findOrFail($receiptId);
        $receipt->update(['processing_status' => 'archived']);
    }

    private function profile(): BusinessProfile
    {
        return BusinessProfile::query()->where('user_id', auth()->id())->firstOrFail();
    }

    public function render(): View
    {
        $profile = $this->profile();

        return view('livewire.finance.receipts', [
            'inbox' => ReceiptInbox::query()
                ->where('business_profile_id', $profile->id)
                ->where('processing_status', '!=', 'archived')
                ->latest()
                ->get(),
            'attachments' => ExpenseAttachment::query()
                ->whereHas('expense', fn ($query) => $query->where('business_profile_id', $profile->id))
                ->latest()
                ->limit(100)
                ->get(),
        ])->layout('layouts.app');
    }
}
