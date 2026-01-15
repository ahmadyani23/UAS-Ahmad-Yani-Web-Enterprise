@extends('layouts.dashboard')

@section('title', 'Sleep Report - Sleepy Panda')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/report.css') }}">
@endpush

@section('content')
<div class="rp-container">
    <!-- Stats Cards -->
    <div class="rp-stats-grid">
        <div class="rp-stat-card">
            <div class="rp-stat-icon">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M20 21C20 16.5817 16.4183 13 12 13C7.58172 13 4 16.5817 4 21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="rp-stat-content">
                <p class="rp-stat-label">Total Users</p>
                <h3 class="rp-stat-value" id="statTotalUsers">5500</h3>
            </div>
        </div>

        <div class="rp-stat-card">
            <div class="rp-stat-icon red">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M20 21C20 16.5817 16.4183 13 12 13C7.58172 13 4 16.5817 4 21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="rp-stat-content">
                <p class="rp-stat-label">Insomnia Cases</p>
                <h3 class="rp-stat-value" id="statInsomnia">700</h3>
            </div>
        </div>

        <div class="rp-stat-card">
            <div class="rp-stat-icon">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M12 6V12L16 14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="rp-stat-content">
                <p class="rp-stat-label">Time to Sleep</p>
                <h3 class="rp-stat-value" id="statTimeToSleep">110 min</h3>
            </div>
        </div>

        <div class="rp-stat-card">
            <div class="rp-stat-icon">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M12 6V12L16 14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="rp-stat-content">
                <p class="rp-stat-label">Avarage Sleep Time</p>
                <h3 class="rp-stat-value" id="statAvgSleep">5.5 h</h3>
            </div>
        </div>
    </div>

    <!-- Main Content Box -->
    <div class="rp-main-box">
        <!-- Left Side: Chart -->
        <div class="rp-chart-area">
            <!-- Chart with Date Selector -->
            <div class="rp-chart-content">
                <div class="rp-chart-header">
                    <h3 class="rp-chart-title">Users</h3>
                    <div class="rp-filter-date-group">
                        <!-- Filter Dropdown -->
                        <div class="rp-filter-dropdown" id="chartFilter" onclick="toggleChartFilter()">
                            <span id="chartFilterText">Daily</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 9L12 15L18 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <div class="rp-filter-menu" id="chartFilterMenu">
                                <div class="rp-filter-item" onclick="selectFilter('daily', event)">Daily</div>
                                <div class="rp-filter-item" onclick="selectFilter('weekly', event)">Weekly</div>
                                <div class="rp-filter-item" onclick="selectFilter('monthly', event)">Monthly</div>
                            </div>
                        </div>
                        <!-- Date Badge -->
                        <div class="rp-date-badge" id="dateBadge">
                            <span id="dateBadgeText">13 Agustus 2023</span>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 9L12 15L18 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="rp-chart-wrapper">
                    <canvas id="sleepPatternChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Right Side: Alert Insomnia -->
        <div class="rp-alert-area">
            <h3 class="rp-alert-title">Alert Insomnia Terbaru</h3>
            <div class="rp-alert-list" id="alertList">
                <!-- Daily Alerts -->
                <div class="alert-group" id="dailyAlerts">
                    <!-- Alert Item 1 -->
                    <div class="rp-alert-item">
                        <div class="rp-alert-header">
                            <p class="rp-alert-date">13 Agustus 2023</p>
                            <p class="rp-alert-time">30 menit yang lalu</p>
                        </div>
                        <div class="rp-alert-body">
                            <div class="rp-alert-bell">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="rp-alert-content">
                                <div class="rp-user-info">
                                    <span class="rp-user-emoji">😊</span>
                                    <span class="rp-user-id">User ID #12145</span>
                                </div>
                                <div class="rp-sleep-detail">
                                    <div class="rp-sleep-icon">🌙</div>
                                    <div class="rp-sleep-text">
                                        <p class="rp-sleep-label">Avarage Durasi<br>tidur</p>
                                        <p class="rp-sleep-value">1 Jam 30 Menit</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="rp-alert-footer">Tidak Tidur selama 29 jam terakhir</p>
                    </div>

                    <!-- Alert Item 2 -->
                    <div class="rp-alert-item">
                        <div class="rp-alert-header">
                            <p class="rp-alert-date">13 Agustus 2023</p>
                            <p class="rp-alert-time">2 jam yang lalu</p>
                        </div>
                        <div class="rp-alert-body">
                            <div class="rp-alert-bell">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="rp-alert-content">
                                <div class="rp-user-info">
                                    <span class="rp-user-emoji">😊</span>
                                    <span class="rp-user-id">User ID #17308</span>
                                </div>
                                <div class="rp-sleep-detail">
                                    <div class="rp-sleep-icon">🌙</div>
                                    <div class="rp-sleep-text">
                                        <p class="rp-sleep-label">Avarage Durasi<br>tidur</p>
                                        <p class="rp-sleep-value">1 Jam 15 Menit</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="rp-alert-footer">Tidak Tidur selama 34 jam terakhir</p>
                    </div>

                    <!-- Alert Item 3 -->
                    <div class="rp-alert-item">
                        <div class="rp-alert-header">
                            <p class="rp-alert-date">13 Agustus 2023</p>
                            <p class="rp-alert-time">3 jam yang lalu</p>
                        </div>
                        <div class="rp-alert-body">
                            <div class="rp-alert-bell">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="rp-alert-content">
                                <div class="rp-user-info">
                                    <span class="rp-user-emoji">😊</span>
                                    <span class="rp-user-id">User ID #18432</span>
                                </div>
                                <div class="rp-sleep-detail">
                                    <div class="rp-sleep-icon">🌙</div>
                                    <div class="rp-sleep-text">
                                        <p class="rp-sleep-label">Avarage Durasi<br>tidur</p>
                                        <p class="rp-sleep-value">1 Jam 25 Menit</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="rp-alert-footer">Tidak Tidur selama 32 jam terakhir</p>
                    </div>

                    <!-- Alert Item 4 -->
                    <div class="rp-alert-item">
                        <div class="rp-alert-header">
                            <p class="rp-alert-date">13 Agustus 2023</p>
                            <p class="rp-alert-time">5 jam yang lalu</p>
                        </div>
                        <div class="rp-alert-body">
                            <div class="rp-alert-bell">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="rp-alert-content">
                                <div class="rp-user-info">
                                    <span class="rp-user-emoji">😊</span>
                                    <span class="rp-user-id">User ID #28173</span>
                                </div>
                                <div class="rp-sleep-detail">
                                    <div class="rp-sleep-icon">🌙</div>
                                    <div class="rp-sleep-text">
                                        <p class="rp-sleep-label">Avarage Durasi<br>tidur</p>
                                        <p class="rp-sleep-value">1 Jam 40 Menit</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="rp-alert-footer">Tidak Tidur selama 36 jam terakhir</p>
                    </div>
                </div>

                <!-- Weekly Alerts (hidden by default) -->
                <div class="alert-group" id="weeklyAlerts" style="display: none;">
                    <div class="rp-alert-item">
                        <div class="rp-alert-header">
                            <p class="rp-alert-date">15 Agustus 2023</p>
                            <p class="rp-alert-time">15 menit yang lalu</p>
                        </div>
                        <div class="rp-alert-body">
                            <div class="rp-alert-bell">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="rp-alert-content">
                                <div class="rp-user-info">
                                    <span class="rp-user-emoji">😊</span>
                                    <span class="rp-user-id">User ID #12388</span>
                                </div>
                                <div class="rp-sleep-detail">
                                    <div class="rp-sleep-icon">🌙</div>
                                    <div class="rp-sleep-text">
                                        <p class="rp-sleep-label">Avarage Durasi<br>tidur</p>
                                        <p class="rp-sleep-value">1 Jam 35 Menit</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="rp-alert-footer">Tidak Tidur selama 36 jam terakhir</p>
                    </div>

                    <div class="rp-alert-item">
                        <div class="rp-alert-header">
                            <p class="rp-alert-date">14 Agustus 2023</p>
                            <p class="rp-alert-time">1 hari yang lalu</p>
                        </div>
                        <div class="rp-alert-body">
                            <div class="rp-alert-bell">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="rp-alert-content">
                                <div class="rp-user-info">
                                    <span class="rp-user-emoji">😊</span>
                                    <span class="rp-user-id">User ID #16902</span>
                                </div>
                                <div class="rp-sleep-detail">
                                    <div class="rp-sleep-icon">🌙</div>
                                    <div class="rp-sleep-text">
                                        <p class="rp-sleep-label">Avarage Durasi<br>tidur</p>
                                        <p class="rp-sleep-value">1 Jam 20 Menit</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="rp-alert-footer">Tidak Tidur selama 20 jam terakhir</p>
                    </div>

                    <div class="rp-alert-item">
                        <div class="rp-alert-header">
                            <p class="rp-alert-date">13 Agustus 2023</p>
                            <p class="rp-alert-time">2 hari yang lalu</p>
                        </div>
                        <div class="rp-alert-body">
                            <div class="rp-alert-bell">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="rp-alert-content">
                                <div class="rp-user-info">
                                    <span class="rp-user-emoji">😊</span>
                                    <span class="rp-user-id">User ID #12402</span>
                                </div>
                                <div class="rp-sleep-detail">
                                    <div class="rp-sleep-icon">🌙</div>
                                    <div class="rp-sleep-text">
                                        <p class="rp-sleep-label">Avarage Durasi<br>tidur</p>
                                        <p class="rp-sleep-value">95 Menit</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="rp-alert-footer">Tidak Tidur selama 27 jam terakhir</p>
                    </div>

                    <div class="rp-alert-item">
                        <div class="rp-alert-header">
                            <p class="rp-alert-date">12 Agustus 2023</p>
                            <p class="rp-alert-time">3 hari yang lalu</p>
                        </div>
                        <div class="rp-alert-body">
                            <div class="rp-alert-bell">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="rp-alert-content">
                                <div class="rp-user-info">
                                    <span class="rp-user-emoji">😊</span>
                                    <span class="rp-user-id">User ID #12455</span>
                                </div>
                                <div class="rp-sleep-detail">
                                    <div class="rp-sleep-icon">🌙</div>
                                    <div class="rp-sleep-text">
                                        <p class="rp-sleep-label">Avarage Durasi<br>tidur</p>
                                        <p class="rp-sleep-value">1 Jam 1 Menit</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="rp-alert-footer">Tidak Tidur selama 38 jam terakhir</p>
                    </div>
                </div>

                <!-- Monthly Alerts (hidden by default) -->
                <div class="alert-group" id="monthlyAlerts" style="display: none;">
                    <div class="rp-alert-item">
                        <div class="rp-alert-header">
                            <p class="rp-alert-date">10 September 2023</p>
                            <p class="rp-alert-time">30 menit yang lalu</p>
                        </div>
                        <div class="rp-alert-body">
                            <div class="rp-alert-bell">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="rp-alert-content">
                                <div class="rp-user-info">
                                    <span class="rp-user-emoji">😊</span>
                                    <span class="rp-user-id">User ID #12145</span>
                                </div>
                                <div class="rp-sleep-detail">
                                    <div class="rp-sleep-icon">🌙</div>
                                    <div class="rp-sleep-text">
                                        <p class="rp-sleep-label">Avarage Durasi<br>tidur</p>
                                        <p class="rp-sleep-value">1 Jam 30 Menit</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="rp-alert-footer">Tidak Tidur selama 29 jam terakhir</p>
                    </div>

                    <div class="rp-alert-item">
                        <div class="rp-alert-header">
                            <p class="rp-alert-date">24 Agustus 2023</p>
                            <p class="rp-alert-time">17 hari yang lalu</p>
                        </div>
                        <div class="rp-alert-body">
                            <div class="rp-alert-bell">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="rp-alert-content">
                                <div class="rp-user-info">
                                    <span class="rp-user-emoji">😊</span>
                                    <span class="rp-user-id">User ID #17308</span>
                                </div>
                                <div class="rp-sleep-detail">
                                    <div class="rp-sleep-icon">🌙</div>
                                    <div class="rp-sleep-text">
                                        <p class="rp-sleep-label">Avarage Durasi<br>tidur</p>
                                        <p class="rp-sleep-value">1 Jam 15 Menit</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="rp-alert-footer">Tidak Tidur selama 34 jam terakhir</p>
                    </div>

                    <div class="rp-alert-item">
                        <div class="rp-alert-header">
                            <p class="rp-alert-date">13 Juli 2023</p>
                            <p class="rp-alert-time">57 hari yang lalu</p>
                        </div>
                        <div class="rp-alert-body">
                            <div class="rp-alert-bell">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="rp-alert-content">
                                <div class="rp-user-info">
                                    <span class="rp-user-emoji">😊</span>
                                    <span class="rp-user-id">User ID #18432</span>
                                </div>
                                <div class="rp-sleep-detail">
                                    <div class="rp-sleep-icon">🌙</div>
                                    <div class="rp-sleep-text">
                                        <p class="rp-sleep-label">Avarage Durasi<br>tidur</p>
                                        <p class="rp-sleep-value">1 Jam 25 Menit</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="rp-alert-footer">Tidak Tidur selama 32 jam terakhir</p>
                    </div>

                    <div class="rp-alert-item">
                        <div class="rp-alert-header">
                            <p class="rp-alert-date">20 Juni 2023</p>
                            <p class="rp-alert-time">80 hari yang lalu</p>
                        </div>
                        <div class="rp-alert-body">
                            <div class="rp-alert-bell">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="rp-alert-content">
                                <div class="rp-user-info">
                                    <span class="rp-user-emoji">😊</span>
                                    <span class="rp-user-id">User ID #28173</span>
                                </div>
                                <div class="rp-sleep-detail">
                                    <div class="rp-sleep-icon">🌙</div>
                                    <div class="rp-sleep-text">
                                        <p class="rp-sleep-label">Avarage Durasi<br>tidur</p>
                                        <p class="rp-sleep-value">1 Jam 40 Menit</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="rp-alert-footer">Tidak Tidur selama 36 jam terakhir</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
