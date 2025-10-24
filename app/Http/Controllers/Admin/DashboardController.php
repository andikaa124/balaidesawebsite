<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\Keluarga;
use App\Models\RT;
use App\Models\RW;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung total data — ganti model sesuai yang kamu punya
        $total_penduduk = Penduduk::count();
        $total_keluarga = Keluarga::count();
        $total_rt = RT::count();
        $total_rw = RW::count();

        return view('admin.dashboard', compact(
            'total_penduduk',
            'total_keluarga',
            'total_rt',
            'total_rw'
        ));
    }
}
