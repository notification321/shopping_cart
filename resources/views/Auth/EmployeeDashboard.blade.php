<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            background:#f4f6f9;
            overflow-x:hidden;
        }

        .sidebar{
            width:250px;
            height:100vh;
            position:fixed;
            background:#1f2937;
        }

        .sidebar h3{
            color:white;
            text-align:center;
            padding:20px 0;
            border-bottom:1px solid rgba(255,255,255,.2);
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            padding:15px 20px;
            transition:.3s;
        }

        .sidebar a:hover{
            background:#0d6efd;
            padding-left:30px;
        }

        .sidebar i{
            margin-right:10px;
        }

        .main{
            margin-left:250px;
        }

        .topbar{
            background:white;
            padding:15px 25px;
            box-shadow:0 2px 8px rgba(0,0,0,.1);
        }

        .card{
            border:none;
            border-radius:12px;
            box-shadow:0 2px 10px rgba(0,0,0,.08);
        }

        .card i{
            font-size:35px;
        }

        .table{
            background:white;
        }

    </style>

</head>
<body>

<!-- Sidebar -->

<div class="sidebar">

    <h3>Employee</h3>

    <a href="#">
        <i class="fas fa-home"></i> Dashboard
    </a>

    <a href="#">
        <i class="fas fa-shopping-cart"></i> Orders
    </a>

    <a href="#">
        <i class="fas fa-truck"></i> Delivery
    </a>

    <a href="#">
        <i class="fas fa-chart-bar"></i> Reports
    </a>

    <a href="#">
        <i class="fas fa-key"></i> Change Password
    </a>

    <a href="emp/logout">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>

</div>

<!-- Main -->

<div class="main">

    <!-- Navbar -->

    <div class="topbar d-flex justify-content-between align-items-center">

        <h4>Employee Dashboard</h4>

        <div>
            <i class="fas fa-bell me-4"></i>

            <strong>Employee Name</strong>
        </div>

    </div>


    <div class="container-fluid mt-4">

        <!-- Cards -->

        <div class="row g-4">

            <div class="col-md-3">

                <div class="card p-4">

                    <div class="d-flex justify-content-between">

                        <div>

                            <h6>Total Orders</h6>

                            <h2>320</h2>

                        </div>

                        <i class="fas fa-shopping-cart text-primary"></i>

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card p-4">

                    <div class="d-flex justify-content-between">

                        <div>

                            <h6>Pending</h6>

                            <h2>45</h2>

                        </div>

                        <i class="fas fa-clock text-warning"></i>

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card p-4">

                    <div class="d-flex justify-content-between">

                        <div>

                            <h6>Delivered</h6>

                            <h2>250</h2>

                        </div>

                        <i class="fas fa-check-circle text-success"></i>

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card p-4">

                    <div class="d-flex justify-content-between">

                        <div>

                            <h6>Today's Delivery</h6>

                            <h2>25</h2>

                        </div>

                        <i class="fas fa-truck text-danger"></i>

                    </div>

                </div>

            </div>

        </div>

        <!-- Orders Table -->

        <div class="card mt-5">

            <div class="card-header bg-primary text-white">

                <h5 class="mb-0">Recent Orders</h5>

            </div>

            <div class="card-body">

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">

                    <tr>

                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Action</th>

                    </tr>

                    </thead>

                    <tbody>

                    <tr>

                        <td>#1001</td>
                        <td>Ali</td>
                        <td>Rs.2500</td>

                        <td>
                            <span class="badge bg-warning">Pending</span>
                        </td>

                        <td>

                            <button class="btn btn-primary btn-sm">
                                View
                            </button>

                        </td>

                    </tr>

                    <tr>

                        <td>#1002</td>
                        <td>Ahmed</td>
                        <td>Rs.4300</td>

                        <td>
                            <span class="badge bg-success">Delivered</span>
                        </td>

                        <td>

                            <button class="btn btn-primary btn-sm">
                                View
                            </button>

                        </td>

                    </tr>

                    <tr>

                        <td>#1003</td>
                        <td>Sara</td>
                        <td>Rs.1800</td>

                        <td>
                            <span class="badge bg-info">
                                Shipped
                            </span>
                        </td>

                        <td>

                            <button class="btn btn-primary btn-sm">
                                View
                            </button>

                        </td>

                    </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
