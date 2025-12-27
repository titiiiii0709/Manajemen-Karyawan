@extends('layouts.app')

@section('content')
<div class="container">

    <!-- TOMBOL KEMBALI (ATAS) -->
    <div class="mb-4">
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">
            ← Kembali
        </a>
    </div>

    <!-- CARD EDIT -->
    <div class="card shadow-sm border-0 mx-auto" style="max-width: 700px;">
        
        <!-- HEADER -->
        <div class="card-header text-white fw-semibold"
             style="
                background: linear-gradient(135deg, #2ecc71, #27ae60);
                border-radius: 14px 14px 0 0;
                padding: 14px 20px;
             ">
            Edit Karyawan
        </div>

        <!-- BODY -->
        <div class="card-body p-4">
            <form action="{{ route('employees.update', $employee->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- NAMA -->
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ $employee->name }}"
                           required>
                </div>

                <!-- JABATAN -->
                <div class="mb-3">
                    <label class="form-label">Jabatan</label>
                    <input type="text"
                           name="position"
                           class="form-control"
                           value="{{ $employee->position }}"
                           required>
                </div>

                <!-- EMAIL -->
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ $employee->email }}"
                           required>
                </div>

                <!-- TELEPON -->
                <div class="mb-3">
                    <label class="form-label">Telepon</label>
                    <input type="text"
                           name="phone"
                           class="form-control"
                           value="{{ $employee->phone }}"
                           required>
                </div>

                <!-- TANGGAL MASUK -->
                <div class="mb-4">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="date"
                           name="joined_date"
                           class="form-control"
                           value="{{ $employee->joined_date }}"
                           required>
                </div>

                <!-- TOMBOL BAWAH -->
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                        ← Kembali
                    </a>

                    <button type="submit" class="btn btn-success">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection