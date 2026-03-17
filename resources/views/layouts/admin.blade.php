<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="bg-dark text-white p-3" style="width: 200px; height: 100vh;">
            <h4>ADMIN</h4>
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link text-white" href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="{{ url('/products') }}">Products</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="{{ url('/customers') }}">Customers</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="{{ url('/orders') }}">Orders</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
            </ul>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        </div>

        <!-- Main Content -->
        <div class="p-4" style="flex: 1;">
            @yield('content')
        </div>
    </div>
</body>
</html>