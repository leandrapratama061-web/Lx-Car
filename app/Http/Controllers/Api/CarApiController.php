<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Car;

class CarApiController extends Controller
{
    // 1. Ambil Semua Data Mobil
    public function index()
    {
        $cars = Car::all();

        return response()->json([
            'status' => true,
            'message' => 'Daftar data mobil berhasil diambil',
            'data' => $cars
        ], 200);
    }

    // 2. Ambil Detail Satu Mobil
    public function show($id)
    {
        $car = Car::find($id);

        if ($car) {
            return response()->json([
                'status' => true,
                'message' => 'Detail data mobil ditemukan',
                'data' => $car
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Data mobil tidak ditemukan',
            ], 404);
        }
    }
}
