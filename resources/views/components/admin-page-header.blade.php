@props([
    'eyebrow' => 'Admin Management',
    'title',
    'description' => null,
])

<x-page-header :eyebrow="$eyebrow" :title="$title" :description="$description">
    @isset($actions)
        <x-slot:actions>
            {{ $actions }}
        </x-slot:actions>
    @endisset
</x-page-header>
