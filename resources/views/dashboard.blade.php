@extends('layouts.app')

@section('content')
<div class="container">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Dashboard</h3>
        <p class="text-muted mb-0">
            Ringkasan data dan navigasi utama aplikasi.
        </p>
    </div>

    <!-- MAIN CARD -->
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <!-- SUMMARY -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <small class="text-muted">Total Employees</small>
                            <h1 class="fw-bold mb-0">{{ $total }}</h1>
                        </div>
                    </div>
                </div>
            </div>

            <!-- WELCOME -->
            <p class="text-muted mb-3">
                Welcome back, <strong>Admin</strong> 👋  
                Silakan pilih menu untuk melanjutkan.
            </p>

            <!-- ACTION -->
            <div class="d-flex gap-2">
                <a href="{{ route('employees.index') }}" class="btn btn-success">
                    Kelola Data Karyawan
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                </form>
            </div>

        </div>
    </div>

</div>
@endsection
