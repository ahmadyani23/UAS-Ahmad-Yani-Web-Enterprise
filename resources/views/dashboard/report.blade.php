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
            <i class="fas fa-user rp-stat-icon-direct"></i>
            <div class="rp-stat-content">
                <p class="rp-stat-label">Total Users</p>
                <h3 class="rp-stat-value">5500</h3>
            </div>
        </div>

        <div class="rp-stat-card">
            <i class="fas fa-user-injured rp-stat-icon-direct red"></i>
            <div class="rp-stat-content">
                <p class="rp-stat-label">Insomnia Cases</p>
                <h3 class="rp-stat-value">700</h3>
            </div>
        </div>

        <div class="rp-stat-card">
            <i class="fas fa-clock rp-stat-icon-direct"></i>
            <div class="rp-stat-content">
                <p class="rp-stat-label">Time to Sleep</p>
                <h3 class="rp-stat-value">110 min</h3>
            </div>
        </div>

        <div class="rp-stat-card">
            <i class="fas fa-moon rp-stat-icon-direct"></i>
            <div class="rp-stat-content">
                <p class="rp-stat-label">Average Sleep Time</p>
                <h3 class="rp-stat-value">5.5 h</h3>
            </div>
        </div>
    </div>

    <!-- Main Content Box -->
    <div class="rp-main-box">
        <!-- Left Side: Chart -->
        <div class="rp-chart-area">
            <!-- Filter Dropdown -->
            <div class="rp-filter-section">
                <select class="rp-filter-dropdown" id="chartFilter">
                    <option value="daily" selected>Daily</option>
                    <option value="weekly">Weekly</option>
                    <option value="monthly">Monthly</option>
                </select>
            </div>

            <!-- Chart with Date Selector -->
            <div class="rp-chart-content">
                <div class="rp-chart-header">
                    <h3 class="rp-chart-title">Users</h3>
                    <select class="rp-date-selector" id="dateSelector">
                        <option value="13-08-2023">13 Agustus 2023</option>
                        <option value="14-08-2023">14 Agustus 2023</option>
                        <option value="15-08-2023">15 Agustus 2023</option>
                    </select>
                </div>
                <div class="rp-chart-wrapper">
                    <canvas id="sleepPatternChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Right Side: Alert Insomnia -->
        <div class="rp-alert-area">
            <h3 class="rp-alert-title">Alert Insomnia Terbaru</h3>
            <div class="rp-alert-list">
                <!-- Alert Item 1 -->
                <div class="rp-alert-item">
                    <div class="rp-alert-header">
                        <p class="rp-alert-date">13 Agustus 2023</p>
                        <p class="rp-alert-time">30 menit yang lalu</p>
                    </div>
                    <div class="rp-alert-body">
                        <i class="fas fa-bell rp-alert-bell"></i>
                        <div class="rp-alert-content">
                            <div class="rp-user-info">
                                <span class="rp-user-emoji">😊</span>
                                <span class="rp-user-id">User ID #12145</span>
                            </div>
                            <div class="rp-sleep-detail">
                                <i class="fas fa-bed rp-sleep-icon"></i>
                                <div class="rp-sleep-text">
                                    <p class="rp-sleep-label">Average Durasi tidur</p>
                                    <p class="rp-sleep-value">1 Jam 30 Menit</p>
                                </div>
                            </div>
                            <p class="rp-alert-footer">Tidak Tidur selama 29 jam terakhir</p>
                        </div>
                    </div>
                </div>

                <!-- Alert Item 2 -->
                <div class="rp-alert-item">
                    <div class="rp-alert-header">
                        <p class="rp-alert-date">13 Agustus 2023</p>
                        <p class="rp-alert-time">2 jam yang lalu</p>
                    </div>
                    <div class="rp-alert-body">
                        <i class="fas fa-bell rp-alert-bell"></i>
                        <div class="rp-alert-content">
                            <div class="rp-user-info">
                                <span class="rp-user-emoji">😊</span>
                                <span class="rp-user-id">User ID #17308</span>
                            </div>
                            <div class="rp-sleep-detail">
                                <i class="fas fa-bed rp-sleep-icon"></i>
                                <div class="rp-sleep-text">
                                    <p class="rp-sleep-label">Average Durasi tidur</p>
                                    <p class="rp-sleep-value">1 Jam 1 Menit</p>
                                </div>
                            </div>
                            <p class="rp-alert-footer">Tidak Tidur selama 34 jam terakhir</p>
                        </div>
                    </div>
                </div>

                <!-- Alert Item 3 -->
                <div class="rp-alert-item">
                    <div class="rp-alert-header">
                        <p class="rp-alert-date">13 Agustus 2023</p>
                        <p class="rp-alert-time">3 jam yang lalu</p>
                    </div>
                    <div class="rp-alert-body">
                        <i class="fas fa-bell rp-alert-bell"></i>
                        <div class="rp-alert-content">
                            <div class="rp-user-info">
                                <span class="rp-user-emoji">😊</span>
                                <span class="rp-user-id">User ID #18432</span>
                            </div>
                            <div class="rp-sleep-detail">
                                <i class="fas fa-bed rp-sleep-icon"></i>
                                <div class="rp-sleep-text">
                                    <p class="rp-sleep-label">Average Durasi tidur</p>
                                    <p class="rp-sleep-value">1 Jam 25 Menit</p>
                                </div>
                            </div>
                            <p class="rp-alert-footer">Tidak Tidur selama 32 jam terakhir</p>
                        </div>
                    </div>
                </div>

                <!-- Alert Item 4 -->
                <div class="rp-alert-item">
                    <div class="rp-alert-header">
                        <p class="rp-alert-date">13 Agustus 2023</p>
                        <p class="rp-alert-time">5 jam yang lalu</p>
                    </div>
                    <div class="rp-alert-body">
                        <i class="fas fa-bell rp-alert-bell"></i>
                        <div class="rp-alert-content">
                            <div class="rp-user-info">
                                <span class="rp-user-emoji">😊</span>
                                <span class="rp-user-id">User ID #28173</span>
                            </div>
                            <div class="rp-sleep-detail">
                                <i class="fas fa-bed rp-sleep-icon"></i>
                                <div class="rp-sleep-text">
                                    <p class="rp-sleep-label">Average Durasi tidur</p>
                                    <p class="rp-sleep-value">1 Jam 40 Menit</p>
                                </div>
                            </div>
                            <p class="rp-alert-footer">Tidak Tidur selama 36 jam terakhir</p>
                        </div>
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

