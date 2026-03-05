<x-dashboard-layout>
    <x-slot name="header">{{ __('Profile') }}</x-slot>

    <div class="space-y-6">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-medium text-gray-900">{{ __('Profile Information') }}</h2>
            <p class="mt-1 text-sm text-gray-600">{{ __("Update your account's profile information and email address.") }}</p>
            <div class="mt-6">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-medium text-gray-900">{{ __('Update Password') }}</h2>
            <p class="mt-1 text-sm text-gray-600">{{ __('Ensure your account is using a long, random password to stay secure.') }}</p>
            <div class="mt-6">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-medium text-gray-900">{{ __('Delete Account') }}</h2>
            <p class="mt-1 text-sm text-gray-600">{{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}</p>
            <div class="mt-6">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-dashboard-layout>
