<?php

// use App\Http\Controllers\Admin\Pelayanan\KepatuhanController;
// use App\Http\Controllers\Admin\Pelayanan\PelayananController;
// use App\Http\Controllers\Admin\Teknik\DistribusiController;
// use App\Http\Controllers\Admin\Teknik\PerawatanController;
// use App\Http\Controllers\Admin\Teknik\ProduksiController;
// use App\Http\Controllers\Admin\Umum\KeuanganController;
// use App\Http\Controllers\Admin\Umum\SdmController;
// use App\Http\Controllers\Admin\Umum\UmkesController;
// use App\Http\Controllers\Admin\Utama\PpController;
// use App\Http\Controllers\Agenda\AgendaController;
// use App\Http\Controllers\Dashboard\KeuController;
// use App\Http\Controllers\Dashboard\MainController;
// use App\Http\Controllers\Dashboard\MobileController;
// use App\Http\Controllers\Dashboard\PelayananController as DashboardPelayananController;
// use App\Http\Controllers\Dashboard\SdmController as DashboardSdmController;
// use App\Http\Controllers\Evkin\EvkinController;
// use App\Http\Controllers\Gudang\DashboardGudangController;
// use App\Http\Controllers\Gudang\Gudangcontroller;
// use App\Http\Controllers\Gudang\GudangMasukController;
// use App\Http\Controllers\Gudang\GudangStokIpaSettingController;
// use App\Http\Controllers\Gudang\LaporanMasukController;
// use App\Http\Controllers\Ipa\IpaController;
// use App\Http\Controllers\Ipa\Kimia\ApprovalController;
// use App\Http\Controllers\Ipa\Kimia\IpaKeluarController;
// use App\Http\Controllers\Ipa\Kimia\PermintaanController;
// use App\Http\Controllers\Ipa\KimiaIpaController;
// use App\Http\Controllers\ProfileController;
// use App\Http\Controllers\UserController;
// use App\Http\Controllers\Gudang\MonitoringIpaController;
// //use App\Http\Controllers\Ipa\Kimia\StokOpnameIpaController;
// use App\Http\Controllers\ProfilController;
// use App\Http\Controllers\StokOpnameIpaController;
// //use App\Http\Controllers\StokOpnameIpaController as ControllersStokOpnameIpaController;
// use App\Models\Evkin\Pelayanan;
// use Illuminate\Support\Facades\Route;

// /*
// |--------------------------------------------------------------------------
// | Web Routes
// |--------------------------------------------------------------------------
// |
// | Here is where you can register web routes for your application. These
// | routes are loaded by the RouteServiceProvider and all of them will
// | be assigned to the "web" middleware group. Make something great!
// |
// */

// Route::get('/', function () {
//     return redirect('login');
// });

// // Route::get('/dashboard', function () {
// //     return view('dashboard');
// // })->middleware(['auth', 'verified'])->name('dashboard');

//     // Route::middleware('auth')->group(function () {
//     //     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     //     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     //     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
//     // });

// Route::middleware('auth','verified','role:de-was|dirut|dirpel|dirtek|agus|adminUmum|adminTeknik|adminLayan|adminUtama|spi')->group( function () {

//             Route::get('/perumdam',[MobileController::class, 'kinerja']);//HOME

//                         //Aspek Keungan
//             Route::get('/mKeuangan',[MobileController::class, 'keuangan']);
//             Route::get('/roe',[KeuController::class, 'roe']);
//             Route::get('/rop',[KeuController::class, 'rop']);
//             Route::get('/rok',[KeuController::class, 'rok']);
//             Route::get('/sol',[KeuController::class, 'sol']);
//             Route::get('/ef',[KeuController::class, 'efek']);

//                     //Aspek Operasional
//             Route::get('/mOperasional',[MobileController::class, 'operasional']);
//             Route::get('/rasProd',[MainController::class, 'rasprod']);
//             Route::get('/nrw',[MainController::class, 'nrw']);
//             Route::get('/jam',[MainController::class, 'jam']);
//             Route::get('/tekanan',[MainController::class, 'tekanan']);
//             Route::get('/kalibrasi',[MainController::class, 'kalibrasi']);
                    
