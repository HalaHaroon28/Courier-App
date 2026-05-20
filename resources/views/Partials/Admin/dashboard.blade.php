<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Courier Management</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f4f6f9;
            padding-top: 80px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .main-content {
            flex: 1;
        }
        
        /* Stats Cards */
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            position: relative;
            overflow: hidden;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }
        .stat-value {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .stat-label {
            color: #6c757d;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* Chart Cards */
        .chart-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            height: 100%;
        }
        
        /* Welcome Banner */
        .welcome-banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }
        
        /* Activity List */
        .activity-item {
            padding: 15px;
            border-bottom: 1px solid #f1f1f1;
            transition: background 0.3s;
        }
        .activity-item:hover {
            background: #f8f9fa;
        }
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }
        
        /* Table Styles */
        .table-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .badge-pending { background: #ffc107; color: #000; }
        .badge-transit { background: #17a2b8; color: #fff; }
        .badge-delivered { background: #28a745; color: #fff; }
        .badge-cancelled { background: #dc3545; color: #fff; }
    </style>
</head>

<body>
    <!-- Include Navbar -->
    @include('partials.admin.navbar')

    <br> <br>
    <!-- Main Content -->
    <div class="container main-content">
        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2><i class="fas fa-crown me-2"></i> Welcome back, {{ Auth::user()->name ?? 'Admin' }}!</h2>
                    <p class="mb-0">Here's what's happening with your courier business today.</p>
                </div>
                <div class="col-md-4 text-end">
                    <span class="badge bg-light text-dark p-3">
                        <i class="fas fa-calendar me-2"></i> {{ date('l, F j, Y') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(40, 167, 69, 0.1); color: #28a745;">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div class="stat-value">1,245</div>
                    <div class="stat-label">Total Couriers</div>
                    <small class="text-success"><i class="fas fa-arrow-up"></i> +12% from last month</small>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(255, 193, 7, 0.1); color: #ffc107;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-value">342</div>
                    <div class="stat-label">Pending Couriers</div>
                    <small class="text-warning"><i class="fas fa-clock"></i> Need attention</small>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(23, 162, 184, 0.1); color: #17a2b8;">
                        <i class="fas fa-motorcycle"></i>
                    </div>
                    <div class="stat-value">25</div>
                    <div class="stat-label">Active Riders</div>
                    <small class="text-info"><i class="fas fa-circle"></i> 8 online now</small>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(111, 66, 193, 0.1); color: #6f42c1;">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-value">1,892</div>
                    <div class="stat-label">Total Users</div>
                    <small class="text-primary"><i class="fas fa-user-plus"></i> +23 new</small>
                </div>
            </div>
        </div>

        <!-- Recent Couriers Table -->
        <div class="row">
            <div class="col-12">
                <div class="table-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="mb-0"><i class="fas fa-truck me-2 text-primary"></i>Recent Couriers</h5>
                        <a href="" class="btn btn-sm btn-outline-primary">
                            View All <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Sender</th>
                                    <th>Receiver</th>
                                    <th>Rider</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#C001</td>
                                    <td>John Doe</td>
                                    <td>Jane Smith</td>
                                    <td>
                                        <span class="text-muted"><i class="fas fa-minus-circle me-1"></i>Not assigned</span>
                                    </td>
                                    <td><span class="badge badge-pending">Pending</span></td>
                                    <td>2024-01-15</td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" title="Assign Rider">
                                            <i class="fas fa-user-plus"></i>
                                        </button>
                                        <button class="btn btn-sm btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#C002</td>
                                    <td>Mike Johnson</td>
                                    <td>Sarah Wilson</td>
                                    <td>Rider 1</td>
                                    <td><span class="badge badge-transit">In Transit</span></td>
                                    <td>2024-01-14</td>
                                    <td>
                                        <button class="btn btn-sm btn-success" title="Track">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </button>
                                        <button class="btn btn-sm btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#C003</td>
                                    <td>Robert Brown</td>
                                    <td>Emily Davis</td>
                                    <td>Rider 2</td>
                                    <td><span class="badge badge-delivered">Delivered</span></td>
                                    <td>2024-01-13</td>
                                    <td>
                                        <button class="btn btn-sm btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Activities -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="table-card">
                    <h5 class="mb-4"><i class="fas fa-history me-2 text-info"></i>Recent Activities</h5>
                    
                    <div class="activity-list">
                        <div class="activity-item d-flex align-items-center">
                            <div class="activity-icon" style="background: rgba(40, 167, 69, 0.1); color: #28a745;">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="flex-grow-1">
                                <strong>Courier #C003</strong> was delivered successfully
                                <div class="text-muted small">5 minutes ago</div>
                            </div>
                        </div>
                        
                        <div class="activity-item d-flex align-items-center">
                            <div class="activity-icon" style="background: rgba(255, 193, 7, 0.1); color: #ffc107;">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div class="flex-grow-1">
                                <strong>New rider registered</strong> - Michael Chen
                                <div class="text-muted small">1 hour ago</div>
                            </div>
                        </div>
                        
                        <div class="activity-item d-flex align-items-center">
                            <div class="activity-icon" style="background: rgba(23, 162, 184, 0.1); color: #17a2b8;">
                                <i class="fas fa-truck"></i>
                            </div>
                            <div class="flex-grow-1">
                                <strong>New courier booked</strong> - #C004
                                <div class="text-muted small">3 hours ago</div>
                            </div>
                        </div>
                        
                        <div class="activity-item d-flex align-items-center">
                            <div class="activity-icon" style="background: rgba(108, 117, 125, 0.1); color: #6c757d;">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="flex-grow-1">
                                <strong>New user registered</strong> - Alice Cooper
                                <div class="text-muted small">5 hours ago</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Include Footer -->
    @include('partials.admin.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Chart Initialization -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Line Chart
            const ctx1 = document.getElementById('courierChart').getContext('2d');
            new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                        label: 'Couriers',
                        data: [65, 59, 80, 81, 56, 55, 40],
                        borderColor: 'rgb(75, 192, 192)',
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });

            // Pie Chart
            const ctx2 = document.getElementById('statusChart').getContext('2d');
            new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: ['Pending', 'In Transit', 'Delivered', 'Cancelled'],
                    datasets: [{
                        data: [342, 456, 389, 58],
                        backgroundColor: ['#ffc107', '#17a2b8', '#28a745', '#dc3545']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        });
    </script>
</body>
</html>