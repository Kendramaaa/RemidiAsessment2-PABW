<?php

namespace Modules\Sensor\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Sensor\Http\Requests\StoreSensorRequest;
use Modules\Sensor\Http\Requests\UpdateSensorRequest;
use Modules\Sensor\Models\Sensor;

class SensorController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $sensors = Sensor::query()
            ->when($search, function ($query, $search) {
                $query->where('nama_sensor', 'like', "%{$search}%")
                    ->orWhere('jenis_sensor', 'like', "%{$search}%")
                    ->orWhere('lokasi_lahan', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('sensor::index', compact('sensors', 'search'));
    }

    public function create()
    {
        return view('sensor::create');
    }

    public function store(StoreSensorRequest $request)
    {
        Sensor::create($request->validated());

        return redirect()->route('sensor.index')
            ->with('success', 'Data sensor berhasil ditambahkan.');
    }

    public function edit(Sensor $sensor)
    {
        return view('sensor::edit', compact('sensor'));
    }

    public function update(UpdateSensorRequest $request, Sensor $sensor)
    {
        $sensor->update($request->validated());

        return redirect()->route('sensor.index')
            ->with('success', 'Data sensor berhasil diperbarui.');
    }

    public function destroy(Sensor $sensor)
    {
        $sensor->delete();

        return redirect()->route('sensor.index')
            ->with('success', 'Data sensor berhasil dihapus.');
    }
}