//                         //Aspek Pelayanan
//             Route::get('/mPelayanan',[MobileController::class, 'pelayanan']);
//             Route::get('/cakupan',[DashboardPelayananController::class, 'cakupan']);
//             Route::get('/aduan',[DashboardPelayananController::class, 'aduan']);
//             Route::get('/domestik',[DashboardPelayananController::class, 'domestik']);
//             Route::get('/uji',[DashboardPelayananController::class, 'uji']);
//             Route::get('/tumbuh',[DashboardPelayananController::class, 'tumbuh']);
                    
//                         //Aspek SDM
//             Route::get('/mSdmkin',[MobileController::class, 'sdm']);
//             Route::get('/raspegawai',[DashboardSdmController::class, 'raspegawai']);
//             Route::get('/rasdiklat',[DashboardSdmController::class, 'rasdiklat']);
//             Route::get('/rasbiaya',[DashboardSdmController::class, 'rasbiaya']);
//             //Route::get('/mUtama',[MobileController::class, 'utama']);


//             Route::get('evkeu', [KeuanganController::class, 'evkeu']);
//             Route::get('keuangan', [KeuanganController::class, 'index']);
//             Route::get('evSdm', [SdmController::class, 'evSdm']);
//             Route::get('sdm', [SdmController::class, 'index']);
//             Route::get('evOp', [ProduksiController::class, 'evOp']);
//             Route::get('evPel', [PelayananController::class, 'evPel']);
//             Route::get('pelayanan', [PelayananController::class, 'index']);
//             Route::get('evkin', [EvkinController::class, 'index']);
//             Route::get('perencanaanPenelitian', [PpController::class, 'index']);
            
//             Route::get('umkes', [UmkesController::class, 'index']);
//             Route::get('adm', [SdmController::class, 'administrasi']);
//             Route::get('distribusi', [DistribusiController::class, 'index']);
//             Route::get('produksi', [ProduksiController::class, 'index']);
//             Route::get('perawatan', [PerawatanController::class, 'index']);
//             Route::get('kepatuhan', [KepatuhanController::class, 'index']);

// });

// Route::middleware('auth','verified','role:de-was|dirut|dirpel|dirtek|agus|spi')->group(function () {
//     Route::get('/', function () {
//         return redirect('/perumdam');
//     });
// });

// Route::middleware('auth','verified','role:adminUtama|agus|spi')->group(function () {
//     Route::get('/', function () {
//         return redirect('/perumdam');
//     });
//     Route::post('ppStore', [PpController::class, 'store']); 
// });

// Route::middleware('auth','verified','role:adminUmum|agus|spi')->group(function () {
//     Route::get('/', function () {
//         return redirect('/umkes');
//     });

//      //Aspek Keuangan

// Route::post('keuSave', [KeuanganController::class, 'create']);
// Route::get('/dataKeuBy/{id}',[KeuanganController::class, 'dataKeuBy']);
// Route::post('keuUpdate', [KeuanganController::class, 'update']);
// Route::post('/delKeu/{id}', [KeuanganController::class, 'destroy']);


//  //Aspek SDM
 
//  Route::post('/sdmSave',[SdmController::class, 'save']);
//  Route::get('/dataSdmBy/{id}',[SdmController::class, 'dataSdmBy']);
//  Route::post('/sdmEdit',[SdmController::class, 'edit']);
 
//  Route::post('/delSdm/{id}',[SdmController::class, 'del']);
 
    
// });

// Route::middleware('auth','verified','role:adminTeknik|agus|spi')->group(function () {
//     Route::get('/', function () {
//         return redirect('/produksi');
//     });
//      //Aspek Operasional

