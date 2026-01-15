@extends('layouts.dashboard')

@section('title', 'Jurnal Tidur Report')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/jurnal.css') }}">
@endpush

@section('content')
<div class="sp-jurnal-header">
    <h1 class="sp-jurnal-title">Jurnal Tidur Report</h1>
</div>

<div class="sp-jurnal-main-container">
    <!-- Filter Dropdown -->
    <div class="sp-filter-row">
        <div class="sp-view-filter-dropdown" id="viewDropdown" onclick="toggleViewDropdown()">
            <span id="viewDropdownText">Daily</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6 9L12 15L18 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <div class="sp-view-dropdown-menu" id="viewDropdownMenu">
                <div class="sp-view-dropdown-item" onclick="switchView('daily', event)">Daily</div>
                <div class="sp-view-dropdown-item" onclick="switchView('weekly', event)">Weekly</div>
                <div class="sp-view-dropdown-item" onclick="switchView('monthly', event)">Monthly</div>
            </div>
        </div>
    </div>

    <!-- Daily View -->
    <div class="sp-view-content active" id="dailyView">
        <div class="sp-jurnal-grid">
            <!-- Left Side: Journal Cards -->
            <div class="sp-jurnal-cards-wrapper">
                <div class="sp-jurnal-card">
                    <p class="sp-jurnal-date">12 Agustus 2023</p>
                    <div class="sp-jurnal-stats">
                        <div class="sp-stat-item">
                            <div class="sp-stat-emoji">😊</div>
                            <div class="sp-stat-info">
                                <p class="sp-stat-label">User</p>
                                <h4 class="sp-stat-value">1000</h4>
                            </div>
                        </div>
                        <div class="sp-stat-item">
                            <div class="sp-stat-emoji moon">🌙</div>
                            <div class="sp-stat-info">
                                <p class="sp-stat-label">Avarage Durasi<br>tidur</p>
                                <h4 class="sp-stat-value">7 jam 2 menit</h4>
                            </div>
                        </div>
                        <div class="sp-stat-item">
                            <div class="sp-stat-emoji star">⭐</div>
                            <div class="sp-stat-info">
                                <p class="sp-stat-label">Avarage Waktu<br>tidur</p>
                                <h4 class="sp-stat-value">21:30 - 06:10</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sp-jurnal-card">
                    <p class="sp-jurnal-date">12 Agustus 2023</p>
                    <div class="sp-jurnal-stats">
                        <div class="sp-stat-item">
                            <div class="sp-stat-emoji">😊</div>
                            <div class="sp-stat-info">
                                <p class="sp-stat-label">User</p>
                                <h4 class="sp-stat-value">1000</h4>
                            </div>
                        </div>
                        <div class="sp-stat-item">
                            <div class="sp-stat-emoji moon">🌙</div>
                            <div class="sp-stat-info">
                                <p class="sp-stat-label">Avarage Durasi<br>tidur</p>
                                <h4 class="sp-stat-value">7 jam 2 menit</h4>
                            </div>
                        </div>
                        <div class="sp-stat-item">
                            <div class="sp-stat-emoji star">⭐</div>
                            <div class="sp-stat-info">
                                <p class="sp-stat-label">Avarage Waktu<br>tidur</p>
                                <h4 class="sp-stat-value">21:30 - 06:10</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sp-jurnal-card">
                    <p class="sp-jurnal-date">12 Agustus 2023</p>
                    <div class="sp-jurnal-stats">
                        <div class="sp-stat-item">
                            <div class="sp-stat-emoji">😊</div>
                            <div class="sp-stat-info">
                                <p class="sp-stat-label">User</p>
                                <h4 class="sp-stat-value">1000</h4>
                            </div>
                        </div>
                        <div class="sp-stat-item">
                            <div class="sp-stat-emoji moon">🌙</div>
                            <div class="sp-stat-info">
                                <p class="sp-stat-label">Avarage Durasi<br>tidur</p>
                                <h4 class="sp-stat-value">7 jam 2 menit</h4>
                            </div>
                        </div>
                        <div class="sp-stat-item">
                            <div class="sp-stat-emoji star">⭐</div>
                            <div class="sp-stat-info">
                                <p class="sp-stat-label">Avarage Waktu<br>tidur</p>
                                <h4 class="sp-stat-value">21:30 - 06:10</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Chart Section -->
            <div class="sp-chart-section">
                <div class="sp-chart-header-jurnal">
                    <div class="sp-chart-date-badge">
                        <span>12 Agustus 2023</span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6 9L12 15L18 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>
                <div class="sp-chart-content">
                    <h3 class="sp-chart-title-jurnal">Users</h3>
                    <div class="sp-chart-container-jurnal">
                        <canvas id="usersChartDaily"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Weekly View -->
    <div class="sp-view-content" id="weeklyView">
        <div class="sp-jurnal-grid">
            <!-- Left Side: Weekly Stats Card -->
            <div class="sp-weekly-card">
                <p class="sp-weekly-date">1 Juni - 7 Juni 2023</p>
                <div class="sp-weekly-stats-grid">
                    <div class="sp-weekly-stat-item user-stat">
                        <div class="sp-weekly-stat-emoji">😊</div>
                        <div class="sp-weekly-stat-info">
                            <p class="sp-weekly-stat-label">User</p>
                            <h4 class="sp-weekly-stat-value">4000</h4>
                        </div>
                    </div>
                    <div class="sp-weekly-stat-item">
                        <div class="sp-weekly-stat-emoji moon">🌙</div>
                        <div class="sp-weekly-stat-info">
                            <p class="sp-weekly-stat-label">Average<br>Durasi tidur</p>
                            <h4 class="sp-weekly-stat-value">8 jam 2 menit</h4>
                        </div>
                    </div>
                    <div class="sp-weekly-stat-item">
                        <div class="sp-weekly-stat-emoji star">⭐</div>
                        <div class="sp-weekly-stat-info">
                            <p class="sp-weekly-stat-label">Total<br>Durasi tidur</p>
                            <h4 class="sp-weekly-stat-value">60 jam 51 menit</h4>
                        </div>
                    </div>
                    <div class="sp-weekly-stat-item">
                        <div class="sp-weekly-stat-emoji sleep">😴</div>
                        <div class="sp-weekly-stat-info">
                            <p class="sp-weekly-stat-label">Average<br>Mulai tidur</p>
                            <h4 class="sp-weekly-stat-value">21:08</h4>
                        </div>
                    </div>
                    <div class="sp-weekly-stat-item">
                        <div class="sp-weekly-stat-emoji wake">😊</div>
                        <div class="sp-weekly-stat-info">
                            <p class="sp-weekly-stat-label">Avarage<br>Bangun tidur</p>
                            <h4 class="sp-weekly-stat-value">06:30</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Chart Section -->
            <div class="sp-chart-section">
                <div class="sp-chart-header-jurnal">
                    <div class="sp-chart-date-badge">
                        <span>1 Juni -7 Juni 2023</span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6 9L12 15L18 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>
                <div class="sp-chart-content">
                    <div class="sp-chart-container-jurnal">
                        <canvas id="usersChartWeekly"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly View -->
    <div class="sp-view-content" id="monthlyView">
        <div class="sp-jurnal-grid">
            <!-- Left Side: Monthly Cards -->
            <div class="sp-monthly-cards-wrapper">
                <!-- Juni 2023 Card -->
                <div class="sp-monthly-card">
                    <p class="sp-monthly-date">Juni 2023</p>
                    <div class="sp-monthly-stats-grid">
                        <div class="sp-monthly-stat-row">
                            <div class="sp-monthly-stat-item">
                                <div class="sp-monthly-stat-emoji moon">🌙</div>
                                <div class="sp-monthly-stat-info">
                                    <p class="sp-monthly-stat-label">Average<br>Durasi tidur</p>
                                    <h4 class="sp-monthly-stat-value">8 jam 2 menit</h4>
                                </div>
                            </div>
                            <div class="sp-monthly-stat-item">
                                <div class="sp-monthly-stat-emoji star">⭐</div>
                                <div class="sp-monthly-stat-info">
                                    <p class="sp-monthly-stat-label">Total<br>Durasi tidur</p>
                                    <h4 class="sp-monthly-stat-value">60 jam 51 menit</h4>
                                </div>
                            </div>
                        </div>
                        <div class="sp-monthly-stat-row">
                            <div class="sp-monthly-stat-item user-stat">
                                <div class="sp-monthly-stat-emoji">😊</div>
                                <div class="sp-monthly-stat-info">
                                    <p class="sp-monthly-stat-label">User</p>
                                    <h4 class="sp-monthly-stat-value">5000</h4>
                                </div>
                            </div>
                        </div>
                        <div class="sp-monthly-stat-row">
                            <div class="sp-monthly-stat-item">
                                <div class="sp-monthly-stat-emoji sleep">😴</div>
                                <div class="sp-monthly-stat-info">
                                    <p class="sp-monthly-stat-label">Average<br>Mulai tidur</p>
                                    <h4 class="sp-monthly-stat-value">21:58</h4>
                                </div>
                            </div>
                            <div class="sp-monthly-stat-item">
                                <div class="sp-monthly-stat-emoji wake">😊</div>
                                <div class="sp-monthly-stat-info">
                                    <p class="sp-monthly-stat-label">Average<br>Bangun tidur</p>
                                    <h4 class="sp-monthly-stat-value">07:10</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mei 2023 Card -->
                <div class="sp-monthly-card">
                    <p class="sp-monthly-date">Mei 2023</p>
                    <div class="sp-monthly-stats-grid">
                        <div class="sp-monthly-stat-row">
                            <div class="sp-monthly-stat-item">
                                <div class="sp-monthly-stat-emoji moon">🌙</div>
                                <div class="sp-monthly-stat-info">
                                    <p class="sp-monthly-stat-label">Average<br>Durasi tidur</p>
                                    <h4 class="sp-monthly-stat-value">7 jam 35 menit</h4>
                                </div>
                            </div>
                            <div class="sp-monthly-stat-item">
                                <div class="sp-monthly-stat-emoji star">⭐</div>
                                <div class="sp-monthly-stat-info">
                                    <p class="sp-monthly-stat-label">Total<br>Durasi tidur</p>
                                    <h4 class="sp-monthly-stat-value">63 jam 18 menit</h4>
                                </div>
                            </div>
                        </div>
                        <div class="sp-monthly-stat-row">
                            <div class="sp-monthly-stat-item user-stat">
                                <div class="sp-monthly-stat-emoji">😊</div>
                                <div class="sp-monthly-stat-info">
                                    <p class="sp-monthly-stat-label">User</p>
                                    <h4 class="sp-monthly-stat-value">8000</h4>
                                </div>
                            </div>
                        </div>
                        <div class="sp-monthly-stat-row">
                            <div class="sp-monthly-stat-item">
                                <div class="sp-monthly-stat-emoji sleep">😴</div>
                                <div class="sp-monthly-stat-info">
                                    <p class="sp-monthly-stat-label">Average<br>Mulai tidur</p>
                                    <h4 class="sp-monthly-stat-value">22:48</h4>
                                </div>
                            </div>
                            <div class="sp-monthly-stat-item">
                                <div class="sp-monthly-stat-emoji wake">😊</div>
                                <div class="sp-monthly-stat-info">
                                    <p class="sp-monthly-stat-label">Average<br>Bangun tidur</p>
                                    <h4 class="sp-monthly-stat-value">06:40</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Chart Section -->
            <div class="sp-chart-section">
                <div class="sp-chart-header-jurnal">
                    <div class="sp-chart-date-badge">
                        <span>Juni 2023</span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6 9L12 15L18 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>
                <div class="sp-chart-content">
                    <div class="sp-chart-container-jurnal">
                        <canvas id="usersChartMonthly"></canvas>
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
// View toggle functions
function toggleViewDropdown() {
    const menu = document.getElementById('viewDropdownMenu');
    menu.classList.toggle('show');
}

