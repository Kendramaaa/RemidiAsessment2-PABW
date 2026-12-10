@extends('layouts.main')

@section('title', '403 - Akses Ditolak')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-7 col-lg-5 text-center">
        <div class="card border-0 shadow-sm p-4">
            <div class="card-body">
                <div class="text-danger mb-3">
                    <i class="bi bi-shield-exclamation" style="font-size: 4rem;"></i>
                </div>
                <h2 class="display-5 fw-bold text-danger mb-2">403</h2>
                <h3 class="h5 fw-bold mb-2">Akses Ditolak (Forbidden)</h3>
                <p class="text-body-secondary mb-4">
                    {{ $exception->getMessage() ?: 'Maaf, Anda tidak memiliki hak akses untuk membuka halaman khusus Admin ini.' }}
                </p>
                <a href="{{ route('dashboard') }}" class="btn btn-success">
                    <i class="bi bi-house-door me-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
