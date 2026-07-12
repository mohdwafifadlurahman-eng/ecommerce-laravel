<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register()
    {
        return view('register');
    }

    public function post_register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email:dns',
            'password' => 'required|min:8|max:15',
        ]);

        if ($validator->fails()) {
            Alert::error('Gagal!', 'Pastikan semua terisi dengan benar!');
            return redirect()->back();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'point' => 10000,
        ]);

        if ($user) {
            Alert::success(
                'Berhasil!',
                'Akun baru berhasil dibuat, silahkan melakukan login!'
            );
            return redirect('/');
        } else {
            Alert::error(
                'Gagal!',
                'Akun gagal dibuat, silahkan coba lagi!'
            );

            return redirect()->back();
        }
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email:dns',
            'password' => 'required|min:8|max:15',
        ]);

        if ($validator->fails()) {
            Alert::error('Login Gagal', 'Email atau Password salah!');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if (Auth::guard('admin')->attempt(['email' => $request->email, 'password' => $request->password])) {
            toast()->success('Login Berhasil', 'Selamat datang, ' . Auth::guard('admin')->user()->name . '!');
            return redirect()->route('admin.dashboard');
        } elseif (Auth::guard('web')->attempt(['email' => $request->email, 'password' => $request->password])) {
            toast()->success('Login Berhasil', 'Selamat datang, ' . Auth::guard('web')->user()->name . '!');
            return redirect()->route('user.dashboard');
        } else {
            Alert::error('Login Gagal', 'Email atau Password salah!');
            return redirect()->back()->withInput();
        }
    }

    public function admin_logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        toast()->success('Logout Berhasil', 'Anda telah keluar dari akun admin!');
        return redirect('/');
    }

    public function user_logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        toast()->success('Logout Berhasil', 'Anda telah keluar dari akun!');
        return redirect('/');
    }
}
