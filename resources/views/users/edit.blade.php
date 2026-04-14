<x-app-layout>
    <div class="p-8 pt-24">
        <div class="max-w-md mx-auto">
            <h1 class="text-2xl font-bold text-on-surface mb-6">Edit User</h1>

            <form method="POST" action="{{ route('users.update', $user) }}" class="bg-surface-container-lowest p-6 rounded-lg shadow-sm">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-on-surface mb-2">Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-3 py-2 border border-surface-variant rounded-md focus:outline-none focus:ring-2 focus:ring-primary">
                    @error('name')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-on-surface mb-2">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-3 py-2 border border-surface-variant rounded-md focus:outline-none focus:ring-2 focus:ring-primary">
                    @error('email')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-on-surface mb-2">Password (leave blank to keep current)</label>
                    <input type="password" name="password" id="password"
                           class="w-full px-3 py-2 border border-surface-variant rounded-md focus:outline-none focus:ring-2 focus:ring-primary">
                    @error('password')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="block text-sm font-medium text-on-surface mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="w-full px-3 py-2 border border-surface-variant rounded-md focus:outline-none focus:ring-2 focus:ring-primary">
                    @error('password_confirmation')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-on-surface mb-2">Roles</label>
                    @foreach($roles as $role)
                        <label class="inline-flex items-center mr-4">
                            <input type="checkbox" name="roles[]" value="{{ $role->name }}"
                                   {{ in_array($role->id, $userRoles) ? 'checked' : '' }}
                                   class="rounded border-surface-variant text-primary focus:ring-primary">
                            <span class="ml-2 text-sm">{{ $role->name }}</span>
                        </label>
                    @endforeach
                    @error('roles')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('users.index') }}" class="mr-4 px-4 py-2 text-on-surface-variant hover:text-on-surface">Cancel</a>
                    <button type="submit" class="bg-primary px-4 py-2 rounded-lg text-on-primary font-medium hover:bg-primary/90 transition-colors">
                        Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>