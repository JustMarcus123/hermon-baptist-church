<?php
include '../common/pages/sidebar.php';
include '../common/pages/topbar.php';
include '../common/pages/head.php'
?>




<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Church Dashboard</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --brand-primary: #1a1a2e;
            --brand-secondary: #16213e;
            --brand-accent: #0f3460;
            --brand-text: #e5e7eb;
            --brand-subtext: #9ca3af;
            --yellow: #fbbf24;
        }

        body {
            background-color: #0d0d1b;
            color: var(--brand-text);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .card-custom {
            background: var(--brand-secondary);
            border: none;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }

        .stat-card {
            background: var(--brand-secondary);
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .icon-circle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--brand-accent);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .chart-container {
            background: var(--brand-secondary);
            padding: 1.5rem;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }

        .event-date {
            background: var(--brand-accent);
            color: white;
            border-radius: 0.75rem;
            width: 70px;
            height: 70px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .donation-badge {
            background: #451952;
            color: #fcd34d;
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.8rem;
        }

        .text-yellow {
            color: var(--yellow);
        }

        .bg-yellow {
            background-color: var(--yellow);
        }

        .border-gray-700 {
            border-color: #374151 !important;
        }
    </style>
</head>

<body class="p-4 p-md-5">

    <div class="container-fluid">
        <!-- Stats Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="stat-card d-flex align-items-center">
                    <div class="icon-circle me-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-8 h-8 text-yellow-400">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H9v-1c0-2.21 1.79-4 4-4h2c2.21 0 4 1.79 4 4v1z" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </div>
                    <div>
                        <h5 class="mb-1 text-brand-subtext">Total Members</h5>
                        <h3 class="mb-0">624</h3>
                        <small class="text-success">+12 this month</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card d-flex align-items-center">
                    <div class="icon-circle me-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-8 h-8 text-yellow-400">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                        </svg>
                    </div>
                    <div>
                        <h5 class="mb-1 text-brand-subtext">June Donations</h5>
                        <h3 class="mb-0">$18,000</h3>
                        <small class="text-success">+9.8%</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card d-flex align-items-center">
                    <div class="icon-circle me-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-8 h-8 text-yellow-400">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h5 class="mb-1 text-brand-subtext">Upcoming Events</h5>
                        <h3 class="mb-0">3</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row g-5 mb-5">
            <div class="col-lg-6">
                <div class="chart-container">
                    <h4 class="mb-4">Attendance Overview</h4>
                    <canvas id="attendanceChart"></canvas>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="chart-container">
                    <h4 class="mb-4">Donation Trends</h4>
                    <canvas id="donationChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Events & Donations -->
        <div class="row g-5">
            <div class="col-lg-6">
                <div class="chart-container">
                    <h4 class="mb-4">Upcoming Events</h4>
                    <div class="list-group list-group-flush">
                        <div class="d-flex mb-4 align-items-center p-3 bg-dark rounded">
                            <div class="event-date me-4">
                                <div class="fs-4">16</div>
                                <div class="small">AUG</div>
                            </div>
                            <div>
                                <h6 class="mb-1">Youth Summer Camp</h6>
                                <p class="mb-0 text-brand-subtext small">9:00 AM @ Church Grounds</p>
                            </div>
                        </div>

                        <div class="d-flex mb-4 align-items-center p-3 bg-dark rounded">
                            <div class="event-date me-4">
                                <div class="fs-4">21</div>
                                <div class="small">AUG</div>
                            </div>
                            <div>
                                <h6 class="mb-1">Community Outreach</h6>
                                <p class="mb-0 text-brand-subtext small">1:00 PM @ Downtown Park</p>
                            </div>
                        </div>

                        <div class="d-flex mb-4 align-items-center p-3 bg-dark rounded">
                            <div class="event-date me-4">
                                <div class="fs-4">26</div>
                                <div class="small">AUG</div>
                            </div>
                            <div>
                                <h6 class="mb-1">Worship Night</h6>
                                <p class="mb-0 text-brand-subtext small">7:00 PM @ Main Sanctuary</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="chart-container">
                    <h4 class="mb-4">Recent Donations</h4>
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle">
                            <thead>
                                <tr class="text-brand-subtext small">
                                    <th>Name</th>
                                    <th>Amount</th>
                                    <th>Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>John Doe</td>
                                    <td>$200.00</td>
                                    <td><span class="donation-badge">Tithe</span></td>
                                </tr>
                                <tr>
                                    <td>Jane Smith</td>
                                    <td>$150.00</td>
                                    <td><span class="donation-badge">Tithe</span></td>
                                </tr>
                                <tr>
                                    <td>Peter Jones</td>
                                    <td>$50.00</td>
                                    <td><span class="donation-badge">Offering</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js Scripts -->
    <script>
        // Attendance Bar Chart
        new Chart(document.getElementById('attendanceChart'), {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Avg. Attendance',
                    data: [450, 480, 520, 500, 550, 580],
                    backgroundColor: '#FBBF24',
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: '#4A5568'
                        },
                        ticks: {
                            color: '#A0AEC0'
                        }
                    },
                    y: {
                        grid: {
                            color: '#4A5568'
                        },
                        ticks: {
                            color: '#A0AEC0'
                        }
                    }
                }
            }
        });

        // Donation Line Chart
        new Chart(document.getElementById('donationChart'), {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Total Donations ($)',
                    data: [12000, 13500, 15000, 14000, 16500, 18000],
                    borderColor: '#FBBF24',
                    backgroundColor: 'rgba(251, 191, 36, 0.1)',
                    tension: 0.4,
                    pointBackgroundColor: '#FBBF24',
                    pointRadius: 5,
                    fill: true,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: '#4A5568'
                        },
                        ticks: {
                            color: '#A0AEC0'
                        }
                    },
                    y: {
                        grid: {
                            color: '#4A5568'
                        },
                        ticks: {
                            color: '#A0AEC0',
                            callback: value => '$' + (value / 1000) + 'k'
                        }
                    }
                }
            }
        });
    </script>

    <!-- Bootstrap JS (Optional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>