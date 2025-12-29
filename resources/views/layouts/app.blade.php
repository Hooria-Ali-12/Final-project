<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lost & Found Portal</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card-shadow {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 12px;
        }
        .header-bar {
            background-color: #0d6efd;
            color: white;
            padding: 15px 30px;
        }
        .header-bar a {
            color: white;
            margin-right: 15px;
            text-decoration: none;
        }
        .header-bar a:hover {
            text-decoration: underline;
        }
        h2, h3 {
            margin-top: 20px;
        }
    </style>
</head>
<body>

<!-- Header / Navbar -->
<div class="header-bar d-flex justify-content-between align-items-center">
    <div><h3>Lost & Found Portal</h3></div>
    <div>
        <a href="/lost-items">Lost Items</a>
        <a href="/found-items">Found Items</a>
        <a href="/logout">Logout</a>
    </div>
</div>

<!-- Page Content -->
<div class="container mt-4">
    @yield('content')
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
