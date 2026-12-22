<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6">
        <x-admin-page-header
            eyebrow="Administration"
            title="Support operations"
            description="Monitor ticket queues, SLA risk, and enhancement wishlist pipeline."
        >
            <x-slot:actions>
                <a
                    href="{{ route('admin.support.wishlist') }}"
                    class="inline-flex items-center justify-center rounded-md border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/15"
                >
                    Enhancement wishlist board
                </a>
            </x-slot:actions>
        </x-admin-page-header>

        @if (session('support_admin_status'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                {{ session('support_admin_status') }}
            </div>
        @endif

        <livewire:support.admin-support-dashboard />
    </div>
</x-app-layout>
