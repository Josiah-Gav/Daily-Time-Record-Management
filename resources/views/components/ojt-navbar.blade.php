@php
    $ojtLinks = [
        ['label' => 'Dashboard', 'route' => 'ojt.dashboard', 'icon' => 'dashboard'],
        ['label' => 'Attendance', 'route' => 'ojt.attendance', 'icon' => 'attendance'],
        ['label' => 'My DTR', 'route' => 'ojt.mydtr', 'icon' => 'dtr'],
        ['label' => 'OJT Progress', 'route' => 'ojt.progress', 'icon' => 'progress'],
        ['label' => 'OJT Schedule', 'route' => 'ojt.schedule', 'icon' => 'schedule'],
        ['label' => 'Reports', 'route' => 'ojt.reports', 'icon' => 'reports'],
    ];
@endphp

<x-sidebar-navbar
    portal-label="OJT PORTAL"
    :links="$ojtLinks"
    profile-route="ojt.profile"
    id-label="CLSU ID"
    :id-value="Auth::user()?->clsu_id ?? '—'"
/>
