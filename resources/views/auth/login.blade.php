@extends('layouts.auth')


@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height:100vh">
        <div class="col-md-4">

            <div class="card shadow-sm">
                <div class="card-header bg-success text-white text-center">
                    <h5 class="mb-0 fw-bold">FLOO INTREGA DIGITAL</h5>
                    <small>Manajemen Karyawan</small>
                </div>

                <div class="card-body">
                    <h6 class="text-center mb-3">Login Admin</h6>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email"
                                   class="form-control" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password"
                                   class="form-control" required>
                        </div>

                        <button class="btn btn-success w-100">
                            Login
                        </button>
                    </form>
                </div>

                <div class="card-footer text-center small text-muted">
                    © {{ date('Y') }} FLOO INTREGA DIGITAL
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
