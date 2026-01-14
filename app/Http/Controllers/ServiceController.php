<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function bookingIndex()
    {
        // Mengacu pada folder service file booking.blade.php
        return view('service.booking');
    }

    public function paketIndex()
    {
        // Mengacu pada folder service file paket.blade.php
        return view('service.paket');
    }
}
