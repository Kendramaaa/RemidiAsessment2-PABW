<?php

namespace Modules\Laporan\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Laporan\Http\Requests\StoreLaporanRequest;
use Modules\Laporan\Http\Requests\UpdateLaporanRequest;
use Modules\Laporan\Models\Laporan;
use Modules\Sensor\Models\Sensor;

class LaporanController extends Controller
{
    public function index()
    {
        $sensors = Sensor::orderBy('nama_sensor')->get();
        return view('laporan::index', compact('sensors'));
    }

    public function data()
    {
        $user = Auth::user();

        $query = Laporan::with(['user:id,name', 'sensor:id,nama_sensor,jenis_sensor,lokasi_lahan'])->latest();

        if ($user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        $laporans = $query->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'user_id' => $item->user_id,
                'user_name' => $item->user->name ?? '-',
                'sensor_id' => $item->sensor_id,
                'nama_sensor' => $item->sensor->nama_sensor ?? '-',
                'lokasi_lahan' => $item->sensor->lokasi_lahan ?? '-',
                'deskripsi_laporan' => $item->deskripsi_laporan,
                'file_bukti' => $item->file_bukti,
                'nama_file' => $item->nama_file,
                'file_url' => $item->file_bukti ? asset('storage/' . $item->file_bukti) : null,
                'created_at' => $item->created_at->format('d M Y H:i'),
            ];
        });

        return response()->json([
            'status' => true,
            'data' => $laporans,
        ]);
    }

    public function store(StoreLaporanRequest $request)
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return response()->json([
                'status' => false,
                'message' => 'Admin hanya dapat melihat dan menghapus laporan.',
            ], 403);
        }

        $data = [
            'user_id' => $user->id,
            'sensor_id' => $request->sensor_id,
            'deskripsi_laporan' => $request->deskripsi_laporan,
        ];

        if ($request->hasFile('file_bukti')) {
            $file = $request->file('file_bukti');
            $data['file_bukti'] = $file->store('bukti-laporan', 'public');
            $data['nama_file'] = $file->getClientOriginalName();
        }

        $laporan = Laporan::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Laporan kondisi sensor berhasil dikirim.',
            'data' => $laporan,
        ], 201);
    }

    public function show(Laporan $laporan)
    {
        $user = Auth::user();

        if ($user->role !== 'admin' && $laporan->user_id !== $user->id) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        return response()->json([
            'status' => true,
            'data' => $laporan,
        ]);
    }

    public function update(UpdateLaporanRequest $request, Laporan $laporan)
    {
        $user = Auth::user();

        if ($user->role === 'admin' || $laporan->user_id !== $user->id) {
            return response()->json([
                'status' => false,
                'message' => 'Anda tidak memiliki hak untuk mengubah laporan ini.',
            ], 403);
        }

        $laporan->sensor_id = $request->sensor_id;
        $laporan->deskripsi_laporan = $request->deskripsi_laporan;

        if ($request->hasFile('file_bukti')) {
            if ($laporan->file_bukti && Storage::disk('public')->exists($laporan->file_bukti)) {
                Storage::disk('public')->delete($laporan->file_bukti);
            }
            $file = $request->file('file_bukti');
            $laporan->file_bukti = $file->store('bukti-laporan', 'public');
            $laporan->nama_file = $file->getClientOriginalName();
        }

        $laporan->save();

        return response()->json([
            'status' => true,
            'message' => 'Laporan kondisi sensor berhasil diperbarui.',
            'data' => $laporan,
        ]);
    }

    public function destroy(Laporan $laporan)
    {
        $user = Auth::user();

        if ($user->role !== 'admin' && $laporan->user_id !== $user->id) {
            return response()->json([
                'status' => false,
                'message' => 'Anda tidak memiliki hak untuk menghapus laporan ini.',
            ], 403);
        }

        if ($laporan->file_bukti && Storage::disk('public')->exists($laporan->file_bukti)) {
            Storage::disk('public')->delete($laporan->file_bukti);
        }

        $laporan->delete();

        return response()->json([
            'status' => true,
            'message' => 'Laporan berhasil dihapus.',
        ]);
    }
}