// Route::post('opSave', [ProduksiController::class, 'save']);
// Route::get('/dataOpBy/{id}',[ProduksiController::class, 'dataOpBy']);
// Route::post('/opEdit',[ProduksiController::class, 'edit']);
// Route::post('/delOps/{id}',[ProduksiController::class, 'del']);
// Route::get('aduLayan',[ProduksiController::class,'aduLayan']);

// });

// Route::middleware('auth','verified','role:adminLayan|agus|spi')->group(function () {
//     Route::get('/', function () {
//         return redirect('/pelayanan');
//     });

//      //Aspek Pelayanan

// Route::post('pelSave', [PelayananController::class, 'create']);
// Route::get('/dataPelBy/{id}',[PelayananController::class, 'dataPelBy']);
// Route::post('/pelEdit',[PelayananController::class, 'edit']);
// Route::post('/delPel/{id}',[PelayananController::class, 'del']);
// Route::get('/lalu',[PelayananController::class, 'lalu']);

    
// });

// Route::middleware('auth','verified','role:spi|agus')->group(function () {
//     Route::get('/', function () {
//         return redirect('/evkin');
//     });

//     Route::post('verSdm/{id}', [SdmController::class, 'ver']);
//     Route::post('verOp/{id}', [ProduksiController::class, 'ver']);
//     Route::post('/verPel/{id}',[PelayananController::class, 'ver']);
//     Route::post('verKeu/{id}', [KeuanganController::class, 'verifiksi']);
    
// });

// Route::middleware('auth','verified','role:agus')->group(function () {
//     Route::get('/', function () {
//         return redirect('/evkin');
//     });
//     Route::get('guna', [UserController::class, 'index'])->name('guna');
//     Route::post('save', [UserController::class, 'store']);
// });

// //------------------GUDANG IPA-----------------//
// Route::middleware('auth','verified','role:ipa|agus|gudang')->group(function () {
//     Route::get('/ipa', function () {
//         return redirect('/dataIpa');
//     });
//     Route::get('dataIpa', [IpaController::class, 'index']);
//     //Route::post('save', [IpaController::class, 'store']);
//     Route::get('kimiaIpa', [KimiaIpaController::class, 'index']);
//     Route::get('ipaGudang', [KimiaIpaController::class, 'ipaGudang']);

//     Route::get('/stok', [PermintaanController::class, 'index']);
//     Route::post('/permintaan/cart/add', [PermintaanController::class, 'addCart']);
//     Route::put('/permintaan/cart/update', [PermintaanController::class, 'updateCart']);
//     Route::delete('/permintaan/cart/delete', [PermintaanController::class, 'deleteCart']);
//     Route::get('/permintaan/draft', [PermintaanController::class, 'getDraft']);
//     Route::delete('/permintaan/draft/{id}', [PermintaanController::class, 'destroyDraft']);


//     // submit permintaan
//     Route::post('/permintaan/submit', [PermintaanController::class, 'submit']);
//     Route::get('/dataMinta', [ApprovalController::class, 'index']);
//     Route::get('/permintaan/detail/{id}',[ApprovalController::class, 'detail']);
//     Route::post('/permintaan/{id}/approve',[ApprovalController::class, 'approve'])->middleware(['auth']);
//     Route::post('/permintaan/{id}/kirim', [PermintaanController::class, 'kirim']);
//     Route::get('/permintaan/{id}/surat-jalan',[PermintaanController::class, 'suratJalan'])->name('permintaan.suratjalan');
    
//     Route::get('/permintaan/{id}/print', [PermintaanController::class,'printPermintaan'])->name('permintaan.print');

    
    
//     //Terima IPA
//     Route::post('/permintaan/{id}/terima-ipa', [PermintaanController::class, 'terimaIpa']);
//     Route::get('/ipa/keluar', [IpaKeluarController::class, 'index']);
//     Route::post('/ipa/keluar', [IpaKeluarController::class, 'store']);

