<?php
include_once('header.php');
?>

<div class="container py-5">
    <div class="d-flex flex-column flex-md-row align-items-start justify-content-between mb-4">
        <div>
            <h1 class="h2">Admin Dashboard</h1>
            <p class="text-muted">Welcome back, administrator. Here is a quick overview of your store performance.</p>
        </div>
        <div class="btn-toolbar gap-2">
            <button type="button" class="btn btn-outline-secondary">Export</button>
            <button type="button" class="btn btn-primary">Create report</button>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <h6 class="text-uppercase text-muted mb-1">Total Sales</h6>
                            <h3 class="mb-0">$42,750</h3>
                        </div>
                        <span class="badge bg-success">+8.2%</span>
                    </div>
                    <p class="text-muted mb-0">Since last week</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <h6 class="text-uppercase text-muted mb-1">New Orders</h6>
                            <h3 class="mb-0">184</h3>
                        </div>
                        <span class="badge bg-primary">+12%</span>
                    </div>
                    <p class="text-muted mb-0">Today</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <h6 class="text-uppercase text-muted mb-1">Customers</h6>
                            <h3 class="mb-0">1,256</h3>
                        </div>
                        <span class="badge bg-warning text-dark">+5.4%</span>
                    </div>
                    <p class="text-muted mb-0">Active this month</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <h6 class="text-uppercase text-muted mb-1">Pending Tickets</h6>
                            <h3 class="mb-0">24</h3>
                        </div>
                        <span class="badge bg-danger">-3.1%</span>
                    </div>
                    <p class="text-muted mb-0">Customer support</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row gy-4">
        <div class="col-xl-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0">Performance Overview</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Metric</th>
                                    <th scope="col">Today</th>
                                    <th scope="col">This Week</th>
                                    <th scope="col">Change</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Revenue</td>
                                    <td>$7,880</td>
                                    <td>$34,200</td>
                                    <td><span class="text-success">+6.5%</span></td>
                                </tr>
                                <tr>
                                    <td>Orders</td>
                                    <td>87</td>
                                    <td>431</td>
                                    <td><span class="text-success">+9.0%</span></td>
                                </tr>
                                <tr>
                                    <td>New Users</td>
                                    <td>52</td>
                                    <td>298</td>
                                    <td><span class="text-success">+4.0%</span></td>
                                </tr>
                                <tr>
                                    <td>Refunds</td>
                                    <td>3</td>
                                    <td>18</td>
                                    <td><span class="text-danger">-1.2%</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0">Activity Feed</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item px-0 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">New user signup</h6>
                                    <small class="text-muted">2 minutes ago</small>
                                </div>
                                <span class="badge bg-success">New</span>
                            </div>
                        </li>
                        <li class="list-group-item px-0 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Order #1092 shipped</h6>
                                    <small class="text-muted">24 minutes ago</small>
                                </div>
                                <span class="badge bg-primary">Order</span>
                            </div>
                        </li>
                        <li class="list-group-item px-0 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Inventory low for Product A</h6>
                                    <small class="text-muted">1 hour ago</small>
                                </div>
                                <span class="badge bg-warning text-dark">Alert</span>
                            </div>
                        </li>
                        <li class="list-group-item px-0 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Monthly report ready</h6>
                                    <small class="text-muted">Yesterday</small>
                                </div>
                                <span class="badge bg-secondary">Report</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

</body>

</html>