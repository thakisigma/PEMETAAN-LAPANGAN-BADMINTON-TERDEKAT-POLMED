<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MapController extends Controller
{
    public function index()
    {
        return view('map.index');
    }

    public function getVenues(Request $request): JsonResponse
    {
        $query = Venue::where('is_active', true);

        // Filter fasilitas
        if ($request->boolean('musholla'))    $query->where('has_musholla', true);
        if ($request->boolean('parkir_mobil')) $query->where('has_parkir_mobil', true);
        if ($request->boolean('parkir_motor')) $query->where('has_parkir_motor', true);
        if ($request->boolean('kantin'))      $query->where('has_kantin', true);
        if ($request->boolean('wifi'))        $query->where('has_wifi', true);

        // Filter harga
        if ($request->filled('harga_max')) {
            $query->where('harga_min', '<=', (int) $request->harga_max);
        }

        // Filter rating
        if ($request->filled('rating_min')) {
            $query->where('rating', '>=', (float) $request->rating_min);
        }

        // Filter tipe
        if ($request->boolean('indoor'))  $query->where('tipe_indoor', true);
        if ($request->boolean('outdoor')) $query->where('tipe_outdoor', true);

        $venues = $query->orderBy('rating', 'desc')->get();

        $data = $venues->map(function ($venue) {
            return [
                'id'               => $venue->id,
                'name'             => $venue->name,
                'description'      => $venue->description,
                'address'          => $venue->address,
                'kelurahan'        => $venue->kelurahan,
                'kecamatan'        => $venue->kecamatan,
                'latitude'         => $venue->latitude,
                'longitude'        => $venue->longitude,
                'jumlah_lapangan'  => $venue->jumlah_lapangan,
                'harga_per_jam'    => $venue->harga_per_jam,
                'harga_min'        => $venue->harga_min,
                'harga_max'        => $venue->harga_max,
                'rating'           => $venue->rating,
                'jumlah_ulasan'    => $venue->jumlah_ulasan,
                'telepon'          => $venue->telepon,
                'jam_buka'         => $venue->jam_buka,
                'foto'             => $venue->foto,
                'fasilitas'        => $venue->fasilitas_array,
                'tipe'             => $venue->tipe_array,
                'has_musholla'     => $venue->has_musholla,
                'has_parkir_mobil' => $venue->has_parkir_mobil,
                'has_parkir_motor' => $venue->has_parkir_motor,
                'has_kantin'       => $venue->has_kantin,
                'has_wifi'         => $venue->has_wifi,
                'has_toilet'       => $venue->has_toilet,
                'has_ac'           => $venue->has_ac,
                'has_tribun'       => $venue->has_tribun,
            ];
        });

        return response()->json([
            'success' => true,
            'data'    => $data,
            'total'   => $venues->count(),
        ]);
    }

    public function getVenueDetail(int $id): JsonResponse
    {
        $venue = Venue::where('is_active', true)->findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => [
                'id'               => $venue->id,
                'name'             => $venue->name,
                'description'      => $venue->description,
                'address'          => $venue->address,
                'kelurahan'        => $venue->kelurahan,
                'kecamatan'        => $venue->kecamatan,
                'latitude'         => $venue->latitude,
                'longitude'        => $venue->longitude,
                'jumlah_lapangan'  => $venue->jumlah_lapangan,
                'harga_per_jam'    => $venue->harga_per_jam,
                'harga_min'        => $venue->harga_min,
                'harga_max'        => $venue->harga_max,
                'rating'           => $venue->rating,
                'jumlah_ulasan'    => $venue->jumlah_ulasan,
                'telepon'          => $venue->telepon,
                'jam_buka'         => $venue->jam_buka,
                'foto'             => $venue->foto,
                'fasilitas'        => $venue->fasilitas_array,
                'tipe'             => $venue->tipe_array,
                'has_musholla'     => $venue->has_musholla,
                'has_parkir_mobil' => $venue->has_parkir_mobil,
                'has_parkir_motor' => $venue->has_parkir_motor,
                'has_kantin'       => $venue->has_kantin,
                'has_wifi'         => $venue->has_wifi,
                'has_toilet'       => $venue->has_toilet,
                'has_loker'        => $venue->has_loker,
                'has_ac'           => $venue->has_ac,
                'has_tribun'       => $venue->has_tribun,
            ],
        ]);
    }
}