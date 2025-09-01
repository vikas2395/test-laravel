<!DOCTYPE html>
<html>
<head>
    <title>Product Order App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand px-3" href="{{ route('home') }}">ProductApp</a>
    <div class="ms-auto px-3">
        <a href="{{ route('orders.create') }}" class="btn btn-primary">Order Products</a>
        <a href="{{ route('orders.index') }}" class="btn btn-warning">All Orders</a>
    </div>
</nav>
<div class="container mt-4">
    @yield('content')
</div>
</body>
</html>
