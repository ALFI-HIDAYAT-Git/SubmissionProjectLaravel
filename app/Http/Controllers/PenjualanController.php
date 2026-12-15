<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PenjualanController extends Controller
{
    public function listData()
    {
        $penjualan = Penjualan::all();

        return response()->json($penjualan);
    }
}