//     Route::get('/ipa/transaksi-keluar',[IpaKeluarController::class, 'transaksiKeluar']);
//     Route::post('/gudang-ipa/keluar',[IpaKeluarController::class, 'store'])->name('gudang-ipa.keluar.store');
//     Route::get('/ipa/transaksi-keluar/{id}/detail',[IpaKeluarController::class, 'detailKeluar']);
//     Route::post('/ipa/transaksi-keluar/{id}/batal',[IpaKeluarController::class, 'batalKeluar']);
//     Route::get('/ipa/kartu-stok/{id_bahan}',[IpaKeluarController::class, 'kartuStok'])->name('ipa.kartu-stok');

//     Route::get('/ipa/transaksi-keluar/{id}/print', [IpaKeluarController::class,'printKeluar'])->name('ipa.transaksi-keluar.print');

//     Route::get('/ipa/set-minimum-stok',[GudangStokIpaSettingController::class, 'index'])->name('ipa.set-minimum-stok');
//     Route::post('/ipa/set-minimum-stok',[GudangStokIpaSettingController::class, 'update'])->name('ipa.set-minimum-stok.update');

//     Route::get('/ipa/kartu-stok/{id_bahan}/modal',[IpaKeluarController::class, 'kartuStokModal'])->name('ipa.kartu-stok.modal');
//     Route::get('/ipa/kartu-stok/{id_bahan}', [IpaKeluarController::class,'kartuStok'])->name('ipa.kartu-stok');
//     Route::get('/stok-ipa/print', [KimiaIpaController::class, 'printStokIpa'])
//         ->name('stok-ipa.print');

//     Route::get('/ipa/kartu-stok/{id_bahan}/print', [KimiaIpaController::class,'printKartuStok'])->name('ipa.kartu-stok.print');

//     //Route::get('/kartu-stok-ipa', [KimiaIpaController::class,'kartuStokIpa'])->name('kartu-stok-ipa.print');

// });

// Route::middleware(['auth', 'asmen.ipa'])
//     ->prefix('stok-opname-ipa')
//     ->name('stok-opname-ipa.')
//     ->group(function () {

//         Route::get('/', [StokOpnameIpaController::class, 'index'])
//             ->name('index');

//         Route::get('/create', [StokOpnameIpaController::class, 'create'])
//             ->name('create');

//         Route::post('/store', [StokOpnameIpaController::class, 'store'])
//             ->name('store');

//         Route::get('/{id}', [StokOpnameIpaController::class,'show'])->name('show');

//          Route::get('/{id}/print', [StokOpnameIpaController::class, 'print'])
//             ->name('print');
//     });


// Route::middleware('auth','verified','role:agus|gudang')->group(function () {
//     Route::get('/', function () {
//         return redirect('/gudang');
//     });
//     Route::get('gudang', [Gudangcontroller::class, 'index']);
//     Route::post('/gudang-masuk/add-item', [GudangMasukController::class, 'addItem']);
//     Route::delete('/gudang-masuk/item/{id}', [GudangMasukController::class, 'deleteItem']);
//     Route::post('/gudang-masuk/final/{id}', [GudangMasukController::class, 'finalisasi']);
//     Route::get('/gudang-masuk/no-transaksi', [GudangMasukController::class, 'noTransaksi']);
//     Route::delete('/gudang-masuk/cancel/{id}', [GudangMasukController::class, 'cancel']);

//     Route::get('masuk', [LaporanMasukController::class, 'index']);
//     Route::get('/gudang-masuk/detail/{id}',[LaporanMasukController::class, 'detail']);
//     Route::get('/stok/kartu/{id}', [GudangController::class, 'kartuStok']);

//     Route::get('/dashboard-gudang', [DashboardGudangController::class,'index'])->name('gudang.dashboard');

//     Route::get('/monitoring-ipa/stok', [MonitoringIpaController::class,'index'])->name('monitoring-ipa.stok');
// });

