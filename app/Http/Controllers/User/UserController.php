<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\History;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    public function index()
    {
        $flashSaleProducts = Product::where('is_flash_sale', true)->get();
        $products = Product::where(function ($query) {
            $query->where('is_flash_sale', false)->orWhereNull('is_flash_sale');
        })->get();

        return view('pages.user.index', compact('flashSaleProducts', 'products'));
    }

    public function detail_product($id)
    {
        $product = Product::findOrFail($id);

        return view('pages.user.detail', compact('product'));
    }

    public function purchase($productId, $userId)
    {
        $product = Product::findOrFail($productId);
        $user = User::findOrFail($userId);

        $currentTime = Carbon::now()->setTimezone('Asia/Jakarta');
        $flashSaleStart = Carbon::createFromTimeString('12:00:00', 'Asia/Jakarta');
        $flashSaleEnd = Carbon::createFromTimeString('23:00:00', 'Asia/Jakarta');

        if ($product->is_flash_sale && $currentTime->between($flashSaleStart, $flashSaleEnd)) {
            $discountedPrice = $product->flash_sale_price ?? ($product->price * 0.5);
        } else {
            $discountedPrice = $product->price;
        }

        if ($user->point >= $discountedPrice) {
            $totalPoints = $user->point - $discountedPrice;

            $user->update(['point' => $totalPoints]);

            History::create([
                'id_user' => $user->id,
                'id_product' => $product->id,
                'total_harga' => $discountedPrice,
            ]);

            Alert::success('Success', 'Produk berhasil dibeli dengan harga ' . $discountedPrice . ' poin. Sisa poin Anda: ' . $totalPoints);
            return redirect()->back();
        } else {
            Alert::error('Gagal', 'Poin Anda tidak cukup untuk membeli produk ini.');
            return redirect()->back();
        }
    }

    public function history($id)
    {
        $data = DB::table('histories')
            ->join('products', 'products.id', '=', 'histories.id_product')
            ->select('histories.id as id', 'products.name', 'products.image')
            ->where('histories.id_user', '=', $id)
            ->get();

        return view('pages.user.history', compact('data'));
    }

    public function detail_history($id)
    {
        $data = DB::table('histories')
            ->join('products', 'products.id', '=', 'histories.id_product')
            ->select('histories.id as id', 'histories.total_harga as price', 'products.name', 'products.category', 'products.description', 'products.image')
            ->where('histories.id', '=', $id)
            ->first();

        return view('pages.user.detail-history', compact('data'));
    }
}
