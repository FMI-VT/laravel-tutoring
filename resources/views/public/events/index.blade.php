<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            CampusHub — Upcoming Events
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @forelse($events as $event)
                            <x-card>
                                <h3 class="text-lg font-semibold">{{ $event->title }}</h3>
                                <p class="mt-1 text-sm text-surface-muted flex items-center gap-2">
                                    <x-badge variant="brand">{{ $event->club->name }}</x-badge>
                                    <span>{{ $event->starts_at->format('M d, H:i') }}</span>
                                </p>
                                <p class="mt-2 line-clamp-3">{{ Str::limit($event->description, 140) }}</p>
                                <a href="{{ route('events.show', $event->slug) }}" class="btn btn-primary mt-3">View details</a>
                            </x-card>
                        @empty
                            <p>No events yet. Check back soon.</p>
                        @endforelse
                    </div>

                    <div class="mt-6">{{ $events->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
