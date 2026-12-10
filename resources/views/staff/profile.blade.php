<x-staff-layout title="Update Profile">
    <x-portal-profile :user="$user ?? Auth::user()" />
</x-staff-layout>
