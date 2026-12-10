<?php

namespace App\Livewire;

use App\Models\User;
use App\Services\CfmManagementService;
use App\Services\DownlineHierarchyService;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;

class DownlineBulkCfmModal extends Component
{
    public bool $show = false;

    /** @var list<array{id: int, name: string}> */
    public array $targets = [];

    public ?int $cfmId = null;

    public string $reason = '';

    /** @var list<array{name: string, success: bool, message: string}> */
    public array $results = [];

    #[On('open-bulk-cfm-modal')]
    public function open(array $memberIds = []): void
    {
        abort_unless(auth()->user()?->canAccessCfmManagement(), 403);

        $this->resetForm();
        $this->targets = app(DownlineHierarchyService::class)
            ->resolveVisibleMembers(auth()->user(), array_map('intval', $memberIds))
            ->map(fn (User $user) => ['id' => $user->id, 'name' => $user->name])
            ->values()
            ->all();

        $this->show = true;
    }

    public function removeTarget(int $id): void
    {
        $this->targets = collect($this->targets)->reject(fn (array $target) => $target['id'] === $id)->values()->all();
    }

    public function close(): void
    {
        $this->show = false;
        $this->resetForm();
    }

    public function assign(CfmManagementService $cfmManagement): void
    {
        abort_unless(auth()->user()?->canAccessCfmManagement(), 403);

        $this->validate([
            'cfmId' => ['required', 'integer'],
            'targets' => ['required', 'array', 'min:1'],
        ]);

        $viewer = auth()->user();
        $results = [];

        foreach ($this->targets as $target) {
            try {
                $cfmManagement->assignAssociate($viewer, [
                    'associate_id' => $target['id'],
                    'cfm_id' => $this->cfmId,
                    'reason' => $this->reason !== '' ? $this->reason : null,
                    'require_cfm_approval' => true,
                ]);

                $results[] = ['name' => $target['name'], 'success' => true, 'message' => 'CFM assignment sent.'];
            } catch (ValidationException $exception) {
                $results[] = ['name' => $target['name'], 'success' => false, 'message' => collect($exception->errors())->flatten()->first() ?? 'Could not assign a CFM.'];
            }
        }

        $this->results = $results;
        $this->targets = [];
    }

    private function resetForm(): void
    {
        $this->targets = [];
        $this->cfmId = null;
        $this->reason = '';
        $this->results = [];
        $this->resetValidation();
    }

    public function render(CfmManagementService $cfmManagement)
    {
        $cfms = auth()->user()?->canAccessCfmManagement()
            ? $cfmManagement->accessibleCfms(auth()->user())
            : collect();

        return view('livewire.downline-bulk-cfm-modal', ['cfms' => $cfms]);
    }
}