// Chart data for different views
const chartData = {
    daily: {
        labels: ['22:00', '23:00', '00:00', '01:00', '02:00', '03:00', '04:00'],
        data: [950, 50, 1000, 2300, 1950, 850, 150],
        max: 2500
    },
    weekly: {
        labels: ['22:00', '23:00', '00:00', '01:00', '02:00', '03:00', '04:00'],
        data: [50, 30, 1000, 2100, 1900, 300, 200],
        max: 2500
    },
    monthly: {
        labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
        data: [4200, 3800, 4500, 4100],
        max: 5000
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
                backgroundColor: data.data.map(value => {
                    const maxValue = Math.max(...data.data);
                    const intensity = value / maxValue;
                    if (intensity > 0.8) return 'rgba(248, 113, 113, 0.9)';
                    if (intensity > 0.6) return 'rgba(248, 113, 113, 0.8)';
                    if (intensity > 0.4) return 'rgba(248, 113, 113, 0.7)';
                    return 'rgba(248, 113, 113, 0.6)';
                }),
                borderRadius: 8,
                borderSkipped: false,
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
                        stepSize: filter === 'monthly' ? 1000 : 500
                    },
                    border: { display: false }
                },
                x: {
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)',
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

// Filter change handler
document.getElementById('chartFilter').addEventListener('change', function() {
    createChart(this.value);
});
</script>
@endpush