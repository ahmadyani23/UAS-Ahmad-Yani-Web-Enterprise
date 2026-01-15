@extends('layouts.dashboard')

@section('title', 'Update Data - Database User')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/update-data.css') }}">
@endpush

@section('content')
<div class="sp-update-data-container">
    <!-- Statistics Cards -->
    <div class="sp-stats-section">
        <div class="sp-stat-card">
            <div class="sp-stat-icon">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M20 21C20 16.5817 16.4183 13 12 13C7.58172 13 4 16.5817 4 21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="sp-stat-content">
                <p class="sp-stat-label">Total Users</p>
                <h3 class="sp-stat-number">4500</h3>
            </div>
        </div>
        
        <div class="sp-stat-card">
            <div class="sp-stat-icon">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M20 21C20 16.5817 16.4183 13 12 13C7.58172 13 4 16.5817 4 21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="sp-stat-content">
                <p class="sp-stat-label">Active Users</p>
                <h3 class="sp-stat-number">3500</h3>
            </div>
        </div>
        
        <div class="sp-stat-card">
            <div class="sp-stat-icon new-user">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M20 21C20 16.5817 16.4183 13 12 13C7.58172 13 4 16.5817 4 21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M19 8V14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M16 11H22" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="sp-stat-content">
                <p class="sp-stat-label">New Users</p>
                <h3 class="sp-stat-number">500</h3>
            </div>
        </div>
        
        <div class="sp-stat-card">
            <div class="sp-stat-icon inactive">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M20 21C20 16.5817 16.4183 13 12 13C7.58172 13 4 16.5817 4 21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M17 9L21 13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M21 9L17 13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="sp-stat-content">
                <p class="sp-stat-label">Inactive Users</p>
                <h3 class="sp-stat-number">500</h3>
            </div>
        </div>
    </div>

    <!-- Main Table Container -->
    <div class="sp-main-table-container">
        <!-- Search and Filter Toolbar -->
        <div class="sp-toolbar">
            <div class="sp-search-wrapper">
                <svg class="sp-search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/>
                    <path d="M21 21L16.65 16.65" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <input type="text" class="sp-search-input" id="userSearch" placeholder="Search by name, email, or ID">
            </div>
            <div class="sp-toolbar-actions">
                <button class="sp-btn-toolbar" id="sortBtn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M22 3H2L10 12.46V19L14 21V12.46L22 3Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Sort by</span>
                </button>
                <button class="sp-btn-toolbar" id="refreshBtn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1 4V10H7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3.51 15A9 9 0 1 0 5.64 5.64L1 10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Refresh</span>
                </button>
            </div>
        </div>

        <!-- Users Table -->
        <div class="sp-table-container">
            <table class="sp-users-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Contact</th>
                        <th>Sleep Status</th>
                        <th>Status</th>
                        <th>Last Active</th>
                    </tr>
                </thead>
                <tbody id="usersTableBody">
                    <tr>
                        <td>
                            <div class="sp-user-cell">
                                <div class="sp-user-avatar">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.5"/>
                                        <path d="M20 21C20 16.5817 16.4183 13 12 13C7.58172 13 4 16.5817 4 21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                    </svg>
                                </div>
                                <div class="sp-user-info">
                                    <div class="sp-user-name">Alfonso de</div>
                                    <div class="sp-user-id">ID #418230</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="sp-contact-cell">
                                <div class="sp-contact-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M4 4H20C21.1 4 22 4.9 22 6V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V6C2 4.9 2.9 4 4 4Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M22 6L12 13L2 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <div class="sp-contact-info">
                                    <div class="sp-contact-email">Alfonso.de@gmail.com</div>
                                    <div class="sp-contact-phone">+62123456789</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="sp-sleep-info">
                                <div class="sp-sleep-avg">Avg. Sleep:  7.2h</div>
                                <div class="sp-sleep-quality">Quality: 85%</div>
                            </div>
                        </td>
                        <td>
                            <span class="sp-status-badge sp-active">Active</span>
                        </td>
                        <td>
                            <div class="sp-last-active">
                                2024-02-01<br>14:30
                            </div>
                        </td>
                    </tr>
                    
                    <tr>
                        <td>
                            <div class="sp-user-cell">
                                <div class="sp-user-avatar">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.5"/>
                                        <path d="M20 21C20 16.5817 16.4183 13 12 13C7.58172 13 4 16.5817 4 21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                    </svg>
                                </div>
                                <div class="sp-user-info">
                                    <div class="sp-user-name">Alfonso de</div>
                                    <div class="sp-user-id">ID #418230</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="sp-contact-cell">
                                <div class="sp-contact-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M4 4H20C21.1 4 22 4.9 22 6V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V6C2 4.9 2.9 4 4 4Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M22 6L12 13L2 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <div class="sp-contact-info">
                                    <div class="sp-contact-email">Alfonso.de@gmail.com</div>
                                    <div class="sp-contact-phone">+62123456789</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="sp-sleep-info">
                                <div class="sp-sleep-avg">Avg. Sleep:  1.2h</div>
                                <div class="sp-sleep-quality">Quality: 20%</div>
                            </div>
                        </td>
                        <td>
                            <span class="sp-status-badge sp-inactive">Not Active</span>
                        </td>
                        <td>
                            <div class="sp-last-active">
                                2024-02-01<br>14:30
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Refresh button animation
document.getElementById('refreshBtn').addEventListener('click', function() {
    const icon = this.querySelector('svg');
    icon.style.animation = 'spin 1s linear';
    setTimeout(() => {
        icon.style.animation = '';
    }, 1000);
});
</script>
@endpush