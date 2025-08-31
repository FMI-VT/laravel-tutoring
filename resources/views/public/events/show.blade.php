<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $event->title }}
            </h2>
            <a href="{{ route('events.index') }}" class="text-sm text-blue-700 hover:underline">Back to events</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-2">
                <x-card>
                    <div class="space-y-2">
                        <p class="text-sm text-gray-600">Hosted by {{ $event->club->name }}</p>
                        <p><strong>When:</strong> {{ optional($event->starts_at)->format('M d, Y H:i') }} @if($event->ends_at) — {{ $event->ends_at->format('H:i') }} @endif</p>
                        @if($event->location)
                            <p><strong>Where:</strong> {{ $event->location }}</p>
                        @endif
                        <div class="prose max-w-none mt-4">{!! nl2br(e($event->description)) !!}</div>
                    </div>
                </x-card>
            </div>
            <div>
                <x-card>
                    <div>
                        @include('partials.flash')
                        <h3 class="text-lg font-semibold mb-3">Register</h3>
                        <form method="POST" action="{{ route('events.register', $event->slug) }}" class="space-y-3">
                            @csrf
                            <div>
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900">Full name</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" />
                                @error('name')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="email" class="block mb-2 text-sm font-medium text-gray-900">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" />
                                @error('email')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="phone" class="block mb-2 text-sm font-medium text-gray-900">Phone (optional)</label>
                                <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" />
                            </div>
                            <div>
                                <label for="notes" class="block mb-2 text-sm font-medium text-gray-900">Notes</label>
                                <textarea id="notes" name="notes" rows="3" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">{{ old('notes') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-full">Submit</button>
                        </form>
                    </div>
                </x-card>
            </div>
        </div>
    </div>
</x-app-layout>
