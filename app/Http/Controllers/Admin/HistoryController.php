<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HistoryController extends Controller
{
    public function index()
    {
        $data = DB::table('histories')
            ->join('users', 'histories.id_user', '=', 'users.id')
            ->join('products', 'histories.id_product', '=', 'products.id')
            ->select('histories.id as id', 'histories.total_harga', 'users.name as name', 'products.name as nama_produk', 'products.category')
            ->get();
        
        return view('pages.admin.history.index', compact('data'));
    }

    public function detail($id)
    {
        $data = DB::table('histories')
            ->join('users', 'histories.id_user', '=', 'users.id')
            ->join('products', 'histories.id_product', '=', 'products.id')
            ->select('histories.id as id', 'histories.total_harga', 'users.name as name', 'products.name as nama_produk', 'products.category')
            ->where('histories.id', $id)
            ->first();
        
        return view('pages.admin.history.detail', compact('data'));
    }
}