let chartInstance = null;
let currentFilter = 'daily';

// Stats data for different views
const statsData = {
    daily: { totalUsers: '5500', insomnia: '700', timeToSleep: '110 min', avgSleep: '5.5 h' },
    weekly: { totalUsers: '4500', insomnia: '900', timeToSleep: '90 min', avgSleep: '5.2 h' },
    monthly: { totalUsers: '3800', insomnia: '800', timeToSleep: '140 min', avgSleep: '5.0 h' }
};

// Date labels for different views
const dateLabels = {
    daily: '13 Agustus 2023',
    weekly: '12 Agustus - 18<br>Agustus 2023',
    monthly: 'Agustus 2023'
};

// Toggle filter dropdown
function toggleChartFilter() {
    const menu = document.getElementById('chartFilterMenu');
    menu.classList.toggle('show');
}

// Select filter
function selectFilter(filter, event) {
    event.stopPropagation();
    currentFilter = filter;
    document.getElementById('chartFilterText').textContent = filter.charAt(0).toUpperCase() + filter.slice(1);
    document.getElementById('chartFilterMenu').classList.remove('show');
    
    // Update stats
    const stats = statsData[filter];
    document.getElementById('statTotalUsers').textContent = stats.totalUsers;
    document.getElementById('statInsomnia').textContent = stats.insomnia;
    document.getElementById('statTimeToSleep').textContent = stats.timeToSleep;
    document.getElementById('statAvgSleep').textContent = stats.avgSleep;
    
    // Update date badge
    document.getElementById('dateBadgeText').innerHTML = dateLabels[filter];
    
    // Toggle alert groups
    document.getElementById('dailyAlerts').style.display = filter === 'daily' ? 'block' : 'none';
    document.getElementById('weeklyAlerts').style.display = filter === 'weekly' ? 'block' : 'none';
    document.getElementById('monthlyAlerts').style.display = filter === 'monthly' ? 'block' : 'none';
    
    createChart(filter);
}

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    const dropdown = document.getElementById('chartFilter');
    const menu = document.getElementById('chartFilterMenu');
    if (!dropdown.contains(e.target)) {
        menu.classList.remove('show');
    }
});

