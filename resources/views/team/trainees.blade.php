<x-app-layout>
    @if (auth()->user()->canAccessCfmPortal())
        <livewire:team.my-trainees />
    @else
        <x-page-placeholder title="My Trainees" subtitle="Training assignments, trainee progress, and coaching visibility scaffold." />
    @endif
</x-app-layout>
