<x-app-layout>
    <div class="p-8 pt-24">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-on-surface">Roles Management</h1>
            <a href="{{ route('roles.create') }}" class="bg-primary px-4 py-2 rounded-lg text-on-primary font-medium hover:bg-primary/90 transition-colors">
                Add New Role
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-surface-container-lowest rounded-lg shadow-sm overflow-hidden">
            <table class="w-full">
                <thead class="bg-surface-container">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-on-surface-variant uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-on-surface-variant uppercase tracking-wider">Permissions</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-on-surface-variant uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-variant">
                    @foreach($roles as $role)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-on-surface">{{ $role->name }}</td>
                            <td class="px-6 py-4 text-sm text-on-surface">
                                {{ $role->permissions->pluck('name')->join(', ') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('roles.show', $role) }}" class="text-primary hover:text-primary/80 mr-3">View</a>
                                <a href="{{ route('roles.edit', $role) }}" class="text-secondary hover:text-secondary/80 mr-3">Edit</a>
                                @if($role->name !== 'Admin')
                                    <form method="POST" action="{{ route('roles.destroy', $role) }}" class="inline" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-error hover:text-error/80">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $roles->links() }}
    </div>
</x-app-layout>