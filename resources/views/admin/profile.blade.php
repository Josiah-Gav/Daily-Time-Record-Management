<x-admin-layout title="Update Profile">
    <x-portal-profile :user="$user ?? Auth::user()" />
</x-admin-layout>