// Route::middleware('auth')->group(function () {
//     Route::put('/profil/password', [ProfilController::class, 'updatePassword'])
//         ->name('profil.password.update');
// });
// require __DIR__.'/auth.php';
use App\Http\Controllers\Admin\Pelayanan\KepatuhanController;
use App\Http\Controllers\Admin\Pelayanan\PelayananController;
use App\Http\Controllers\Admin\Teknik\DistribusiController;
use App\Http\Controllers\Admin\Teknik\PerawatanController;
use App\Http\Controllers\Admin\Teknik\ProduksiController;
use App\Http\Controllers\Admin\Umum\KeuanganController;
use App\Http\Controllers\Admin\Umum\SdmController;
use App\Http\Controllers\Admin\Umum\UmkesController;
use App\Http\Controllers\Admin\Utama\PpController;
use App\Http\Controllers\Agenda\AgendaController;
use App\Http\Controllers\Dashboard\KeuController;
use App\Http\Controllers\Dashboard\MainController;
use App\Http\Controllers\Dashboard\MobileController;
use App\Http\Controllers\Dashboard\PelayananController as DashboardPelayananController;
use App\Http\Controllers\Dashboard\SdmController as DashboardSdmController;
use App\Http\Controllers\Evkin\EvkinController;
use App\Http\Controllers\Gudang\DashboardGudangController;
use App\Http\Controllers\Gudang\Gudangcontroller;
use App\Http\Controllers\Gudang\GudangMasukController;
use App\Http\Controllers\Gudang\GudangStokIpaSettingController;
use App\Http\Controllers\Gudang\LaporanMasukController;
use App\Http\Controllers\Gudang\MonitoringIpaController;
use App\Http\Controllers\Ipa\IpaController;
use App\Http\Controllers\Ipa\Kimia\ApprovalController;
use App\Http\Controllers\Ipa\Kimia\IpaKeluarController;
use App\Http\Controllers\Ipa\Kimia\PermintaanController;
use App\Http\Controllers\Ipa\KimiaIpaController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StokOpnameIpaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| PORTAL UTAMA
|--------------------------------------------------------------------------
|
| Portal utama untuk mengakses SIGMA dan EVKIN.
| Halaman ini dapat diakses tanpa login.
|
*/

Route::get('/', function () {
    return view('portal');
})->name('portal');


/*
|--------------------------------------------------------------------------
| DASHBOARD SIGMA
|--------------------------------------------------------------------------
|
| SIGMA:
| - ipa
| - gudang
| - agus
|
*/

Route::middleware(['auth', 'verified', 'role:ipa|gudang|agus'])
    ->prefix('sigma')
    ->group(function () {

        Route::get('/dashboard', function () {

            if (auth()->user()->hasRole('ipa')) {
                return redirect('/ipaGudang');
            }

            return redirect('/dashboard-gudang');

        })->name('sigma.dashboard');

    });


/*
|--------------------------------------------------------------------------
| DASHBOARD EVKIN
|--------------------------------------------------------------------------
|
| EVKIN:
| - spi
| - agus
|
*/

Route::middleware(['auth', 'verified', 'role:spi|agus'])
    ->group(function () {

        Route::get('/evkin/dashboard', function () {
            return redirect('/evkin');
        })->name('evkin.dashboard');

        Route::get('/evkin', [EvkinController::class, 'index'])
            ->name('evkin.index');

        Route::post('verSdm/{id}', [SdmController::class, 'ver']);
        Route::post('verOp/{id}', [ProduksiController::class, 'ver']);
        Route::post('/verPel/{id}', [PelayananController::class, 'ver']);
        Route::post('verKeu/{id}', [KeuanganController::class, 'verifiksi']);

    });


/*
|--------------------------------------------------------------------------
| APLIKASI PERUMDAM
|--------------------------------------------------------------------------
|
| Route aplikasi utama perusahaan.
| Route ini tetap dipertahankan seperti sistem sebelumnya.
|
*/

