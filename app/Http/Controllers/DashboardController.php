<?php

namespace App\Http\Controllers;

use App\Models\OrderModel;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // return response()->json(session()->all());

        $bulan = ['Januari', 'Februari', "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
        // $order = OrderModel::all(['tanggal_pelaksanaan' ]);
        $order  = OrderModel::with(['user', 'produk'])->get();
        $dataSet = OrderModel::selectRaw("
        YEAR(tanggal_pelaksanaan) as tahun,
        MONTH(tanggal_pelaksanaan) as bulan,
        COUNT(tanggal_pelaksanaan) as total")
            ->groupBy('tahun', 'bulan')
            ->orderBy('tahun')
            ->orderBy('bulan')
            ->get();
        $labels = [];
        $data = [];
        foreach ($dataSet as $key => $value) {
            $labels[] = $bulan[$value->bulan - 1] . " "  . $value->tahun;
            $data[] = $value->total;
        }

        // return response()->json($order);
        // return response()->json($dataSet);
        $allOrder = OrderModel::with(['produk', 'user'])->get();
        // return response()->json($allOrder);
        return view('admin-views.dashboard', compact('order', 'labels', "data", 'allOrder'));
    }
}
