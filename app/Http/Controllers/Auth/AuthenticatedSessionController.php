<?php

// namespace App\Http\Controllers\Auth;

// use App\Http\Controllers\Controller;
// use App\Http\Requests\Auth\LoginRequest;
// use App\Providers\RouteServiceProvider;
// use Illuminate\Http\RedirectResponse;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\View\View;

// class AuthenticatedSessionController extends Controller
// {
//     /**
//      * Display the login view.
//      */
//     public function create(): View
//     {
//         return view('auth.login');
//     }

//     /**
//      * Handle an incoming authentication request.
//      */
//     public function store(LoginRequest $request): RedirectResponse
//     {
//         $request->authenticate();   

//         $request->session()->regenerate();

//         if (Auth::user()->hasRole(['de-was','dirut','dirtek','dirpel','agus'])) {
//             return redirect()->to('/perumdam');
//         }
//         if (Auth::user()->hasRole(['adminUtama'])) {
//             return redirect()->to('/perencanaanPenelitian');
//         }

//         if (Auth::user()->hasRole(['adminUmum'])) {
//             return redirect()->to('/umkes');
//         }

//         if (Auth::user()->hasRole(['adminTeknik'])) {
//             return redirect()->to('/produksi');
//         }

//         if (Auth::user()->hasRole(['adminLayan'])) {
//             return redirect()->to('/evPel');
//         }

//         if (Auth::user()->hasRole(['spi'])) {
//             return redirect()->to('/evkin');
//         }

//         if (Auth::user()->hasRole(['ipa'])) {
//             return redirect()->to('/ipaGudang');
//         }
//         if (Auth::user()->hasRole(['gudang'])) {
//             return redirect()->to('/dashboard-gudang');
//         }

//         return redirect()->intended(RouteServiceProvider::HOME);
//     }

//     /**
//      * Destroy an authenticated session.
//      */
//     public function destroy(Request $request): RedirectResponse
//     {
//         Auth::guard('web')->logout();

//         $request->session()->invalidate();

//         $request->session()->regenerateToken();

//         return redirect('/');
//     }
// }
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    // Halaman login SIGMA
    public function createSigma(): View
    {
        return view('auth.login-sigma');
    }

    // Halaman login EVKIN
    public function createEvkin(): View
    {
        return view('auth.login-evkin');
    }

    // Proses login SIGMA
    public function storeSigma(LoginRequest $request): RedirectResponse
    {
        return $this->authenticateForApplication(
            $request,
            ['ipa', 'gudang', 'agus'],
            'sigma',
            '/sigma/dashboard'
        );
    }

    // Proses login EVKIN
    public function storeEvkin(LoginRequest $request): RedirectResponse
    {
        return $this->authenticateForApplication(
            $request,
            ['spi', 'agus'],
            'evkin',
            '/evkin/dashboard'
        );
    }

    private function authenticateForApplication(
        LoginRequest $request,
        array $allowedRoles,
        string $application,
        string $redirect
    ): RedirectResponse {

        // Autentikasi menggunakan mekanisme Laravel yang sudah ada
        $request->authenticate();

        $user = Auth::user();

        // Periksa hak akses aplikasi
        if (!$user->hasRole($allowedRoles)) {

            Auth::guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Akun Anda tidak memiliki hak akses ke aplikasi ini.'
                ]);
        }

        // Regenerasi session setelah login berhasil
        $request->session()->regenerate();

        // Catat aplikasi yang sedang digunakan
        $request->session()->put('active_application', $application);

        return redirect()->intended($redirect);
    }

    /**
     * Login lama untuk sistem lain yang sudah berjalan.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->hasRole(['de-was', 'dirut', 'dirtek', 'dirpel', 'agus'])) {
            return redirect()->to('/perumdam');
        }

        if ($user->hasRole(['adminUtama'])) {
            return redirect()->to('/perencanaanPenelitian');
        }

        if ($user->hasRole(['adminUmum'])) {
            return redirect()->to('/umkes');
        }

        if ($user->hasRole(['adminTeknik'])) {
            return redirect()->to('/produksi');
        }

        if ($user->hasRole(['adminLayan'])) {
            return redirect()->to('/evPel');
        }

        if ($user->hasRole(['spi'])) {
            return redirect()->to('/evkin');
        }

        if ($user->hasRole(['ipa'])) {
            return redirect()->to('/ipaGudang');
        }

        if ($user->hasRole(['gudang'])) {
            return redirect()->to('/dashboard-gudang');
        }

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
