<header class="app-header">

    {{-- Left: mobile toggle + page title --}}
    <div class="header-left">
        <button class="icon-btn d-lg-none" id="sidebarToggle" aria-label="Toggle sidebar">
            <i class="bi bi-list"></i>
        </button>

        <div class="header-title">
            <h1>@yield('page-title', 'Dashboard')</h1>
            <p>@yield('page-subtitle', 'Overview of your construction operations')</p>
        </div>
    </div>

    {{-- Right: search, notifications, theme toggle, profile --}}
    <div class="header-right">

        <div class="header-search d-none d-md-flex">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Search projects, clients, invoices…">
        </div>

        {{-- NOTIFICATIONS BELL --}}
        <div class="dropdown">
            <button class="icon-btn position-relative"
                    id="notifBell"
                    type="button"
                    data-bs-toggle="dropdown"
                    data-bs-auto-close="outside"
                    aria-expanded="false"
                    aria-label="Notifications">
                <i class="bi bi-bell"></i>
                <span class="badge-dot" id="notifBellDot" style="display:none;"></span>
            </button>

            <div class="dropdown-menu dropdown-menu-end dropdown-premium notif-dropdown" id="notifDropdown">
                <div class="notif-header">
                    <strong>Notifications</strong>
                    <button type="button" class="notif-mark-all" onclick="markAllRead()">Mark all read</button>
                </div>
                <div class="notif-list" id="notifList">
                    <div class="notif-empty">Loading…</div>
                </div>
                <div class="notif-footer">
                    <a href="{{ route('notifications.index') }}">View all notifications</a>
                </div>
            </div>
        </div>

        {{-- COOL THEME TOGGLE SWITCH --}}
        <button type="button" id="themeToggle" class="theme-switch" role="switch" aria-checked="false" title="Toggle Light / Dark Theme">
            <span class="theme-switch-track">
                <span class="theme-switch-icon sun"><i class="bi bi-sun-fill"></i></span>
                <span class="theme-switch-icon moon"><i class="bi bi-moon-stars-fill"></i></span>
                <span class="theme-switch-knob"></span>
            </span>
        </button>

        {{-- ADMIN / PROFILE DROPDOWN --}}
        <div class="dropdown">
            <button class="profile-btn" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="profile-meta d-none d-md-block">
                    <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                </span>
                <i class="bi bi-chevron-down"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-premium">
                <li><a class="dropdown-item" href="#"><i class="bi bi-gear"></i> Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger" style="border:0;background:none;width:100%;text-align:left;">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>

    </div>

</header>

{{-- Notification JS --}}
@push('scripts')
<script>
function refreshNotifications() {
    fetch("{{ route('notifications.unread') }}", {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        const dot = document.getElementById('notifBellDot');
        const list = document.getElementById('notifList');
        if (!list) return;

        dot.style.display = data.count > 0 ? 'block' : 'none';

        if (!data.items.length) {
            list.innerHTML = '<div class="notif-empty">No new notifications</div>';
            return;
        }

        list.innerHTML = data.items.map(n => `
            <a class="notif-item" href="${n.url}" onclick="markRead('${n.id}')">
                <div class="notif-icon notif-${n.color}"><i class="bi ${n.icon}"></i></div>
                <div class="notif-text">
                    <strong>${n.title}</strong>
                    <span>${n.message}</span>
                    <small>${n.time}</small>
                </div>
            </a>
        `).join('');
    })
    .catch(err => console.error('Notification fetch error:', err));
}

function markRead(id) {
    fetch(`/notifications/${id}/read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
    });
}

function markAllRead() {
    fetch("{{ route('notifications.mark-all-read') }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
    }).then(() => refreshNotifications());
}

document.addEventListener('DOMContentLoaded', () => {
    refreshNotifications();
    setInterval(refreshNotifications, 60000);
});
</script>
@endpush