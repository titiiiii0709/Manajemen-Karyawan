<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Manajemen Karyawan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4fdf7;
        }
        .navbar {
            background-color: #2ecc71;
        }
        .navbar-brand {
            font-weight: 600;
        }
        .btn-primary {
            background-color: #2ecc71;
            border-color: #2ecc71;
        }
        .btn-primary:hover {
            background-color: #27ae60;
        }
        .card {
            border-radius: 10px;
        }
        .navbar .nav-link {
          color: #f8f9fa !important;
        }

        .navbar .nav-link.active {
        text-decoration: underline;
        }

     </style>
    </head>
    <body>



  <nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color:#2ecc71;">
    <div class="container">

        <!-- Brand -->
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            FLOO INTREGA DIGITAL
        </a>

        <!-- Toggle (mobile) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item ms-3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-outline-light btn-sm">
                            Logout
                        </button>
                    </form>
                </li>

            </ul>
        </div>

    </div>
</nav>


<main class="py-4">
    @yield('content')
</main>

</body>
</html>
