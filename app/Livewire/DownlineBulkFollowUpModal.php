<?php

namespace App\Livewire;

use App\Models\Task;
use App\Models\TaskCategory;
use App\Models\User;
use App\Services\DownlineHierarchyService;
use App\Services\TaskAssignmentService;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;

class DownlineBulkFollowUpModal extends Component
{
    public bool $show = false;

    /** @var list<array{id: int, name: string}> */
    public array $targets = [];

    public string $title = '';

    public string $notes = '';

    public ?string $dueDate = null;

    public string $priority = 'medium';

    public ?int $assigneeId = null;

    public string $assigneeSearch = '';

    public bool $assigneePickerOpen = false;

    /** @var list<array{name: string, success: bool, message: string}> */
    public array $results = [];

    #[On('open-bulk-follow-up-modal')]
    public function open(array $memberIds = []): void
    {
        $this->resetForm();
        $this->targets = app(DownlineHierarchyService::class)
            ->resolveVisibleMembers(auth()->user(), array_map('intval', $memberIds))
            ->map(fn (User $user) => ['id' => $user->id, 'name' => $user->name])
            ->values()
            ->all();

        $this->assigneeId = auth()->id();
        $this->assigneeSearch = auth()->user()->name;

        $this->show = true;
    }

    public function removeTarget(int $id): void
    {
        $this->targets = collect($this->targets)->reject(fn (array $target) => $target['id'] === $id)->values()->all();
    }

    public function openAssigneePicker(): void
    {
        if (strlen(trim($this->assigneeSearch)) >= 3) {
            $this->assigneePickerOpen = true;
        }
    }

    public function selectAssignee(int $userId, string $name): void
    {
        $this->assigneeId = $userId;
        $this->assigneeSearch = $name;
        $this->assigneePickerOpen = false;
    }

    public function getAssigneeOptionsProperty()
    {
        return app(TaskAssignmentService::class)->searchAssignableUsersFor(auth()->user(), $this->assigneeSearch);
    }

    public function close(): void
    {
        $this->show = false;
        $this->resetForm();
    }

    public function create(TaskAssignmentService $assignments): void
    {
        $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'assigneeId' => ['required', 'integer', 'exists:users,id'],
            'dueDate' => ['nullable', 'date'],
            'targets' => ['required', 'array', 'min:1'],
        ]);

        $category = TaskCategory::query()->firstOrCreate(
            ['name' => 'Follow-Up'],
            [
                'slug' => 'follow-up',
                'sort_order' => (int) TaskCategory::query()->max('sort_order') + 10,
                'is_active' => true,
            ],
        );

        $task = Task::query()->create([
            'task_category_id' => $category->id,
            'title' => $this->title,
            'description' => $this->notes !== '' ? $this->notes : null,
            'slug' => Str::slug($this->title).'-'.Str::lower(Str::random(8)),
            'default_priority' => $this->priority,
            'related_module' => null,
            'sort_order' => 0,
            'is_active' => false,
        ]);

        $viewer = auth()->user();
        $results = [];

        foreach ($this->targets as $target) {
            try {
                $assignments->assign($viewer, [
                    'assignee_id' => $this->assigneeId,
                    'task_category_id' => $category->id,
                    'task_id' => $task->id,
                    'priority' => $this->priority,
                    'status' => 'to_do',
                    'due_date' => $this->dueDate,
                    'additional_notes' => $this->notes !== '' ? $this->notes : null,
                    'related_person' => $target['name'],
                ]);

                $results[] = ['name' => $target['name'], 'success' => true, 'message' => 'Follow-up created.'];
            } catch (ValidationException $exception) {
                $results[] = ['name' => $target['name'], 'success' => false, 'message' => collect($exception->errors())->flatten()->first() ?? 'Could not create follow-up.'];
            }
        }

        $this->results = $results;
        $this->targets = [];
    }

    private function resetForm(): void
    {
        $this->targets = [];
        $this->title = '';
        $this->notes = '';
        $this->dueDate = null;
        $this->priority = 'medium';
        $this->assigneeId = null;
        $this->assigneeSearch = '';
        $this->assigneePickerOpen = false;
        $this->results = [];
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.downline-bulk-follow-up-modal');
    }
}
