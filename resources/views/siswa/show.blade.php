@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-user"></i> Detail Data Siswa</h4>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td width="30%" class="fw-bold">ID</td>
                        <td>: {{ $siswa->id }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Nama Lengkap</td>
                        <td>: {{ $siswa->nama }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Kelas</td>
                        <td>: <span class="badge bg-info">{{ $siswa->kelas }}</span></td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Jurusan</td>
                        <td>: {{ $siswa->jurusan }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Dibuat</td>
                        <td>: {{ $siswa->created_at->format('d M Y, H:i') }} WIB</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Diupdate</td>
                        <td>: {{ $siswa->updated_at->format('d M Y, H:i') }} WIB</td>
                    </tr>
                </table>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection