<x-page-header
    :eyebrow="$eyebrow ?? 'Admin Management'"
    :title="$title"
    :description="$description ?? null"
>
    @if (! empty($actions))
        <x-slot:actions>
            {!! $actions !!}
        </x-slot:actions>
    @endif
</x-page-header>
