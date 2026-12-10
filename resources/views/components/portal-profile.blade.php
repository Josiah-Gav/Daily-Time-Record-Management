@props(['user' => null])

@php
    $user = $user ?? Auth::user();
@endphp

<div class="max-w-4xl space-y-6">
    <!-- Profile Information -->
    <section class="relative bg-white rounded-xl border border-[#D4E6D9] p-6 sm:p-8 overflow-hidden">
        <span class="absolute left-0 top-6 bottom-6 w-1 rounded-r bg-[#E0A70D]" aria-hidden="true"></span>

        <div class="max-w-xl">
            <header>
                <h2 class="text-lg font-bold text-green-cobra">
                    {{ __('Profile Information') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    {{ __("Update your account's profile information and email address.") }}
                </p>
            </header>

            <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                @csrf
            </form>

            <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-4">
                @csrf
                @method('patch')

                <!-- CLSU ID (Read-only) -->
                <div>
                    <label for="clsu_id" class="block text-xs font-bold text-green-cobra mb-1.5">
                        {{ __('CLSU ID') }}
                    </label>
                    <input
                        id="clsu_id"
                        type="text"
                        value="{{ $user->clsu_id ?? '—' }}"
                        disabled
                        class="block w-full px-3.5 py-2.5 bg-[#EEF6F0] border border-[#D4E6D9] rounded-md text-sm text-gray-600 cursor-not-allowed"
                    />
                </div>

                <!-- Name -->
                <div>
                    <label for="name" class="block text-xs font-bold text-green-cobra mb-1.5">
                        {{ __('Name') }}
                    </label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name', $user->name) }}"
                        required
                        autofocus
                        autocomplete="name"
                        class="block w-full px-3.5 py-2.5 bg-[#EAF0EC] border border-[#D4DFD7] rounded-md text-sm text-green-cobra placeholder-gray-400 focus:bg-white focus:border-clsu-green focus:ring-0 transition-colors duration-150"
                    />
                    <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-bold text-green-cobra mb-1.5">
                        {{ __('Email') }}
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        autocomplete="username"
                        class="block w-full px-3.5 py-2.5 bg-[#EAF0EC] border border-[#D4DFD7] rounded-md text-sm text-green-cobra placeholder-gray-400 focus:bg-white focus:border-clsu-green focus:ring-0 transition-colors duration-150"
                    />
                    <x-input-error class="mt-1.5" :messages="$errors->get('email')" />

                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                        <div class="mt-3 p-3 rounded-lg bg-[#EEF6F0] border border-[#D4E6D9]">
                            <p class="text-sm text-gray-700">
                                {{ __('Your email address is unverified.') }}

                                <button
                                    form="send-verification"
                                    class="underline text-sm font-semibold text-green-cobra hover:text-clsu-green rounded-md focus:outline-none"
                                >
                                    {{ __('Click here to re-send the verification email.') }}
                                </button>
                            </p>

                            @if (session('status') === 'verification-link-sent')
                                <p class="mt-2 font-medium text-xs text-clsu-green">
                                    {{ __('A new verification link has been sent to your email address.') }}
                                </p>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="flex items-center gap-4 pt-2">
                    <button
                        type="submit"
                        class="px-5 py-2.5 bg-green-cobra hover:bg-clsu-green text-white text-xs font-bold uppercase tracking-wider rounded-md transition-colors duration-150 focus:outline-none"
                    >
                        {{ __('Save') }}
                    </button>

                    @if (session('status') === 'profile-updated')
                        <p
                            x-data="{ show: true }"
                            x-show="show"
                            x-transition
                            x-init="setTimeout(() => show = false, 2000)"
                            class="text-sm font-medium text-clsu-green"
                        >{{ __('Saved.') }}</p>
                    @endif
                </div>
            </form>
        </div>
    </section>

    <!-- Update Password -->
    <section class="relative bg-white rounded-xl border border-[#D4E6D9] p-6 sm:p-8 overflow-hidden">
        <span class="absolute left-0 top-6 bottom-6 w-1 rounded-r bg-clsu-green" aria-hidden="true"></span>

        <div class="max-w-xl">
            <header>
                <h2 class="text-lg font-bold text-green-cobra">
                    {{ __('Update Password') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    {{ __('Ensure your account is using a long, random password to stay secure.') }}
                </p>
            </header>

            <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-4">
                @csrf
                @method('put')

                <div>
                    <label for="update_password_current_password" class="block text-xs font-bold text-green-cobra mb-1.5">
                        {{ __('Current Password') }}
                    </label>
                    <input
                        id="update_password_current_password"
                        name="current_password"
                        type="password"
                        autocomplete="current-password"
                        class="block w-full px-3.5 py-2.5 bg-[#EAF0EC] border border-[#D4DFD7] rounded-md text-sm text-green-cobra placeholder-gray-400 focus:bg-white focus:border-clsu-green focus:ring-0 transition-colors duration-150"
                    />
                    <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1.5" />
                </div>

                <div>
                    <label for="update_password_password" class="block text-xs font-bold text-green-cobra mb-1.5">
                        {{ __('New Password') }}
                    </label>
                    <input
                        id="update_password_password"
                        name="password"
                        type="password"
                        autocomplete="new-password"
                        class="block w-full px-3.5 py-2.5 bg-[#EAF0EC] border border-[#D4DFD7] rounded-md text-sm text-green-cobra placeholder-gray-400 focus:bg-white focus:border-clsu-green focus:ring-0 transition-colors duration-150"
                    />
                    <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1.5" />
                </div>

                <div>
                    <label for="update_password_password_confirmation" class="block text-xs font-bold text-green-cobra mb-1.5">
                        {{ __('Confirm Password') }}
                    </label>
                    <input
                        id="update_password_password_confirmation"
                        name="password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        class="block w-full px-3.5 py-2.5 bg-[#EAF0EC] border border-[#D4DFD7] rounded-md text-sm text-green-cobra placeholder-gray-400 focus:bg-white focus:border-clsu-green focus:ring-0 transition-colors duration-150"
                    />
                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1.5" />
                </div>

                <div class="flex items-center gap-4 pt-2">
                    <button
                        type="submit"
                        class="px-5 py-2.5 bg-green-cobra hover:bg-clsu-green text-white text-xs font-bold uppercase tracking-wider rounded-md transition-colors duration-150 focus:outline-none"
                    >
                        {{ __('Save') }}
                    </button>

                    @if (session('status') === 'password-updated')
                        <p
                            x-data="{ show: true }"
                            x-show="show"
                            x-transition
                            x-init="setTimeout(() => show = false, 2000)"
                            class="text-sm font-medium text-clsu-green"
                        >{{ __('Saved.') }}</p>
                    @endif
                </div>
            </form>
        </div>
    </section>

    <!-- Delete Account -->
    <section class="relative bg-white rounded-xl border border-red-200 p-6 sm:p-8 overflow-hidden">
        <span class="absolute left-0 top-6 bottom-6 w-1 rounded-r bg-red-600" aria-hidden="true"></span>

        <div class="max-w-xl space-y-5">
            <header>
                <h2 class="text-lg font-bold text-red-700">
                    {{ __('Delete Account') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
                </p>
            </header>

            <button
                type="button"
                x-data=""
                x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
                class="px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white text-xs font-bold uppercase tracking-wider rounded-md transition-colors duration-150 focus:outline-none"
            >
                {{ __('Delete Account') }}
            </button>

            <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
                <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
                    @csrf
                    @method('delete')

                    <h2 class="text-lg font-bold text-green-cobra">
                        {{ __('Are you sure you want to delete your account?') }}
                    </h2>

                    <p class="mt-1 text-sm text-gray-600">
                        {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                    </p>

                    <div class="mt-5">
                        <label for="delete_account_password" class="sr-only">{{ __('Password') }}</label>
                        <input
                            id="delete_account_password"
                            name="password"
                            type="password"
                            placeholder="{{ __('Password') }}"
                            class="block w-full sm:w-3/4 px-3.5 py-2.5 bg-[#EAF0EC] border border-[#D4DFD7] rounded-md text-sm text-green-cobra placeholder-gray-400 focus:bg-white focus:border-clsu-green focus:ring-0 transition-colors duration-150"
                        />
                        <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1.5" />
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <button
                            type="button"
                            x-on:click="$dispatch('close')"
                            class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-xs font-bold uppercase tracking-wider rounded-md transition-colors duration-150"
                        >
                            {{ __('Cancel') }}
                        </button>

                        <button
                            type="submit"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold uppercase tracking-wider rounded-md transition-colors duration-150"
                        >
                            {{ __('Delete Account') }}
                        </button>
                    </div>
                </form>
            </x-modal>
        </div>
    </section>
</div>
