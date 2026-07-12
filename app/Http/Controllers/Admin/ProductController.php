<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Distributor;
use App\Models\Product;
use File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class ProductController extends Controller
{
    public function index()
    {
        $data = DB::table('distributors')->join('products', 'distributors.id', '=', 'products.id_distributor')
            ->select('distributors.*', 'products.*')
            ->get();

        confirmDelete('Hapus Data!', 'Apakah Anda yakin ingin menghapus data ini?');

        return view('pages.admin.product.index', compact('data'));
    }

    public function create()
    {
        $distributor = Distributor::all();
        return view('pages.admin.product.create', compact('distributor'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_distributor' => 'required|numeric',
            'name' => 'required',
            'price' => 'required|numeric',
            'category' => 'required',
            'description' => 'required',
            'image' => 'required|mimes:jpeg,png,jpg',
            'is_flash_sale' => 'nullable|boolean',
            'flash_sale_price' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            Alert::error('Error', 'Pastikan semua terisi dengan benar.');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if ($request->boolean('is_flash_sale') && !$request->filled('flash_sale_price')) {
            Alert::error('Error', 'Harga flash sale wajib diisi jika produk dipromosikan.');
            return redirect()->back()->withInput();
        }

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move('images', $imageName);
        }

        $product = Product::create([
            'id_distributor' => $request->id_distributor,
            'name' => $request->name,
            'price' => $request->price,
            'category' => $request->category,
            'description' => $request->description,
            'image' => $imageName,
            'is_flash_sale' => $request->boolean('is_flash_sale'),
            'flash_sale_price' => $request->filled('flash_sale_price') ? $request->flash_sale_price : null,
        ]);

        if ($product) {
            Alert::success('Success', 'Produk berhasil ditambahkan.');
            return redirect()->route($request->boolean('is_flash_sale') ? 'admin.flash-sale' : 'admin.product');
        } else {
            Alert::error('Error', 'Terjadi kesalahan saat menambahkan produk.');
            return redirect()->back()->withInput();
        }
    }

    public function detail($id)
    {
        $data = DB::table('distributors')->join('products', 'distributors.id', '=', 'products.id_distributor')
            ->select('distributors.*', 'products.*')
            ->where('products.id', $id)
            ->first();

        return view('pages.admin.product.detail', compact('data'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $distributors = Distributor::all();

        return view('pages.admin.product.edit', compact('product', 'distributors'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'id_distributor' => 'required|numeric',
            'name' => 'required',
            'price' => 'required|numeric',
            'category' => 'required',
            'description' => 'required',
            'image' => 'nullable|mimes:jpeg,png,jpg',
            'is_flash_sale' => 'nullable|boolean',
            'flash_sale_price' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            Alert::error('Error', 'Pastikan semua terisi dengan benar.');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if ($request->boolean('is_flash_sale') && !$request->filled('flash_sale_price')) {
            Alert::error('Error', 'Harga flash sale wajib diisi jika produk dipromosikan.');
            return redirect()->back()->withInput();
        }

        $product = Product::findOrFail($id);

        if ($request->hasFile('image')) {
            $oldPath = public_path('images/' . $product->image);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move('images', $imageName);
        } else {
            $imageName = $product->image;
        }

        $product->update([
            'id_distributor' => $request->id_distributor,
            'name' => $request->name,
            'price' => $request->price,
            'category' => $request->category,
            'description' => $request->description,
            'image' => $imageName,
            'is_flash_sale' => $request->boolean('is_flash_sale'),
            'flash_sale_price' => $request->filled('flash_sale_price') ? $request->flash_sale_price : null,
        ]);

        if ($product) {
            Alert::success('Success', 'Produk berhasil diperbarui.');
            return redirect()->route($request->boolean('is_flash_sale') ? 'admin.flash-sale' : 'admin.product');
        } else {
            Alert::error('Error', 'Terjadi kesalahan saat memperbarui produk.');
            return redirect()->back()->withInput();
        }
    }

    public function flashSale()
    {
        $products = Product::whereNotNull('flash_sale_price')
            ->latest('updated_at')
            ->get();

        return view('pages.admin.flash-sale.index', compact('products'));
    }

    public function delete($id)
    {
        $product = Product::findOrFail($id);

        $oldPath = public_path('images/' . $product->image);
        if (File::exists($oldPath)) {
            File::delete($oldPath);
        }

        $product->delete();

        if ($product) {
            Alert::success('Success', 'Produk berhasil dihapus.');
            return redirect()->route('admin.product');
        } else {
            Alert::error('Error', 'Terjadi kesalahan saat menghapus produk.');
            return redirect()->back();
        }
    }
}
