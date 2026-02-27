<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="card p-5 shadow" style="width: 400px;">
        <h3 class="text-center mb-4">Select Login</h3>
        <div class="d-grid gap-3">
            <a href="{{ route('admin.login.form') }}" class="btn btn-primary btn-lg">Admin Login</a>
            <a href="{{ route('seller.login.form') }}" class="btn btn-success btn-lg">Seller Login</a>
        </div>
    </div>
</div>
</body>
</html>