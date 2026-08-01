<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#f4f6f9;
    font-family:Arial, Helvetica, sans-serif;
}

/* Sidebar */

.sidebar{
    position:fixed;
    width:250px;
    height:100vh;
    background:#1E293B;
    color:#fff;
}

.sidebar h3{
    padding:20px;
    text-align:center;
    border-bottom:1px solid rgba(255,255,255,.2);
}

.sidebar ul{
    list-style:none;
    padding:0;
}

.sidebar ul li{
    margin:5px 0;
}

.sidebar ul li a{
    display:block;
    color:#fff;
    text-decoration:none;
    padding:14px 20px;
    transition:.3s;
}

.sidebar ul li a:hover{
    background:#0d6efd;
    padding-left:30px;
}

/* Main */

.main{
    margin-left:250px;
}

/* Navbar */

.topbar{
    background:#fff;
    height:70px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 30px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
}

/* Cards */

.card-box{
    border:none;
    border-radius:15px;
    color:#fff;
    transition:.3s;
}

.card-box:hover{
    transform:translateY(-5px);
}

.icon{
    font-size:40px;
    opacity:.3;
}

.table{
    background:#fff;
}

</style>

</head>
<body>

<!-- Sidebar -->

<div class="sidebar">

<h3>Admin Panel</h3>

<ul>

<li>
<a href="#">
<i class="bi bi-speedometer2"></i>
Dashboard
</a>
</li>

<li>
<a href="#">
<i class="bi bi-box-seam"></i>
Products
</a>
</li>

<li>
<a href="#">
<i class="bi bi-people-fill"></i>
Employees
</a>
</li>

<li>
<a href="#">
<i class="bi bi-cart-check"></i>
Orders
</a>
</li>

<li>
<a href="#">
<i class="bi bi-tags"></i>
Categories
</a>
</li>

<li>
<a href="#">
<i class="bi bi-chat-left-text"></i>
Feedback
</a>
</li>

<li>
<a href="#">
<i class="bi bi-person-circle"></i>
Customers
</a>
</li>

<li>
<a href="admin/logout">
<i class="bi bi-box-arrow-right"></i>
Logout
</a>
</li>

</ul>

</div>

<!-- Main -->

<div class="main">

<!-- Navbar -->

<div class="topbar">

<h4>Dashboard</h4>

<div>

<i class="bi bi-person-circle fs-4"></i>

<strong class="ms-2">
Admin
</strong>

</div>

</div>

<!-- Content -->

<div class="container-fluid p-4">

<div class="row g-4">

<div class="col-md-4 col-lg-4">
<div class="card card-box bg-primary p-4">
<div class="d-flex justify-content-between">
<div>
<h5>Total Products</h5>
<h2>120</h2>
</div>
<i class="bi bi-box-seam icon"></i>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card card-box bg-success p-4">
<div class="d-flex justify-content-between">
<div>
<h5>Total Employees</h5>
<h2>12</h2>
</div>
<i class="bi bi-people icon"></i>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card card-box bg-warning p-4">
<div class="d-flex justify-content-between">
<div>
<h5>Total Orders</h5>
<h2>89</h2>
</div>
<i class="bi bi-cart-check icon"></i>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card card-box bg-danger p-4">
<div class="d-flex justify-content-between">
<div>
<h5>Total Categories</h5>
<h2>15</h2>
</div>
<i class="bi bi-tags icon"></i>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card card-box bg-info p-4">
<div class="d-flex justify-content-between">
<div>
<h5>Total Customers</h5>
<h2>250</h2>
</div>
<i class="bi bi-person-circle icon"></i>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card card-box bg-secondary p-4">
<div class="d-flex justify-content-between">
<div>
<h5>Total Feedback</h5>
<h2>18</h2>
</div>
<i class="bi bi-chat-left-text icon"></i>
</div>
</div>
</div>

</div>

<!-- Orders Table -->

<div class="card mt-5">

<div class="card-header bg-dark text-white">

<h5 class="mb-0">
Recent Orders
</h5>

</div>

<div class="card-body">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>Order ID</th>

<th>Customer</th>

<th>Total</th>

<th>Status</th>

<th>Date</th>

</tr>

</thead>

<tbody>

<tr>

<td>#1001</td>

<td>Ali</td>

<td>$250</td>

<td><span class="badge bg-success">Completed</span></td>

<td>01-Aug-2026</td>

</tr>

<tr>

<td>#1002</td>

<td>Ahmed</td>

<td>$120</td>

<td><span class="badge bg-warning">Pending</span></td>

<td>01-Aug-2026</td>

</tr>

<tr>

<td>#1003</td>

<td>Sara</td>

<td>$350</td>

<td><span class="badge bg-danger">Cancelled</span></td>

<td>01-Aug-2026</td>

</tr>

</tbody>

</table>

</div>

</div>

</div>

</div>

</body>
</html>