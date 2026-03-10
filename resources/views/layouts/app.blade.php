<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Multi Vendor Ecommerce System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">


    <style>

        body{
            background:#f5f6fa;
        }

        /* Navbar */
        .navbar-custom{
            background:linear-gradient(90deg,#1e3c72,#2a5298);
        }

        /* Sidebar */
        .sidebar{
            height:100vh;
            background:#1f2937;
            color:white;
        }

        .sidebar a{
            color:white;
            text-decoration:none;
            padding:12px 20px;
            display:block;
            border-radius:6px;
        }

        .sidebar a:hover{
            background:#374151;
        }

        /* Content */
        .content{
            padding:25px;
        }

        /* Footer */
        .footer{
            background:#111827;
            color:white;
            text-align:center;
            padding:10px;
        }

    </style>
</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav class="navbar navbar-dark navbar-custom shadow-sm">

    <div class="container-fluid">

        <span class="navbar-brand fw-bold">

            🛒 Multi-Vendor-Ecommerce-System

        </span>

    </div>

</nav>

<!-- ================= MAIN SECTION ================= -->

<div class="container-fluid">

    <div class="row">

        <!-- SIDEBAR -->

        <div class="col-md-2 sidebar p-3">

            <h5 class="mb-4">Dashboard</h5>

            <ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link" href="{{ route('vendors.index') }}">
            <i class="bi bi-shop"></i> Vendors
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('products.index') }}">
            <i class="bi bi-box-seam"></i> Products
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('cart.index') }}">
            <i class="bi bi-cart"></i> Cart
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('orders.index') }}">
            <i class="bi bi-receipt"></i> Orders
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('payments.index') }}">
            <i class="bi bi-cash"></i> Payments
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('reviews.index') }}">
            <i class="bi bi-star"></i> Reviews
        </a>
    </li>
</ul>



        </div>

        <!-- CONTENT AREA -->

        <div class="col-md-10 content">

            @yield('content')

        </div>

    </div>

</div>

<!-- ================= FOOTER ================= -->

<div class="footer">

    © 2026 Multi Vendor Ecommerce System | All Rights Reserved

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
