@php
    $adminLinks = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'dashboard'],
        ['label' => 'Users', 'route' => 'admin.users', 'icon' => 'users'],
        ['label' => 'OJT Management', 'route' => 'admin.ojt-management', 'icon' => 'ojt'],
        ['label' => 'Staff Management', 'route' => 'admin.staff-management', 'icon' => 'staff'],
        ['label' => 'Attendances', 'route' => 'admin.attendances', 'icon' => 'attendance'],
        ['label' => 'DTR Management', 'route' => 'admin.dtr-management', 'icon' => 'dtr'],
        ['label' => 'Biometrics', 'route' => 'admin.biometrics', 'icon' => 'biometrics'],
        ['label' => 'Reports', 'route' => 'admin.reports', 'icon' => 'reports'],
        ['label' => 'Audit Logs', 'route' => 'admin.audit-logs', 'icon' => 'audit'],
        ['label' => 'System Settings', 'route' => 'admin.system-settings', 'icon' => 'settings'],
    ];
@endphp

<x-sidebar-navbar
    portal-label="ADMIN PORTAL"
    :links="$adminLinks"
    profile-route="admin.profile"
    id-label="CLSU ID"
    :id-value="Auth::user()?->clsu_id ?? '—'"
/>
