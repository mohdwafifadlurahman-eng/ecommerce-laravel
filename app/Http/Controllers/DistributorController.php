<?php

namespace App\Http\Controllers;

use App\Imports\DistributorImport;
use App\Models\Distributor;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Maatwebsite\Excel\Facades\Excel;

class DistributorController extends Controller
{
    public function index()
    {
        $distributor = Distributor::all();
        confirmDelete('Hapus Data!', 'Apakah Anda yakin ingin menghapus data ini?');
        return view('pages.admin.distributor.index', compact('distributor'));
    }

    public function create()
    {
        return view('pages.admin.distributor.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_distributor' => 'required',
            'kota' => 'required',
            'provinsi' => 'required',
            'kontak' => 'required',
            'email' => 'required|email',
        ]);

        Distributor::create($request->all());

        Alert::success('Success', 'Distributor berhasil ditambahkan.');
        return redirect()->route('admin.distributor');
    }

    public function edit($id)
    {
        $distributor = Distributor::findOrFail($id);
        return view('pages.admin.distributor.edit', compact('distributor'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_distributor' => 'required',
            'kota' => 'required',
            'provinsi' => 'required',
            'kontak' => 'required',
            'email' => 'required|email',
        ]);

        $distributor = Distributor::findOrFail($id);
        $distributor->update($request->all());

        Alert::success('Success', 'Distributor berhasil diperbarui.');
        return redirect()->route('admin.distributor');
    }

    public function delete($id)
    {
        $distributor = Distributor::findOrFail($id);
        $distributor->delete();

        Alert::success('Success', 'Distributor berhasil dihapus.');
        return redirect()->route('admin.distributor');
    }

    public function import(Request $request)
    {
        try {
            $file = $request->file('file');
            Excel::import(new DistributorImport(), $file);

            Alert::success('Berhasil!', 'Data berhasil di import!');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $messages = '';
            foreach ($failures as $failure) {
                $messages .= 'Kesalahan pada baris ' . $failure->row() . ': ' . implode(', ', $failure->errors()) . '. ';
            }

            Alert::error('Gagal!', 'Validasi Gagal: ' . $messages);
        } catch (\Exception $e) {
            Alert::error('Gagal!', 'Pastikan format dan isi sudah benar! Error: ' . $e->getMessage());
        } finally {
            return redirect()->back();
        }
    }

    public function export()
    {
        $distributors = Distributor::all();

        $pdf = Pdf::loadView('pages.admin.distributor.export', compact('distributors'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('distributor.pdf');
    }


}
