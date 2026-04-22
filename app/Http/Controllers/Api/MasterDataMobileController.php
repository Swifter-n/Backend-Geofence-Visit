<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RadiusMap;
use App\Models\MasterRute;

class MasterDataMobileController extends Controller
{
    public function getMasterOutlets(Request $request)
    {
        try {
            // Mengambil semua data radius map (outlet)
            $outlets = RadiusMap::all()->map(function ($map) {
                
                // Cari relasi rute secara manual untuk menghindari error Undefined Method
                // Asumsi: master_rutes memiliki kolom 'outlet_id' dan 'outlet_desc' yang sama
                $rute = MasterRute::where('outlet_id', $map->site)
                            ->orWhere('outlet_desc', $map->site_description)
                            ->first();

                return [
                    'outlet_site_id' => $map->site ?? 'UNKNOWN',
                    'outlet_name'    => $map->site_description ?? 'Unknown Outlet',
                    'rute_id'        => $rute ? (string) $rute->id : null,
                    // Gunakan floatval() agar lebih aman terhadap nilai null/kosong
                    'latitude'       => floatval($map->latitude ?? 0),
                    'longitude'      => floatval($map->longitude ?? 0),
                    'radius'         => floatval($map->radius ?? 50),
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil master data outlet',
                'data'    => $outlets
            ], 200);

        } catch (\Exception $e) {
            // Jika ada error, tangkap dan kembalikan pesannya sebagai JSON (bukan 500 HTML)
            return response()->json([
                'success' => false,
                'message' => 'Backend Error: ' . $e->getMessage()
            ], 500);
        }
    }
}