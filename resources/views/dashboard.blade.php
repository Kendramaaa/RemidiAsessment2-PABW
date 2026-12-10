@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="h4 fw-bold mb-1">Dashboard {{ auth()->user()->role === 'admin' ? 'Admin' : 'Petani' }}</h2>
        <p class="text-body-secondary small mb-0">
            Selamat datang, <strong>{{ auth()->user()->name }}</strong>.
        </p>
    </div>
    <div>
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('sensor.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Sensor
            </a>
        @else
            <a href="{{ route('laporan.index') }}" class="btn btn-success btn-sm">
                <i class="bi bi-send me-1"></i> Kirim Laporan Baru
            </a>
        @endif
    </div>
</div>

@if (auth()->user()->role === 'admin')
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-body-secondary small fw-semibold text-uppercase">Total Sensor Terdaftar</div>
                        <div class="display-6 fw-bold text-success mt-1">{{ $totalSensor }}</div>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                        <i class="bi bi-cpu fs-2"></i>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-top-0 pt-0">
                    <a href="{{ route('sensor.index') }}" class="small text-success text-decoration-none fw-semibold">
                        Kelola Data Sensor <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-body-secondary small fw-semibold text-uppercase">Total Laporan Masuk</div>
                        <div class="display-6 fw-bold text-primary mt-1">{{ $totalLaporan }}</div>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                        <i class="bi bi-clipboard2-data fs-2"></i>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-top-0 pt-0">
                    <a href="{{ route('laporan.index') }}" class="small text-primary text-decoration-none fw-semibold">
                        Lihat Semua Laporan <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-body fw-semibold">
            <i class="bi bi-clock-history me-1 text-success"></i> 5 Laporan Kondisi Sensor Terbaru
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Petani</th>
                            <th>Sensor</th>
                            <th>Deskripsi Kondisi</th>
                            <th>Bukti</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($laporanTerbaru as $laporan)
                            <tr>
                                <td class="fw-semibold">{{ $laporan->user->name ?? '-' }}</td>
                                <td>{{ $laporan->sensor->nama_sensor ?? '-' }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($laporan->deskripsi_laporan, 70) }}</td>
                                <td>
                                    @if ($laporan->file_bukti)
                                        <a href="{{ asset('storage/' . $laporan->file_bukti) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                            Lihat Bukti
                                        </a>
                                    @else
                                        <span class="text-body-secondary small">Tidak ada</span>
                                    @endif
                                </td>
                                <td class="small text-body-secondary">{{ $laporan->created_at->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-body-secondary">Belum ada laporan masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@else
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-body d-flex justify-content-between align-items-center">
            <span class="fw-semibold"><i class="bi bi-journal-text me-1 text-success"></i> Daftar Laporan Saya</span>
            <span class="badge text-bg-secondary">{{ $laporanSaya->count() }} Laporan</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Sensor</th>
                            <th>Lokasi Lahan</th>
                            <th>Deskripsi Kondisi</th>
                            <th>File Bukti</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($laporanSaya as $index => $laporan)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $laporan->sensor->nama_sensor ?? '-' }}</td>
                                <td>{{ $laporan->sensor->lokasi_lahan ?? '-' }}</td>
                                <td>{{ $laporan->deskripsi_laporan }}</td>
                                <td>
                                    @if ($laporan->file_bukti)
                                        <a href="{{ asset('storage/' . $laporan->file_bukti) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-paperclip me-1"></i> Lihat Bukti
                                        </a>
                                    @else
                                        <span class="text-body-secondary small">Tidak ada</span>
                                    @endif
                                </td>
                                <td class="small text-body-secondary">{{ $laporan->created_at->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-body-secondary">
                                    Anda belum memiliki laporan kondisi sensor.
                                    <a href="{{ route('laporan.index') }}" class="text-success fw-semibold">Buat laporan sekarang</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection
