<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Clubs</h2>
            <a href="{{ route('admin.clubs.create') }}" class="px-3 py-2 bg-blue-600 text-white rounded-lg text-sm">New Club</a>
        </div>
    </x-slot>
    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="p-6">
                <table class="min-w-full text-sm">
                    <thead><tr class="text-left"><th class="p-2">Name</th><th class="p-2">Email</th><th class="p-2">Actions</th></tr></thead>
                    <tbody>
                    @foreach($clubs as $club)
                        <tr class="border-t">
                            <td class="p-2">{{ $club->name }}</td>
                            <td class="p-2">{{ $club->contact_email }}</td>
                            <td class="p-2 space-x-2">
                                <a href="{{ route('admin.clubs.edit', $club) }}" class="text-blue-700">Edit</a>
                                <form action="{{ route('admin.clubs.destroy', $club) }}" method="POST" class="inline" onsubmit="return confirm('Delete club?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-700">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $clubs->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>

