<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card">
        <div class="card-header bg-success text-white">
            Dashboard
        </div>
        <div class="card-body">
            <h4>Welcome, {{ session('user_email') }}</h4>
            <a href="{{ route('logout') }}" class="btn btn-danger mt-3">Logout</a>
        </div>
    </div>
</div>
</body>
</html>