Route::middleware([
    'auth',
    'verified',
    'role:de-was|dirut|dirpel|dirtek|agus|adminUmum|adminTeknik|adminLayan|adminUtama|spi'
])->group(function () {

    Route::get('/perumdam', [MobileController::class, 'kinerja']);

    // Aspek Keuangan
    Route::get('/mKeuangan', [MobileController::class, 'keuangan']);
    Route::get('/roe', [KeuController::class, 'roe']);
    Route::get('/rop', [KeuController::class, 'rop']);
    Route::get('/rok', [KeuController::class, 'rok']);
    Route::get('/sol', [KeuController::class, 'sol']);
    Route::get('/ef', [KeuController::class, 'efek']);

    // Aspek Operasional
    Route::get('/mOperasional', [MobileController::class, 'operasional']);
    Route::get('/rasProd', [MainController::class, 'rasprod']);
    Route::get('/nrw', [MainController::class, 'nrw']);
    Route::get('/jam', [MainController::class, 'jam']);
    Route::get('/tekanan', [MainController::class, 'tekanan']);
    Route::get('/kalibrasi', [MainController::class, 'kalibrasi']);

    // Aspek Pelayanan
    Route::get('/mPelayanan', [MobileController::class, 'pelayanan']);
    Route::get('/cakupan', [DashboardPelayananController::class, 'cakupan']);
    Route::get('/aduan', [DashboardPelayananController::class, 'aduan']);
    Route::get('/domestik', [DashboardPelayananController::class, 'domestik']);
    Route::get('/uji', [DashboardPelayananController::class, 'uji']);
    Route::get('/tumbuh', [DashboardPelayananController::class, 'tumbuh']);

    // Aspek SDM
    Route::get('/mSdmkin', [MobileController::class, 'sdm']);
    Route::get('/raspegawai', [DashboardSdmController::class, 'raspegawai']);
    Route::get('/rasdiklat', [DashboardSdmController::class, 'rasdiklat']);
    Route::get('/rasbiaya', [DashboardSdmController::class, 'rasbiaya']);

    // Evaluasi dan administrasi
    Route::get('evkeu', [KeuanganController::class, 'evkeu']);
    Route::get('keuangan', [KeuanganController::class, 'index']);
    Route::get('evSdm', [SdmController::class, 'evSdm']);
    Route::get('sdm', [SdmController::class, 'index']);
    Route::get('evOp', [ProduksiController::class, 'evOp']);
    Route::get('evPel', [PelayananController::class, 'evPel']);
    Route::get('pelayanan', [PelayananController::class, 'index']);
    Route::get('perencanaanPenelitian', [PpController::class, 'index']);
    Route::get('umkes', [UmkesController::class, 'index']);
    Route::get('adm', [SdmController::class, 'administrasi']);
    Route::get('distribusi', [DistribusiController::class, 'index']);
    Route::get('produksi', [ProduksiController::class, 'index']);
    Route::get('perawatan', [PerawatanController::class, 'index']);
    Route::get('kepatuhan', [KepatuhanController::class, 'index']);

});


