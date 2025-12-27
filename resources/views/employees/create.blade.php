@extends('layouts.app')

@section('content')
<div class="container">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm border-0 rounded-4">

                {{-- Header --}}
                <div class="card-header bg-success bg-opacity-10 border-0 rounded-top-4">
                    <h5 class="fw-semibold text-success mb-0">
                        Tambah Karyawan
                    </h5>
                </div>

                {{-- Body --}}
                <div class="card-body p-4">

                    <form action="{{ route('employees.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-medium">Nama</label>
                            <input type="text" name="name"
                                   class="form-control"
                                   placeholder="Masukkan nama"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium">Jabatan</label>
                            <input type="text" name="position"
                                   class="form-control"
                                   placeholder="Masukkan jabatan"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium">Email</label>
                            <input type="email" name="email"
                                   class="form-control"
                                   placeholder="contoh@email.com"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium">Telepon</label>
                            <input type="text" name="phone"
                                   class="form-control"
                                   placeholder="08xxxxxxxxxx"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium">Tanggal Masuk</label>
                            <input type="date" name="join_date"
                                   class="form-control"
                                   required>
                        </div>

                        {{-- Button --}}
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('employees.index') }}"
                               class="btn btn-outline-secondary px-4">
                                ← Kembali
                            </a>

                            <button type="submit"
                                    class="btn btn-success px-4">
                                Simpan
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection