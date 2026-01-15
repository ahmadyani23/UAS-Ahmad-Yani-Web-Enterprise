<header class="sp-header" id="spHeader">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-auto">
                <button class="sp-burger-btn" id="spBurgerBtn">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3 12H21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M3 6H21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M3 18H21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
            
            <div class="col-auto">
                <div class="sp-logo-container">
                    <img src="{{ asset('logo-panda.png') }}" alt="Logo" class="sp-logo-img">
                    <h1 class="sp-logo-text">Sleepy Panda</h1>
                </div>
            </div>
            
            <div class="col d-flex justify-content-center">
                <div class="sp-search-wrapper">
                    <svg class="sp-search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/>
                        <path d="M21 21L16.65 16.65" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <input type="text" class="sp-search-input" placeholder="Search">
                </div>
            </div>
            
            <div class="col-auto">
                <div class="sp-user-dropdown">
                    <button class="sp-user-btn" id="spUserBtn">
                        <div class="sp-user-avatar">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="2"/>
                                <path d="M20 21C20 16.5817 16.4183 13 12 13C7.58172 13 4 16.5817 4 21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <p class="sp-user-name">Halo, {{ Auth::user()->name }}</p>
                    </button>
                    
                    <div class="sp-dropdown-menu" id="spDropdownMenu">
                        <a href="#" class="sp-dropdown-item">Profile</a>
                        <a href="#" class="sp-dropdown-item">Settings</a>
                        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" class="sp-dropdown-item">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
// Toggle Sidebar
document.getElementById('spBurgerBtn').addEventListener('click', function() {
    const sidebar = document.getElementById('spSidebar');
    const header = document.getElementById('spHeader');
    const mainContent = document.getElementById('spMainContent');
    
    sidebar.classList.toggle('active');
    header.classList.toggle('shifted');
    mainContent.classList.toggle('shifted');
});

// Toggle User Dropdown
document.getElementById('spUserBtn').addEventListener('click', function(e) {
    e.stopPropagation();
    const dropdown = document.getElementById('spDropdownMenu');
    dropdown.classList.toggle('show');
});

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    const dropdown = document.getElementById('spDropdownMenu');
    const userBtn = document.getElementById('spUserBtn');
    
    if (!userBtn.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.classList.remove('show');
    }
});
</script>
