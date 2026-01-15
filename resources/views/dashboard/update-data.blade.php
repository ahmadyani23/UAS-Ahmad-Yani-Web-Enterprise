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
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="sp-stat-content">
                <p class="sp-stat-label">Total Users</p>
                <h3 class="sp-stat-number">4500</h3>
            </div>
        </div>
        
        <div class="sp-stat-card">
            <div class="sp-stat-icon">
                <i class="bi bi-person-check-fill"></i>
            </div>
            <div class="sp-stat-content">
                <p class="sp-stat-label">Active Users</p>
                <h3 class="sp-stat-number">3500</h3>
            </div>
        </div>
        
        <div class="sp-stat-card">
            <div class="sp-stat-icon">
                <i class="bi bi-person-plus-fill"></i>
            </div>
            <div class="sp-stat-content">
                <p class="sp-stat-label">New Users</p>
                <h3 class="sp-stat-number">500</h3>
            </div>
        </div>
        
        <div class="sp-stat-card">
            <div class="sp-stat-icon">
                <i class="bi bi-person-x-fill"></i>
            </div>
            <div class="sp-stat-content">
                <p class="sp-stat-label">Inactive Users</p>
                <h3 class="sp-stat-number">500</h3>
            </div>
        </div>
    </div>

    <!-- Search and Filter Toolbar -->
    <div class="sp-toolbar">
        <div class="sp-search-wrapper">
            <i class="bi bi-search sp-search-icon"></i>
            <input type="text" class="sp-search-input" id="userSearch" placeholder="Search by name, email, or ID">
        </div>
        <div class="sp-toolbar-actions">
            <button class="sp-btn-toolbar" id="sortBtn">
                <i class="bi bi-funnel-fill"></i>
                <span>Sort by</span>
            </button>
            <button class="sp-btn-toolbar" id="refreshBtn">
                <i class="bi bi-arrow-clockwise"></i>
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
                                <i class="bi bi-person-circle"></i>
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
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <div class="sp-contact-info">
                                <div class="sp-contact-email">Alfonso.de@gmail.com</div>
                                <div class="sp-contact-phone">+6212345678</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="sp-sleep-info">
                            <div class="sp-sleep-avg">Avg. Sleep: 7.2h</div>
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
                                <i class="bi bi-person-circle"></i>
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
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <div class="sp-contact-info">
                                <div class="sp-contact-email">Alfonso.de@gmail.com</div>
                                <div class="sp-contact-phone">+6212345678</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="sp-sleep-info">
                            <div class="sp-sleep-avg">Avg. Sleep: 12h</div>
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

    <!-- Pagination -->
    <div class="sp-pagination-wrapper">
        <ul class="sp-pagination">
            <li class="sp-page-item disabled">
                <a href="#" class="sp-page-link">
                    <i class="bi bi-chevron-left"></i>
                </a>
            </li>
            <li class="sp-page-item active">
                <a href="#" class="sp-page-link">1</a>
            </li>
            <li class="sp-page-item">
                <a href="#" class="sp-page-link">2</a>
            </li>
            <li class="sp-page-item">
                <a href="#" class="sp-page-link">3</a>
            </li>
            <li class="sp-page-item">
                <a href="#" class="sp-page-link">
                    <i class="bi bi-chevron-right"></i>
                </a>
            </li>
        </ul>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade sp-modal" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel">
                    <i class="bi bi-pencil-square"></i>
                    Edit User Data
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editUserForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="sp-form-group">
                                <label class="sp-form-label">Full Name</label>
                                <input type="text" class="sp-form-control" id="editUserName" placeholder="Enter full name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="sp-form-group">
                                <label class="sp-form-label">User ID</label>
                                <input type="text" class="sp-form-control" id="editUserId" placeholder="User ID" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="sp-form-group">
                                <label class="sp-form-label">Email Address</label>
                                <input type="email" class="sp-form-control" id="editUserEmail" placeholder="email@example.com">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="sp-form-group">
                                <label class="sp-form-label">Phone Number</label>
                                <input type="tel" class="sp-form-control" id="editUserPhone" placeholder="+62xxx">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="sp-form-group">
                                <label class="sp-form-label">Status</label>
                                <select class="sp-form-control" id="editUserStatus">
                                    <option value="active">Active</option>
                                    <option value="inactive">Not Active</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="sp-form-group">
                                <label class="sp-form-label">Sleep Quality</label>
                                <input type="number" class="sp-form-control" id="editSleepQuality" placeholder="0-100" min="0" max="100">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="sp-btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="sp-btn-primary" id="saveUserBtn">
                    <i class="bi bi-check-circle-fill"></i>
                    Save Changes
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/update-data.js') }}"></script>
@endpush