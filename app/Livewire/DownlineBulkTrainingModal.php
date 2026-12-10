<?php

namespace App\Livewire;

use App\Models\TrainingModule;
use App\Models\TrainingPath;
use App\Models\User;
use App\Services\DownlineHierarchyService;
use App\Services\Training\TrainingAssignmentService;
use App\Services\Training\TrainingPathService;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;

class DownlineBulkTrainingModal extends Component
{
    public bool $show = false;

    /** @var list<array{id: int, name: string}> */
    public array $targets = [];

    public string $trainingType = 'module';

    public ?int $trainingId = null;

    public ?string $dueDate = null;

    /** @var list<array{name: string, success: bool, message: string}> */
    public array $results = [];

    #[On('open-bulk-training-modal')]
    public function open(array $memberIds = []): void
    {
        abort_unless(auth()->user()?->can('manage training'), 403);

        $this->resetForm();
        $this->targets = app(DownlineHierarchyService::class)
            ->resolveVisibleMembers(auth()->user(), array_map('intval', $memberIds))
            ->map(fn (User $user) => ['id' => $user->id, 'name' => $user->name])
            ->values()
            ->all();

        $this->show = true;
    }

    public function updatedTrainingType(): void
    {
        $this->trainingId = null;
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

    public function invite(TrainingAssignmentService $moduleAssignments, TrainingPathService $pathEnrollments): void
    {
        abort_unless(auth()->user()?->can('manage training'), 403);

        $this->validate([
            'trainingType' => ['required', 'in:module,path'],
            'trainingId' => ['required', 'integer'],
            'targets' => ['required', 'array', 'min:1'],
        ]);

        $viewer = auth()->user();
        $results = [];

        if ($this->trainingType === 'module') {
            $module = TrainingModule::query()->findOrFail($this->trainingId);
            $dueAt = $this->dueDate ? \Carbon\Carbon::parse($this->dueDate) : null;

            foreach ($this->targets as $target) {
                try {
                    $user = User::query()->findOrFail($target['id']);
                    $moduleAssignments->assign($user, $module, $viewer, $dueAt);
                    $results[] = ['name' => $target['name'], 'success' => true, 'message' => 'Assigned.'];
                } catch (ValidationException $exception) {
                    $results[] = ['name' => $target['name'], 'success' => false, 'message' => collect($exception->errors())->flatten()->first() ?? 'Could not assign.'];
                }
            }
        } else {
            $path = TrainingPath::query()->findOrFail($this->trainingId);

            foreach ($this->targets as $target) {
                try {
                    $user = User::query()->findOrFail($target['id']);
                    $pathEnrollments->enroll($user, $path, $viewer);
                    $results[] = ['name' => $target['name'], 'success' => true, 'message' => 'Enrolled.'];
                } catch (ValidationException $exception) {
                    $results[] = ['name' => $target['name'], 'success' => false, 'message' => collect($exception->errors())->flatten()->first() ?? 'Could not enroll.'];
                }
            }
        }

        $this->results = $results;
        $this->targets = [];
    }

    private function resetForm(): void
    {
        $this->targets = [];
        $this->trainingType = 'module';
        $this->trainingId = null;
        $this->dueDate = null;
        $this->results = [];
        $this->resetValidation();
    }

    public function render(TrainingAssignmentService $moduleAssignments, TrainingPathService $pathEnrollments)
    {
        return view('livewire.downline-bulk-training-modal', [
            'modules' => $moduleAssignments->assignableModules(),
            'paths' => $pathEnrollments->activePaths(),
        ]);
    }
}
