<x-app-layout>
    <div class="p-8 pt-24">
        <div class="max-w-2xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-on-surface">User Details</h1>
                <div>
                    @can('prescriptions.manage')
                    <a href="{{ route('prescriptions.create', ['patient_id' => $user->id]) }}" class="bg-primary px-4 py-2 rounded-lg text-white font-medium hover:bg-primary/90 transition-colors mr-2">
                        New Prescription
                    </a>
                    @endcan
                    <a href="{{ route('users.edit', $user) }}" class="bg-secondary px-4 py-2 rounded-lg text-on-secondary font-medium hover:bg-secondary/90 transition-colors mr-2">
                        Edit
                    </a>
                    <a href="{{ route('users.index') }}" class="bg-surface-variant px-4 py-2 rounded-lg text-on-surface-variant font-medium hover:bg-surface-variant/90 transition-colors">
                        Back to List
                    </a>
                </div>
            </div>

            <div class="bg-surface-container-lowest p-6 rounded-lg shadow-sm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-semibold text-on-surface mb-4">Basic Information</h3>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-on-surface-variant">Name</label>
                                <p class="text-on-surface">{{ $user->name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-on-surface-variant">Email</label>
                                <p class="text-on-surface">{{ $user->email }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-on-surface-variant">Created At</label>
                                <p class="text-on-surface">{{ $user->created_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-on-surface mb-4">Roles & Permissions</h3>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-on-surface-variant">Roles</label>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($user->roles as $role)
                                        <span class="bg-primary-container px-2 py-1 rounded text-sm text-on-primary-container">{{ $role->name }}</span>
                                    @endforeach
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-on-surface-variant">Permissions</label>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($user->getAllPermissions() as $permission)
                                        <span class="bg-secondary-container px-2 py-1 rounded text-sm text-on-secondary-container">{{ $permission->name }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>