<x-admin-layout title="Users">
    <div class="space-y-6">
        <!-- Top Action Bar -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-green-cobra">User Accounts</h2>
                <p class="text-sm text-gray-600">Manage admin, staff, and OJT accounts in the system.</p>
            </div>

            <button
                type="button"
                x-data=""
                x-on:click.prevent="$dispatch('open-modal', 'create-user')"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-green-cobra hover:bg-clsu-green text-white text-xs font-bold uppercase tracking-wider rounded-lg transition-colors duration-150 focus:outline-none"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add User
            </button>
        </div>

        <!-- Status Alert -->
        @if (session('status'))
            <div
                x-data="{ show: true }"
                x-show="show"
                x-transition
                x-init="setTimeout(() => show = false, 4000)"
                class="p-3.5 bg-[#EEF6F0] border-l-4 border-clsu-green text-sm font-medium text-green-cobra rounded-r-lg"
            >
                {{ session('status') }}
            </div>
        @endif

        <!-- Users Table -->
        <div class="bg-white rounded-xl border border-[#D4E6D9] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#D4E6D9] text-sm">
                    <thead class="bg-[#EEF6F0]">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-green-cobra">CLSU ID</th>
                            <th class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-green-cobra">Name</th>
                            <th class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-green-cobra">Email</th>
                            <th class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-green-cobra">Role</th>
                            <th class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-green-cobra">Created</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($users as $user)
                            @php
                                $roleBadge = match ($user->role) {
                                    'admin' => 'bg-amber-50 text-amber-800 border-amber-200',
                                    'staff' => 'bg-blue-50 text-blue-800 border-blue-200',
                                    default => 'bg-[#EEF6F0] text-green-cobra border-[#D4E6D9]',
                                };
                            @endphp
                            <tr class="hover:bg-[#F7F9F7] transition-colors">
                                <td class="px-5 py-3.5 font-semibold text-green-cobra whitespace-nowrap">
                                    {{ $user->clsu_id }}
                                </td>
                                <td class="px-5 py-3.5 font-medium text-gray-900 whitespace-nowrap">
                                    {{ $user->name }}
                                </td>
                                <td class="px-5 py-3.5 text-gray-600 whitespace-nowrap">
                                    {{ $user->email }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase border {{ $roleBadge }}">
                                        {{ $user->role }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-gray-500 whitespace-nowrap">
                                    {{ $user->created_at?->format('M d, Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-gray-500">
                                    No users found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="px-5 py-3.5 border-t border-[#D4E6D9] bg-[#F7F9F7]">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Create User Modal -->
    <x-modal name="create-user" :show="$errors->createUser->isNotEmpty()" focusable>
        <form method="POST" action="{{ route('admin.users.store') }}" class="p-6 space-y-4">
            @csrf

            <div class="flex items-start justify-between gap-4 border-b border-[#D4E6D9] pb-3">
                <div>
                    <h2 class="text-lg font-bold text-green-cobra">Create New User</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Fill in all required account details below.</p>
                </div>

                <button
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="text-gray-400 hover:text-gray-600 focus:outline-none"
                    aria-label="Close modal"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- CLSU ID -->
            <div>
                <label for="create_clsu_id" class="block text-xs font-bold text-green-cobra mb-1.5">
                    {{ __('CLSU ID') }}
                </label>
                <input
                    id="create_clsu_id"
                    name="clsu_id"
                    type="text"
                    value="{{ old('clsu_id') }}"
                    required
                    placeholder="23-2520"
                    class="block w-full px-3.5 py-2.5 bg-[#EAF0EC] border border-[#D4DFD7] rounded-md text-sm text-green-cobra placeholder-gray-400 focus:bg-white focus:border-clsu-green focus:ring-0 transition-colors duration-150"
                />
                <x-input-error class="mt-1.5" :messages="$errors->createUser->get('clsu_id')" />
            </div>

            <!-- Name -->
            <div>
                <label for="create_name" class="block text-xs font-bold text-green-cobra mb-1.5">
                    {{ __('Name') }}
                </label>
                <input
                    id="create_name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    required
                    placeholder="Juan Dela Cruz"
                    class="block w-full px-3.5 py-2.5 bg-[#EAF0EC] border border-[#D4DFD7] rounded-md text-sm text-green-cobra placeholder-gray-400 focus:bg-white focus:border-clsu-green focus:ring-0 transition-colors duration-150"
                />
                <x-input-error class="mt-1.5" :messages="$errors->createUser->get('name')" />
            </div>

            <!-- Email -->
            <div>
                <label for="create_email" class="block text-xs font-bold text-green-cobra mb-1.5">
                    {{ __('Email') }}
                </label>
                <input
                    id="create_email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    placeholder="name@clsu.edu.ph"
                    class="block w-full px-3.5 py-2.5 bg-[#EAF0EC] border border-[#D4DFD7] rounded-md text-sm text-green-cobra placeholder-gray-400 focus:bg-white focus:border-clsu-green focus:ring-0 transition-colors duration-150"
                />
                <x-input-error class="mt-1.5" :messages="$errors->createUser->get('email')" />
            </div>

            <!-- Role -->
            <div>
                <label for="create_role" class="block text-xs font-bold text-green-cobra mb-1.5">
                    {{ __('Role') }}
                </label>
                <select
                    id="create_role"
                    name="role"
                    required
                    class="block w-full px-3.5 py-2.5 bg-[#EAF0EC] border border-[#D4DFD7] rounded-md text-sm text-green-cobra focus:bg-white focus:border-clsu-green focus:ring-0 transition-colors duration-150"
                >
                    <option value="ojt" @selected(old('role', 'ojt') === 'ojt')>OJT</option>
                    <option value="staff" @selected(old('role') === 'staff')>Staff</option>
                    <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                </select>
                <x-input-error class="mt-1.5" :messages="$errors->createUser->get('role')" />
            </div>

            <!-- Password -->
            <div>
                <label for="create_password" class="block text-xs font-bold text-green-cobra mb-1.5">
                    {{ __('Password') }}
                </label>
                <input
                    id="create_password"
                    name="password"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="••••••••••••"
                    class="block w-full px-3.5 py-2.5 bg-[#EAF0EC] border border-[#D4DFD7] rounded-md text-sm text-green-cobra placeholder-gray-400 focus:bg-white focus:border-clsu-green focus:ring-0 transition-colors duration-150"
                />
                <x-input-error class="mt-1.5" :messages="$errors->createUser->get('password')" />
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="create_password_confirmation" class="block text-xs font-bold text-green-cobra mb-1.5">
                    {{ __('Confirm Password') }}
                </label>
                <input
                    id="create_password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="••••••••••••"
                    class="block w-full px-3.5 py-2.5 bg-[#EAF0EC] border border-[#D4DFD7] rounded-md text-sm text-green-cobra placeholder-gray-400 focus:bg-white focus:border-clsu-green focus:ring-0 transition-colors duration-150"
                />
                <x-input-error class="mt-1.5" :messages="$errors->createUser->get('password_confirmation')" />
            </div>

            <div class="pt-3 flex justify-end gap-3 border-t border-[#D4E6D9]">
                <button
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="px-4 py-2.5 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-xs font-bold uppercase tracking-wider rounded-md transition-colors duration-150"
                >
                    {{ __('Cancel') }}
                </button>

                <button
                    type="submit"
                    class="px-5 py-2.5 bg-green-cobra hover:bg-clsu-green text-white text-xs font-bold uppercase tracking-wider rounded-md transition-colors duration-150"
                >
                    {{ __('Create User') }}
                </button>
            </div>
        </form>
    </x-modal>
</x-admin-layout>
