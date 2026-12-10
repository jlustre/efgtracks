<?php

namespace App\Livewire;

use App\Models\User;
use App\Services\Communication\BroadcastService;
use App\Services\DownlineHierarchyService;
use Livewire\Attributes\On;
use Livewire\Component;

class DownlineBulkAnnouncementModal extends Component
{
    public bool $show = false;

    /** @var list<array{id: int, name: string}> */
    public array $targets = [];

    public string $title = '';

    public string $body = '';

    public string $priority = 'important';

    public bool $sent = false;

    public int $recipientCount = 0;

    #[On('open-bulk-announcement-modal')]
    public function open(array $memberIds = []): void
    {
        abort_unless(auth()->user()?->can('send broadcast'), 403);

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

    public function send(BroadcastService $broadcasts): void
    {
        abort_unless(auth()->user()?->can('send broadcast'), 403);

        $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'priority' => ['required', 'string', 'in:'.implode(',', array_keys(config('communication-hub.priorities', [])))],
            'targets' => ['required', 'array', 'min:1'],
        ]);

        $broadcast = $broadcasts->send(auth()->user(), [
            'title' => $this->title,
            'body' => $this->body,
            'priority' => $this->priority,
            'audience_type' => 'users',
            'audience_config' => ['user_ids' => collect($this->targets)->pluck('id')->all()],
        ]);

        $this->recipientCount = $broadcast->recipient_count;
        $this->sent = true;
    }

    private function resetForm(): void
    {
        $this->targets = [];
        $this->title = '';
        $this->body = '';
        $this->priority = 'important';
        $this->sent = false;
        $this->recipientCount = 0;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.downline-bulk-announcement-modal', [
            'priorities' => config('communication-hub.priorities', []),
        ]);
    }
}