/*
|--------------------------------------------------------------------------
| ADMIN UTAMA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'role:adminUtama|agus|spi'])
    ->group(function () {

        Route::post('ppStore', [PpController::class, 'store']);

    });


/*
|--------------------------------------------------------------------------
| ADMIN UMUM
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'role:adminUmum|agus|spi'])
    ->group(function () {

        // Aspek Keuangan
        Route::post('keuSave', [KeuanganController::class, 'create']);
        Route::get('/dataKeuBy/{id}', [KeuanganController::class, 'dataKeuBy']);
        Route::post('keuUpdate', [KeuanganController::class, 'update']);
        Route::post('/delKeu/{id}', [KeuanganController::class, 'destroy']);

        // Aspek SDM
        Route::post('/sdmSave', [SdmController::class, 'save']);
        Route::get('/dataSdmBy/{id}', [SdmController::class, 'dataSdmBy']);
        Route::post('/sdmEdit', [SdmController::class, 'edit']);
        Route::post('/delSdm/{id}', [SdmController::class, 'del']);

    });


/*
|--------------------------------------------------------------------------
| ADMIN TEKNIK
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'role:adminTeknik|agus|spi'])
    ->group(function () {

        // Aspek Operasional
        Route::post('opSave', [ProduksiController::class, 'save']);
        Route::get('/dataOpBy/{id}', [ProduksiController::class, 'dataOpBy']);
        Route::post('/opEdit', [ProduksiController::class, 'edit']);
        Route::post('/delOps/{id}', [ProduksiController::class, 'del']);
        Route::get('aduLayan', [ProduksiController::class, 'aduLayan']);

    });


/*
|--------------------------------------------------------------------------
| ADMIN PELAYANAN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'role:adminLayan|agus|spi'])
    ->group(function () {

        // Aspek Pelayanan
        Route::post('pelSave', [PelayananController::class, 'create']);
        Route::get('/dataPelBy/{id}', [PelayananController::class, 'dataPelBy']);
        Route::post('/pelEdit', [PelayananController::class, 'edit']);
        Route::post('/delPel/{id}', [PelayananController::class, 'del']);
        Route::get('/lalu', [PelayananController::class, 'lalu']);

    });


/*
|--------------------------------------------------------------------------
| MANAJEMEN USER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'role:agus'])
    ->group(function () {

        Route::get('guna', [UserController::class, 'index'])->name('guna');
        Route::post('save', [UserController::class, 'store']);

    });


/*
|--------------------------------------------------------------------------
| SIGMA - IPA DAN PERMINTAAN BAHAN KIMIA
|--------------------------------------------------------------------------
|
| Hak akses:
| - ipa
| - gudang
| - agus
|
*/

Route::middleware(['auth', 'verified', 'role:ipa|agus|gudang'])
    ->group(function () {

        Route::get('/ipa', function () {
            return redirect('/dataIpa');
        });

        Route::get('dataIpa', [IpaController::class, 'index']);
        Route::get('kimiaIpa', [KimiaIpaController::class, 'index']);
        Route::get('ipaGudang', [KimiaIpaController::class, 'ipaGudang']);

        // Keranjang permintaan bahan kimia
        Route::get('/stok', [PermintaanController::class, 'index']);
        Route::post('/permintaan/cart/add', [PermintaanController::class, 'addCart']);
        Route::put('/permintaan/cart/update', [PermintaanController::class, 'updateCart']);
        Route::delete('/permintaan/cart/delete', [PermintaanController::class, 'deleteCart']);
        Route::get('/permintaan/draft', [PermintaanController::class, 'getDraft']);
        Route::delete('/permintaan/draft/{id}', [PermintaanController::class, 'destroyDraft']);

        // Submit permintaan
        Route::post('/permintaan/submit', [PermintaanController::class, 'submit']);

        // Approval permintaan
        Route::get('/dataMinta', [ApprovalController::class, 'index']);
        Route::get('/permintaan/detail/{id}', [ApprovalController::class, 'detail']);
        Route::post('/permintaan/{id}/approve', [ApprovalController::class, 'approve']);
        Route::post('/permintaan/{id}/kirim', [PermintaanController::class, 'kirim']);

        // Surat jalan dan cetak permintaan
        Route::get('/permintaan/{id}/surat-jalan', [PermintaanController::class, 'suratJalan'])
            ->name('permintaan.suratjalan');

        Route::get('/permintaan/{id}/print', [PermintaanController::class, 'printPermintaan'])
            ->name('permintaan.print');

        // Penerimaan IPA
        Route::post('/permintaan/{id}/terima-ipa', [PermintaanController::class, 'terimaIpa']);

        // Transaksi keluar IPA
        Route::get('/ipa/keluar', [IpaKeluarController::class, 'index']);
        Route::post('/ipa/keluar', [IpaKeluarController::class, 'store']);

        Route::get('/ipa/transaksi-keluar', [IpaKeluarController::class, 'transaksiKeluar']);
        Route::post('/gudang-ipa/keluar', [IpaKeluarController::class, 'store'])
            ->name('gudang-ipa.keluar.store');

        Route::get('/ipa/transaksi-keluar/{id}/detail', [IpaKeluarController::class, 'detailKeluar']);
        Route::post('/ipa/transaksi-keluar/{id}/batal', [IpaKeluarController::class, 'batalKeluar']);

        // Kartu stok IPA
        Route::get('/ipa/kartu-stok/{id_bahan}', [IpaKeluarController::class, 'kartuStok'])
            ->name('ipa.kartu-stok');

        Route::get('/ipa/transaksi-keluar/{id}/print', [IpaKeluarController::class, 'printKeluar'])
            ->name('ipa.transaksi-keluar.print');

        // Pengaturan minimum stok IPA
        Route::get('/ipa/set-minimum-stok', [GudangStokIpaSettingController::class, 'index'])
            ->name('ipa.set-minimum-stok');

        Route::post('/ipa/set-minimum-stok', [GudangStokIpaSettingController::class, 'update'])
            ->name('ipa.set-minimum-stok.update');

        Route::get('/ipa/kartu-stok/{id_bahan}/modal', [IpaKeluarController::class, 'kartuStokModal'])
            ->name('ipa.kartu-stok.modal');

        Route::get('/stok-ipa/print', [KimiaIpaController::class, 'printStokIpa'])
            ->name('stok-ipa.print');

        Route::get('/ipa/kartu-stok/{id_bahan}/print', [KimiaIpaController::class, 'printKartuStok'])
            ->name('ipa.kartu-stok.print');

    });