// Chart data for different views
const chartData = {
    daily: {
        labels: ['22:00', '23:00', '00:00', '01:00', '02:00', '03:00'],
        data: [1000, 50, 1000, 2300, 1950, 100],
        max: 2500
    },
    weekly: {
        labels: ['22:00', '23:00', '00:00', '01:00', '02:00', '03:00'],
        data: [50, 30, 1000, 2100, 1900, 50],
        max: 2500
    },
    monthly: {
        labels: ['22:00', '23:00', '00:00', '01:00', '02:00', '03:00'],
        data: [1000, 50, 1000, 2300, 1950, 100],
        max: 2500
    }
};

// Create chart function
function createChart(filter) {
    const ctx = document.getElementById('sleepPatternChart');
    if (!ctx) return;

    const data = chartData[filter];

    if (chartInstance) {
        chartInstance.destroy();
    }

    chartInstance = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: data.labels,
            datasets: [{
                label: 'Users',
                data: data.data,
                backgroundColor: '#AF5579',
                borderRadius: 6,
                barThickness: 35
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1,
                    displayColors: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: data.max,
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)',
                        drawBorder: false
                    },
                    ticks: {
                        color: 'rgba(255, 255, 255, 0.5)',
                        font: { size: 11 },
                        stepSize: 500
                    },
                    border: { display: false }
                },
                x: {
                    grid: {
                        display: false,
                        drawBorder: false
                    },
                    ticks: {
                        color: 'rgba(255, 255, 255, 0.5)',
                        font: { size: 11 }
                    },
                    border: { display: false }
                }
            }
        }
    });
}

// Initialize chart with daily view
createChart('daily');
</script>
@endpush