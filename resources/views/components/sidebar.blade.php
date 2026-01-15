<aside class="sp-sidebar" id="spSidebar">
    <div class="sp-sidebar-header">
        <h2 class="sp-sidebar-title">Admin Site</h2>
    </div>
    
    <ul class="sp-sidebar-menu">
        <li class="sp-menu-item">
            <a href="{{ route('dashboard') }}" class="sp-menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>
        </li>
        
        <li class="sp-menu-item">
            <a href="{{ route('dashboard.jurnal') }}" class="sp-menu-link {{ request()->routeIs('dashboard.jurnal') ? 'active' : '' }}">
                Jurnal
            </a>
        </li>
        
        <li class="sp-menu-item">
            <a href="{{ route('dashboard.report') }}" class="sp-menu-link {{ request()->routeIs('dashboard.report') ? 'active' : '' }}">
                Report
            </a>
        </li>
        
        <li class="sp-menu-item">
            <a class="sp-menu-link {{ request()->routeIs('dashboard.database-user*') ? 'active' : '' }}" onclick="toggleDatabaseSubmenu(event)">
                Database User
            </a>
            <ul class="sp-submenu {{ request()->routeIs('dashboard.database-user*') ? 'show' : '' }}" id="databaseSubmenu">
                <li class="sp-submenu-item">
                    <a href="{{ route('dashboard.database-user.update-data') }}" class="sp-submenu-link {{ request()->routeIs('dashboard.database-user.update-data') ? 'active' : '' }}">
                        Update Data
                    </a>
                </li>
                <li class="sp-submenu-item">
                    <a href="{{ route('dashboard.database-user.reset-password') }}" class="sp-submenu-link {{ request()->routeIs('dashboard.database-user.reset-password') ? 'active' : '' }}">
                        Reset Password
                    </a>
                </li>
            </ul>
        </li>
    </ul>
</aside>

<script>
function toggleDatabaseSubmenu(event) {
    event.preventDefault();
    const submenu = document.getElementById('databaseSubmenu');
    submenu.classList.toggle('show');
}
</script>