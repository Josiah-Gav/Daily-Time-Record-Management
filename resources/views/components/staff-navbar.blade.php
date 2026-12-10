@php
    $staffLinks = [
        ['label' => 'Dashboard', 'route' => 'staff.dashboard', 'icon' => 'dashboard'],
        ['label' => 'Attendance', 'route' => 'staff.attendance', 'icon' => 'attendance'],
        ['label' => 'My DTR', 'route' => 'staff.mydtr', 'icon' => 'dtr'],
        ['label' => 'Reports', 'route' => 'staff.reports', 'icon' => 'reports'],
    ];
@endphp

<x-sidebar-navbar
    portal-label="STAFF PORTAL"
    :links="$staffLinks"
    profile-route="staff.profile"
    id-label="CLSU ID"
    :id-value="Auth::user()?->clsu_id ?? '—'"
/>