/*
|--------------------------------------------------------------------------
| SIGMA - STOK OPNAME IPA
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'verified',
    'role:ipa|agus',
    'asmen.ipa'
])
    ->prefix('stok-opname-ipa')
    ->name('stok-opname-ipa.')
    ->group(function () {

        Route::get('/', [StokOpnameIpaController::class, 'index'])
            ->name('index');

        Route::get('/create', [StokOpnameIpaController::class, 'create'])
            ->name('create');

        Route::post('/store', [StokOpnameIpaController::class, 'store'])
            ->name('store');

        Route::get('/{id}', [StokOpnameIpaController::class, 'show'])
            ->name('show');

        Route::get('/{id}/print', [StokOpnameIpaController::class, 'print'])
            ->name('print');

    });


/*
|--------------------------------------------------------------------------
| SIGMA - GUDANG UTAMA
|--------------------------------------------------------------------------
|
| Hak akses:
| - gudang
| - agus
|
*/

Route::middleware(['auth', 'verified', 'role:agus|gudang'])
    ->group(function () {

        Route::get('gudang', [Gudangcontroller::class, 'index']);

        // Barang masuk
        Route::post('/gudang-masuk/add-item', [GudangMasukController::class, 'addItem']);
        Route::delete('/gudang-masuk/item/{id}', [GudangMasukController::class, 'deleteItem']);
        Route::post('/gudang-masuk/final/{id}', [GudangMasukController::class, 'finalisasi']);
        Route::get('/gudang-masuk/no-transaksi', [GudangMasukController::class, 'noTransaksi']);
        Route::delete('/gudang-masuk/cancel/{id}', [GudangMasukController::class, 'cancel']);

        // Laporan barang masuk
        Route::get('masuk', [LaporanMasukController::class, 'index']);
        Route::get('/gudang-masuk/detail/{id}', [LaporanMasukController::class, 'detail']);

        // Kartu stok gudang
        Route::get('/stok/kartu/{id}', [Gudangcontroller::class, 'kartuStok']);

        // Dashboard gudang
        Route::get('/dashboard-gudang', [DashboardGudangController::class, 'index'])
            ->name('gudang.dashboard');

        // Monitoring stok IPA
        Route::get('/monitoring-ipa/stok', [MonitoringIpaController::class, 'index'])
            ->name('monitoring-ipa.stok');

    });


/*
|--------------------------------------------------------------------------
| PROFIL USER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->group(function () {

        Route::put('/profil/password', [ProfilController::class, 'updatePassword'])
            ->name('profil.password.update');

    });


/*
|--------------------------------------------------------------------------
| AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
|
| Login SIGMA dan EVKIN didefinisikan di auth.php.
|
*/

require __DIR__ . '/auth.php';
