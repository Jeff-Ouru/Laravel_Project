<x-app-layout>
    <div class="p-8 pt-24">
        <div class="max-w-2xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-on-surface">Permission Details</h1>
                <div>
                    <a href="{{ route('permissions.edit', $permission) }}" class="bg-secondary px-4 py-2 rounded-lg text-on-secondary font-medium hover:bg-secondary/90 transition-colors mr-2">
                        Edit
                    </a>
                    <a href="{{ route('permissions.index') }}" class="bg-surface-variant px-4 py-2 rounded-lg text-on-surface-variant font-medium hover:bg-surface-variant/90 transition-colors">
                        Back to List
                    </a>
                </div>
            </div>

            <div class="bg-surface-container-lowest p-6 rounded-lg shadow-sm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-semibold text-on-surface mb-4">Permission Information</h3>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-on-surface-variant">Name</label>
                                <p class="text-on-surface">{{ $permission->name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-on-surface-variant">Created At</label>
                                <p class="text-on-surface">{{ $permission->created_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>