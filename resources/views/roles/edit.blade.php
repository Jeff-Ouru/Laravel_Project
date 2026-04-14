<x-app-layout>
    <div class="p-8 pt-24">
        <div class="max-w-md mx-auto">
            <h1 class="text-2xl font-bold text-on-surface mb-6">Edit Role</h1>

            <form method="POST" action="{{ route('roles.update', $role) }}" class="bg-surface-container-lowest p-6 rounded-lg shadow-sm">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-on-surface mb-2">Role Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $role->name) }}" required
                           class="w-full px-3 py-2 border border-surface-variant rounded-md focus:outline-none focus:ring-2 focus:ring-primary">
                    @error('name')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-on-surface mb-2">Permissions</label>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($permissions as $permission)
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                       {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}
                                       class="rounded border-surface-variant text-primary focus:ring-primary">
                                <span class="ml-2 text-sm">{{ $permission->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('permissions')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('roles.index') }}" class="mr-4 px-4 py-2 text-on-surface-variant hover:text-on-surface">Cancel</a>
                    <button type="submit" class="bg-primary px-4 py-2 rounded-lg text-on-primary font-medium hover:bg-primary/90 transition-colors">
                        Update Role
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>