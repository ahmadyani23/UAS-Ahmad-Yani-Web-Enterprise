@extends('layouts.dashboard')

@section('title', 'Dashboard')

@push('styles')
<style>
canvas {
    max-height: 200px;
}
</style>
@endpush

@section('content')
<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-12 col-md-6 col-lg-4">
        <div class="sp-chart-card">
            <div class="sp-chart-header">
                <h3 class="sp-chart-title">Daily Report</h3>
                <div class="sp-chart-legend">
                    <div class="sp-legend-item">
                        <span class="sp-legend-dot female"></span>
                        <span>Female</span>
                    </div>
                    <div class="sp-legend-item">
                        <span class="sp-legend-dot male"></span>
                        <span>Male</span>
                    </div>
                </div>
            </div>
            <div class="sp-chart-container">
                <canvas id="dailyChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-lg-4">
        <div class="sp-chart-card">
            <div class="sp-chart-header">
                <h3 class="sp-chart-title">Weekly Report</h3>
                <div class="sp-chart-legend">
                    <div class="sp-legend-item">
                        <span class="sp-legend-dot female"></span>
                        <span>Female</span>
                    </div>
                    <div class="sp-legend-item">
                        <span class="sp-legend-dot male"></span>
                        <span>Male</span>
                    </div>
                </div>
            </div>
            <div class="sp-chart-container">
                <canvas id="weeklyChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="sp-chart-card">
            <div class="sp-chart-header">
                <h3 class="sp-chart-title">Monthly Report</h3>
                <div class="sp-chart-legend">
                    <div class="sp-legend-item">
                        <span class="sp-legend-dot female"></span>
                        <span>Female</span>
                    </div>
                    <div class="sp-legend-item">
                        <span class="sp-legend-dot male"></span>
                        <span>Male</span>
                    </div>
                </div>
            </div>
            <div class="sp-chart-container">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards Row -->
<div class="row sp-stats-row g-4">
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="sp-stat-card">
            <p class="sp-stat-label">Total Users</p>
            <div class="sp-stat-content">
                <div class="sp-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M20 21C20 16.5817 16.4183 13 12 13C7.58172 13 4 16.5817 4 21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </div>
                <h3 class="sp-stat-value">4500</h3>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
        <div class="sp-stat-card">
            <p class="sp-stat-label">Female Users</p>
            <div class="sp-stat-content">
                <div class="sp-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M20 21C20 16.5817 16.4183 13 12 13C7.58172 13 4 16.5817 4 21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </div>
                <h3 class="sp-stat-value">2000</h3>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
        <div class="sp-stat-card">
            <p class="sp-stat-label">Male Users</p>
            <div class="sp-stat-content">
                <div class="sp-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M20 21C20 16.5817 16.4183 13 12 13C7.58172 13 4 16.5817 4 21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </div>
                <h3 class="sp-stat-value">2500</h3>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
        <div class="sp-stat-card">
            <p class="sp-stat-label">Avarage Time</p>
            <div class="sp-stat-content">
                <div class="sp-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M12 6V12L16 14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </div>
                <h3 class="sp-stat-value">154.25</h3>
            </div>
        </div>
    </div>
</div>

<!-- Large Chart -->
<div class="sp-large-chart-card">
    <div class="sp-large-chart-header">
        <h3 class="sp-chart-title">Average Users Sleep Time</h3>
        <div class="sp-chart-legend">
            <div class="sp-legend-item">
                <span class="sp-legend-dot female"></span>
                <span>Female</span>
            </div>
            <div class="sp-legend-item">
                <span class="sp-legend-dot male"></span>
                <span>Male</span>
            </div>
        </div>
    </div>
    <div class="sp-large-chart-container">
        <canvas id="sleepTimeChart"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Chart configuration
Chart.defaults.color = 'rgba(255, 255, 255, 0.5)';
Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.05)';
Chart.defaults.font.family = 'Poppins';
Chart.defaults.font.size = 10;

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: false
        }
    },
    scales: {
        y: {
            beginAtZero: true,
            max: 2500,
            ticks: {
                stepSize: 500,
                color: 'rgba(255, 255, 255, 0.4)',
                font: {
                    size: 9
                },
                callback: function(value) {
                    if (value === 0) return '0';
                    return value;
                }
            },
            grid: {
                color: 'rgba(255, 255, 255, 0.03)',
                drawBorder: false
            }
        },
        x: {
            ticks: {
                color: 'rgba(255, 255, 255, 0.5)',
                font: {
                    size: 9
                }
            },
            grid: {
                display: false,
                drawBorder: false
            }
        }
    }
};

// Daily Report Chart
const dailyCtx = document.getElementById('dailyChart').getContext('2d');
new Chart(dailyCtx, {
    type: 'bar',
    data: {
        labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
        datasets: [{
            label: 'Female',
            data: [2000, 1800, 2200, 1500, 1900, 800, 500],
            backgroundColor: '#E57373',
            borderRadius: 4,
            barThickness: 12,
            categoryPercentage: 0.8,
            barPercentage: 0.9
        }, {
            label: 'Male',
            data: [2100, 1700, 2300, 1600, 2000, 900, 600],
            backgroundColor: '#64B5F6',
            borderRadius: 4,
            barThickness: 12,
            categoryPercentage: 0.8,
            barPercentage: 0.9
        }]
    },
    options: chartOptions
});

// Weekly Report Chart
const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
new Chart(weeklyCtx, {
    type: 'bar',
    data: {
        labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
        datasets: [{
            label: 'Female',
            data: [2200, 1900, 1700, 2300],
            backgroundColor: '#E57373',
            borderRadius: 4,
            barThickness: 20,
            categoryPercentage: 0.7,
            barPercentage: 0.9
        }, {
            label: 'Male',
            data: [2300, 2000, 1800, 2400],
            backgroundColor: '#64B5F6',
            borderRadius: 4,
            barThickness: 20,
            categoryPercentage: 0.7,
            barPercentage: 0.9
        }]
    },
    options: chartOptions
});

// Monthly Report Chart
const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
new Chart(monthlyCtx, {
    type: 'bar',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt'],
        datasets: [{
            label: 'Female',
            data: [2100, 2200, 2300, 2000, 2100, 2400, 2200, 2300, 2100, 2000],
            backgroundColor: '#E57373',
            borderRadius: 3,
            barThickness: 8,
            categoryPercentage: 0.8,
            barPercentage: 0.9
        }, {
            label: 'Male',
            data: [2200, 2300, 2400, 2100, 2200, 2500, 2300, 2400, 2200, 2100],
            backgroundColor: '#64B5F6',
            borderRadius: 3,
            barThickness: 8,
            categoryPercentage: 0.8,
            barPercentage: 0.9
        }]
    },
    options: chartOptions
});

// Average Users Sleep Time Chart (Line Chart)
const sleepTimeCtx = document.getElementById('sleepTimeChart').getContext('2d');
new Chart(sleepTimeCtx, {
    type: 'line',
    data: {
        labels: ['Jan 01', 'Jan 02', 'Jan 03', 'Jan 04', 'Jan 05', 'Jan 06'],
        datasets: [{
            label: 'Female',
            data: [3, 4, 7, 5, 8, 6],
            borderColor: '#E57373',
            backgroundColor: 'transparent',
            tension: 0.4,
            pointRadius: 0,
            borderWidth: 2
        }, {
            label: 'Male',
            data: [2, 5, 4, 6, 5, 7],
            borderColor: '#64B5F6',
            backgroundColor: 'transparent',
            tension: 0.4,
            pointRadius: 0,
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 10,
                ticks: {
                    stepSize: 2,
                    callback: function(value) {
                        return value + 'j';
                    },
                    color: 'rgba(255, 255, 255, 0.4)',
                    font: {
                        size: 10
                    }
                },
                grid: {
                    color: 'rgba(255, 255, 255, 0.03)',
                    drawBorder: false
                },
                title: {
                    display: true,
                    text: 'Time (h)',
                    color: 'rgba(255, 255, 255, 0.5)',
                    font: {
                        size: 10
                    }
                }
            },
            x: {
                ticks: {
                    color: 'rgba(255, 255, 255, 0.5)',
                    font: {
                        size: 10
                    }
                },
                grid: {
                    color: 'rgba(255, 255, 255, 0.03)',
                    drawBorder: false
                }
            }
        }
    }
});
</script>
@endpush