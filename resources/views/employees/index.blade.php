@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Karyawan</h4>
        <p class="text-muted mb-0">
            Daftar karyawan yang terdaftar di sistem.
        </p>
        <small class="text-muted">
            Total data: {{ $employees->count() }}
        </small>
    </div>

    <a href="{{ route('employees.create') }}" class="btn btn-success">
        + Tambah Karyawan
    </a>
</div>

<div class="mb-3">
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
        ← Kembali ke Dashboard
    </a>
</div>

<div class="card table-card">
    <div class="card-body p-0">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Email</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $e)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $e->name }}</td>
                        <td>{{ $e->position }}</td>
                        <td>{{ $e->email }}</td>
                        <td>
                            <a href="{{ route('employees.edit', $e->id) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('employees.destroy', $e->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Data karyawan belum tersedia
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
