@extends('layouts.main')

@section('title', 'Daftar Sensor')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h2 class="h4 fw-bold mb-1">Daftar Sensor Pertanian</h2>
        <p class="text-body-secondary small mb-0">Data sensor terpasang di lahan pertanian Kabupaten Bandung.</p>
    </div>

    @if (auth()->user()->role === 'admin')
        <a href="{{ route('sensor.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i> Tambah Sensor
        </a>
    @endif
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form action="{{ route('sensor.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-8 col-lg-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Cari nama sensor, jenis sensor, atau lokasi lahan...">
                </div>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-success">Cari</button>
                @if ($search)
                    <a href="{{ route('sensor.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Sensor</th>
                        <th>Jenis Sensor</th>
                        <th>Lokasi Lahan</th>
                        <th>Ambang Batas</th>
                        <th>Deskripsi</th>
                        @if (auth()->user()->role === 'admin')
                            <th class="text-end">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sensors as $index => $sensor)
                        <tr>
                            <td>{{ $sensors->firstItem() + $index }}</td>
                            <td class="fw-semibold">{{ $sensor->nama_sensor }}</td>
                            <td><span class="badge text-bg-info">{{ $sensor->jenis_sensor }}</span></td>
                            <td>{{ $sensor->lokasi_lahan }}</td>
                            <td>{{ $sensor->ambang_batas ?? '-' }}</td>
                            <td class="small text-body-secondary">{{ $sensor->deskripsi ?: '-' }}</td>
                            @if (auth()->user()->role === 'admin')
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('sensor.edit', $sensor->id) }}" class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete-sensor"
                                            data-bs-toggle="modal" data-bs-target="#deleteSensorModal"
                                            data-action="{{ route('sensor.destroy', $sensor->id) }}"
                                            data-name="{{ $sensor->nama_sensor }}">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}" class="text-center py-4 text-body-secondary">
                                Data sensor tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($sensors->hasPages())
        <div class="card-footer bg-body">
            {{ $sensors->links() }}
        </div>
    @endif
</div>

@if (auth()->user()->role === 'admin')
    <!-- Modal Konfirmasi Hapus Sensor -->
    <div class="modal fade" id="deleteSensorModal" tabindex="-1" aria-labelledby="deleteSensorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="deleteSensorModalLabel">Konfirmasi Hapus Sensor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus sensor <strong id="deleteSensorName"></strong>?
                    Semua laporan terkait sensor ini juga akan ikut terhapus.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="deleteSensorForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
@if (auth()->user()->role === 'admin')
<script>
    $(function () {
        $('.btn-delete-sensor').on('click', function () {
            const action = $(this).data('action');
            const name = $(this).data('name');
            $('#deleteSensorForm').attr('action', action);
            $('#deleteSensorName').text(name);
        });
    });
</script>
@endif
@endpush
