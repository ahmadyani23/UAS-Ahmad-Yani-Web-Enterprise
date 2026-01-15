// Wait for DOM to be ready
document.addEventListener('DOMContentLoaded', function() {
    
    let chartInstance = null;
    
    // Chart Data for different filters
    const chartData = {
        daily: {
            labels: ['22:00', '23:00', '00:00', '01:00', '02:00', '03:00', '04:00'],
            data: [950, 50, 1000, 2300, 1950, 850, 150],
            title: 'Daily Sleep Pattern'
        },
        weekly: {
            labels: ['22:00', '23:00', '00:00', '01:00', '02:00', '03:00', '04:00'],
            data: [50, 30, 1000, 2100, 1900, 300, 200],
            title: 'Weekly Sleep Pattern'
        },
        monthly: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            data: [4200, 3800, 4500, 4100, 4300, 4600, 4000, 4200, 4400, 4300, 4500, 4400],
            title: 'Monthly Sleep Pattern'
        }
    };
    
    // Function to create chart
    function createChart(filter) {
        const ctx = document.getElementById('sleepChart');
        if (!ctx) return;
        
        const data = chartData[filter];
        
        // Destroy existing chart if it exists
        if (chartInstance) {
            chartInstance.destroy();
        }
        
        // Create new chart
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
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        borderColor: 'rgba(255, 255, 255, 0.1)',
                        borderWidth: 1,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return 'Users: ' + context.parsed.y.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#9ca3af',
                            font: {
                                size: 12
                            },
                            callback: function(value) {
                                if (value >= 1000) {
                                    return (value / 1000) + 'k';
                                }
                                return value;
                            }
                        },
                        border: {
                            display: false
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            color: '#9ca3af',
                            font: {
                                size: 12
                            }
                        },
                        border: {
                            display: false
                        }
                    }
                }
            }
        });
        
        // Update chart title
        const chartTitle = document.querySelector('.report-chart-title');
        if (chartTitle) {
            chartTitle.textContent = data.title;
        }
    }
    
    // Initialize chart with weekly data
    createChart('weekly');
    
    // Filter Dropdown Handler
    const filterDropdown = document.getElementById('chartFilter');
    if (filterDropdown) {
        filterDropdown.addEventListener('change', function() {
            createChart(this.value);
        });
    }
    
    // Add smooth scroll to alert list
    const alertList = document.querySelector('.report-alert-list');
    if (alertList) {
        alertList.style.scrollBehavior = 'smooth';
    }
});