function switchView(view, event) {
    event.stopPropagation();
    
    // Update dropdown text
    document.getElementById('viewDropdownText').textContent = view.charAt(0).toUpperCase() + view.slice(1);
    
    // Hide dropdown menu
    document.getElementById('viewDropdownMenu').classList.remove('show');
    
    // Toggle views
    document.querySelectorAll('.sp-view-content').forEach(el => el.classList.remove('active'));
    document.getElementById(view + 'View').classList.add('active');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    const dropdown = document.getElementById('viewDropdown');
    const menu = document.getElementById('viewDropdownMenu');
    if (!dropdown.contains(e.target)) {
        menu.classList.remove('show');
    }
});

// Chart configuration
Chart.defaults.color = 'rgba(255, 255, 255, 0.5)';
Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.05)';
Chart.defaults.font.family = 'Poppins';
Chart.defaults.font.size = 10;

// Daily Users Chart - Line Chart
const dailyCtx = document.getElementById('usersChartDaily').getContext('2d');
new Chart(dailyCtx, {
    type: 'line',
    data: {
        labels: ['0j', '2j', '4j', '6j', '8j'],
        datasets: [{
            label: 'Users',
            data: [0, 100, 500, 100, 800, 400, 1000, 800, 2500],
            borderColor: '#8B7EC8',
            backgroundColor: 'transparent',
            tension: 0.3,
            pointRadius: 3,
            pointBackgroundColor: '#8B7EC8',
            borderWidth: 2,
            pointBorderColor: '#8B7EC8',
            pointHoverRadius: 5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 2500,
                ticks: {
                    stepSize: 500,
                    color: 'rgba(255, 255, 255, 0.4)',
                    font: { size: 10 }
                },
                grid: {
                    color: 'rgba(255, 255, 255, 0.05)',
                    drawBorder: false
                }
            },
            x: {
                ticks: {
                    color: 'rgba(255, 255, 255, 0.5)',
                    font: { size: 10 }
                },
                grid: {
                    color: 'rgba(255, 255, 255, 0.05)',
                    drawBorder: false
                }
            }
        }
    }
});

