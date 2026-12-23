<x-app-layout>
    <livewire:calendar.calendar-page
        :view-mode="$viewMode"
        :date="$date"
        :communications-events="request()->routeIs('events.*')"
    />
</x-app-layout>
