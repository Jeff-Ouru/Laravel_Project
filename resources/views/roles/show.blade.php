<x-app-layout>
    <div class="p-8 pt-24">
        <div class="max-w-2xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-on-surface">Role Details</h1>
                <div>
                    <a href="{{ route('roles.edit', $role) }}" class="bg-secondary px-4 py-2 rounded-lg text-on-secondary font-medium hover:bg-secondary/90 transition-colors mr-2">
                        Edit
                    </a>
                    <a href="{{ route('roles.index') }}" class="bg-surface-variant px-4 py-2 rounded-lg text-on-surface-variant font-medium hover:bg-surface-variant/90 transition-colors">
                        Back to List
                    </a>
                </div>
            </div>

            <div class="bg-surface-container-lowest p-6 rounded-lg shadow-sm">
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-on-surface mb-2">Role Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-on-surface-variant">Name</label>
                            <p class="text-on-surface">{{ $role->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-on-surface-variant">Created At</label>
                            <p class="text-on-surface">{{ $role->created_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-on-surface mb-4">Permissions</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($role->permissions as $permission)
                            <span class="bg-primary-container px-3 py-1 rounded-full text-sm text-on-primary-container">{{ $permission->name }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>