// Weekly Users Chart - Bar Chart
const weeklyCtx = document.getElementById('usersChartWeekly').getContext('2d');
new Chart(weeklyCtx, {
    type: 'bar',
    data: {
        labels: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
        datasets: [{
            label: 'Hours',
            data: [5, 7, 4, 9, 7, 7, 3],
            backgroundColor: '#AF5579',
            borderRadius: 6,
            barThickness: 45
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 10,
                ticks: {
                    stepSize: 2,
                    callback: function(value) { return value + 'j'; },
                    color: 'rgba(255, 255, 255, 0.4)',
                    font: { size: 11 }
                },
                grid: {
                    color: 'rgba(255, 255, 255, 0.05)',
                    drawBorder: false
                }
            },
            x: {
                ticks: {
                    color: 'rgba(255, 255, 255, 0.5)',
                    font: { size: 11 }
                },
                grid: {
                    display: false,
                    drawBorder: false
                }
            }
        }
    }
});

// Monthly Users Chart - Bar Chart
const monthlyCtx = document.getElementById('usersChartMonthly').getContext('2d');
new Chart(monthlyCtx, {
    type: 'bar',
    data: {
        labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
        datasets: [{
            label: 'Hours',
            data: [4, 5, 7, 6],
            backgroundColor: '#AF5579',
            borderRadius: 6,
            barThickness: 55
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 10,
                ticks: {
                    stepSize: 2,
                    callback: function(value) { return value + 'j'; },
                    color: 'rgba(255, 255, 255, 0.4)',
                    font: { size: 11 }
                },
                grid: {
                    color: 'rgba(255, 255, 255, 0.05)',
                    drawBorder: false
                }
            },
            x: {
                ticks: {
                    color: 'rgba(255, 255, 255, 0.5)',
                    font: { size: 11 }
                },
                grid: {
                    display: false,
                    drawBorder: false
                }
            }
        }
    }
});
</script>
@endpush
