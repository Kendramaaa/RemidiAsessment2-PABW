@extends('layouts.main')

@section('title', 'Edit Sensor')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-body d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><i class="bi bi-pencil-square me-1 text-warning"></i> Edit Data Sensor</span>
                <a href="{{ route('sensor.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('sensor.update', $sensor->id) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="nama_sensor" class="form-label fw-semibold">Nama Sensor <span class="text-danger">*</span></label>
                        <input type="text" id="nama_sensor" name="nama_sensor" value="{{ old('nama_sensor', $sensor->nama_sensor) }}"
                               class="form-control @error('nama_sensor') is-invalid @enderror" required>
                        @error('nama_sensor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="jenis_sensor" class="form-label fw-semibold">Jenis Sensor <span class="text-danger">*</span></label>
                        <select id="jenis_sensor" name="jenis_sensor" class="form-select @error('jenis_sensor') is-invalid @enderror" required>
                            <option value="">-- Pilih Jenis Sensor --</option>
                            @foreach (['Kelembapan Tanah', 'Suhu', 'pH', 'Curah Hujan'] as $jenis)
                                <option value="{{ $jenis }}" {{ old('jenis_sensor', $sensor->jenis_sensor) === $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                            @endforeach
                        </select>
                        @error('jenis_sensor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="lokasi_lahan" class="form-label fw-semibold">Lokasi Lahan <span class="text-danger">*</span></label>
                        <input type="text" id="lokasi_lahan" name="lokasi_lahan" value="{{ old('lokasi_lahan', $sensor->lokasi_lahan) }}"
                               class="form-control @error('lokasi_lahan') is-invalid @enderror" required>
                        @error('lokasi_lahan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="ambang_batas" class="form-label fw-semibold">Ambang Batas Pembacaan</label>
                        <input type="number" id="ambang_batas" name="ambang_batas" value="{{ old('ambang_batas', $sensor->ambang_batas) }}"
                               class="form-control @error('ambang_batas') is-invalid @enderror">
                        @error('ambang_batas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3"
                                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $sensor->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-warning fw-semibold">
                        <i class="bi bi-save me-1"></i> Perbarui Sensor
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
