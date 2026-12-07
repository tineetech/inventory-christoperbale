<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RoleController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\HakAksesController;
use App\Http\Controllers\RoleHakAksesController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\DropshipperController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\HppRiwayatController;
use App\Http\Controllers\StokBarangController;
use App\Http\Controllers\StokMovementController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\AdjustStokController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HitungStokController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReturPenjualanController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\DiscountController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\UserVoucherController;
use App\Http\Controllers\ChatbotFaqController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\PengaturanWebController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'loginView'])->name('login.view');
Route::post('/login', [AuthController::class, 'loginAction'])->name('login.action');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth.pengguna'])->group(function () {

    Route::get('/', function () {
        if (Auth::guard('pengguna')->check()) {
            return redirect('/dashboard');
        }
        return redirect('/login');
    });

    Route::get('/profile/edit', [ProfileController::class,'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class,'update'])->name('profile.update');

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD PAGE
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard.index')
        ->middleware('permission:lihat,dashboard');


    /*
    |--------------------------------------------------------------------------
    | ROLE
    |--------------------------------------------------------------------------
    */
    Route::get('/role', [RoleController::class, 'index'])
        ->middleware('permission:lihat,role');

    Route::get('/role/create', [RoleController::class, 'create'])
        ->middleware('permission:tambah,role');

    Route::post('/role/store', [RoleController::class, 'store'])
        ->middleware('permission:tambah,role')
        ->name('role.store');

    Route::get('/role/edit/{id}', [RoleController::class, 'edit'])
        ->middleware('permission:edit,role');

    Route::post('/role/update/{id}', [RoleController::class, 'update'])
        ->middleware('permission:edit,role');

    Route::delete('/role/delete/{id}', [RoleController::class, 'destroy'])
        ->middleware('permission:hapus,role')
        ->name('role.destroy');


    /*
    |--------------------------------------------------------------------------
    | PENGGUNA
    |--------------------------------------------------------------------------
    */
    Route::get('/pengguna', [PenggunaController::class, 'index'])
        ->name('pengguna.index')
        ->middleware('permission:lihat,pengguna');

    Route::get('/pengguna/create', [PenggunaController::class, 'create'])
        ->name('pengguna.create')
        ->middleware('permission:tambah,pengguna');

    Route::post('/pengguna/store', [PenggunaController::class, 'store'])
        ->name('pengguna.store')
        ->middleware('permission:tambah,pengguna');

    Route::get('/pengguna/edit/{id}', [PenggunaController::class, 'edit'])
        ->name('pengguna.edit')
        ->middleware('permission:edit,pengguna');

    Route::post('/pengguna/update/{id}', [PenggunaController::class, 'update'])
        ->name('pengguna.update')
        ->middleware('permission:edit,pengguna');

    Route::delete('/pengguna/delete/{id}', [PenggunaController::class, 'destroy'])
        ->name('pengguna.destroy')
        ->middleware('permission:hapus,pengguna');


    /*
    |--------------------------------------------------------------------------
    | HAK AKSES
    |--------------------------------------------------------------------------
    */
    Route::get('/hak-akses', [HakAksesController::class, 'index'])
        ->name('hak_akses.index')
        ->middleware('permission:lihat,hak_akses');

    Route::get('/hak-akses/create', [HakAksesController::class, 'create'])
        ->name('hak_akses.create')
        ->middleware('permission:tambah,hak_akses');

    Route::post('/hak-akses/store', [HakAksesController::class, 'store'])
        ->name('hak_akses.store')
        ->middleware('permission:tambah,hak_akses');

    Route::get('/hak-akses/edit/{id}', [HakAksesController::class, 'edit'])
        ->name('hak_akses.edit')
        ->middleware('permission:edit,hak_akses');

    Route::put('/hak-akses/update/{id}', [HakAksesController::class, 'update'])
        ->name('hak_akses.update')
        ->middleware('permission:edit,hak_akses');

    Route::delete('/hak-akses/delete/{id}', [HakAksesController::class, 'destroy'])
        ->name('hak_akses.destroy')
        ->middleware('permission:hapus,hak_akses');


    /*
    |--------------------------------------------------------------------------
    | ROLE HAK AKSES
    |--------------------------------------------------------------------------
    */
    Route::get('/role-hak-akses', [RoleHakAksesController::class, 'index'])
        ->name('role_hak_akses.index')
        ->middleware('permission:lihat,role_hak_akses');

    Route::put('/role-hak-akses/{role}', [RoleHakAksesController::class, 'update'])
        ->name('role_hak_akses.update')
        ->middleware('permission:edit,role_hak_akses');


    /*
    |--------------------------------------------------------------------------
    | SATUAN
    |--------------------------------------------------------------------------
    */
    Route::get('/master/satuan', [SatuanController::class, 'index'])
        ->name('satuan.index')
        ->middleware('permission:lihat,satuan');

    Route::get('/master/satuan/create', [SatuanController::class, 'create'])
        ->name('satuan.create')
        ->middleware('permission:tambah,satuan');

    Route::post('/master/satuan/store', [SatuanController::class, 'store'])
        ->name('satuan.store')
        ->middleware('permission:tambah,satuan');

    Route::get('/master/satuan/edit/{id}', [SatuanController::class, 'edit'])
        ->name('satuan.edit')
        ->middleware('permission:edit,satuan');

    Route::put('/master/satuan/update/{id}', [SatuanController::class, 'update'])
        ->name('satuan.update')
        ->middleware('permission:edit,satuan');

    Route::delete('/master/satuan/delete/{id}', [SatuanController::class, 'destroy'])
        ->name('satuan.destroy')
        ->middleware('permission:hapus,satuan');


    /*
    |--------------------------------------------------------------------------
    | SUPPLIER
    |--------------------------------------------------------------------------
    */
    Route::get('/master/supplier', [SupplierController::class, 'index'])
        ->name('supplier.index')
        ->middleware('permission:lihat,supplier');

    Route::get('/master/supplier/create', [SupplierController::class, 'create'])
        ->name('supplier.create')
        ->middleware('permission:tambah,supplier');

    Route::post('/master/supplier/store', [SupplierController::class, 'store'])
        ->name('supplier.store')
        ->middleware('permission:tambah,supplier');

    Route::get('/master/supplier/edit/{id}', [SupplierController::class, 'edit'])
        ->name('supplier.edit')
        ->middleware('permission:edit,supplier');

    Route::put('/master/supplier/update/{id}', [SupplierController::class, 'update'])
        ->name('supplier.update')
        ->middleware('permission:edit,supplier');

    Route::delete('/master/supplier/delete/{id}', [SupplierController::class, 'destroy'])
        ->name('supplier.destroy')
        ->middleware('permission:hapus,supplier');


    /*
    |--------------------------------------------------------------------------
    | DROPSHIPPER
    |--------------------------------------------------------------------------
    */
    Route::get('/master/dropshipper', [DropshipperController::class, 'index'])
        ->name('dropshipper.index')
        ->middleware('permission:lihat,dropshipper');

    Route::get('/master/dropshipper/create', [DropshipperController::class, 'create'])
        ->name('dropshipper.create')
        ->middleware('permission:tambah,dropshipper');

    Route::post('/master/dropshipper/store', [DropshipperController::class, 'store'])
        ->name('dropshipper.store')
        ->middleware('permission:tambah,dropshipper');

    Route::get('/master/dropshipper/edit/{id}', [DropshipperController::class, 'edit'])
        ->name('dropshipper.edit')
        ->middleware('permission:edit,dropshipper');

    Route::put('/master/dropshipper/update/{id}', [DropshipperController::class, 'update'])
        ->name('dropshipper.update')
        ->middleware('permission:edit,dropshipper');

    Route::delete('/master/dropshipper/delete/{id}', [DropshipperController::class, 'destroy'])
        ->name('dropshipper.destroy')
        ->middleware('permission:hapus,dropshipper');


    /*
    |--------------------------------------------------------------------------
    | BRAND
    |--------------------------------------------------------------------------
    */
    Route::get('/master/brand', [BrandController::class, 'index'])
        ->name('brand.index')
        ->middleware('permission:lihat,barang');
    Route::get('/master/brand/create', [BrandController::class, 'create'])
        ->name('brand.create')
        ->middleware('permission:tambah,barang');
    Route::post('/master/brand/store', [BrandController::class, 'store'])
        ->name('brand.store')
        ->middleware('permission:tambah,barang');
    Route::get('/master/brand/edit/{id}', [BrandController::class, 'edit'])
        ->name('brand.edit')
        ->middleware('permission:edit,barang');
    Route::put('/master/brand/update/{id}', [BrandController::class, 'update'])
        ->name('brand.update')
        ->middleware('permission:edit,barang');
    Route::delete('/master/brand/delete/{id}', [BrandController::class, 'destroy'])
        ->name('brand.destroy')
        ->middleware('permission:hapus,barang');

    /*
    |--------------------------------------------------------------------------
    | BARANG
    |--------------------------------------------------------------------------
    */
    Route::get('/master/barang', [BarangController::class, 'index'])
        ->name('barang.index')
        ->middleware('permission:lihat,barang');

    Route::get('/master/barang/create', [BarangController::class, 'create'])
        ->name('barang.create')
        ->middleware('permission:tambah,barang');

    Route::post('/master/barang/store', [BarangController::class, 'store'])
        ->name('barang.store')
        ->middleware('permission:tambah,barang');

    Route::get('/master/barang/edit/{id}', [BarangController::class, 'edit'])
        ->name('barang.edit')
        ->middleware('permission:edit,barang');

    Route::put('/master/barang/update/{id}', [BarangController::class, 'update'])
        ->name('barang.update')
        ->middleware('permission:edit,barang');

    Route::delete('/master/barang/delete/{id}', [BarangController::class, 'destroy'])
        ->name('barang.destroy')
        ->middleware('permission:hapus,barang');
    Route::post('/master/barang/bulk-delete', [BarangController::class, 'bulkDelete'])->name('barang.bulk-delete');

    Route::get('/barang/{id}/barcode/download', [BarangController::class, 'downloadBarcode'])
        ->name('barang.barcode.download')
        ->middleware('permission:lihat,barang');
    
    Route::post('/master/barang/bulk-update-hpp', [BarangController::class, 'bulkUpdateHpp'])
        ->name('barang.bulk-update-hpp')
        ->middleware('permission:edit,barang');

    Route::post('/master/barang/hpp-prefill', [BarangController::class, 'hppPrefill'])
        ->name('barang.hpp-prefill')
        ->middleware('permission:edit,barang');

    Route::post('/master/barang/bulk-update-harga-reseller', [BarangController::class, 'bulkUpdateHargaReseller'])
        ->name('barang.bulk-update-harga-reseller');
    Route::post('/master/barang/bulk-update-stok-minimum', [BarangController::class, 'bulkUpdateStokMinimum'])
        ->name('barang.bulk-update-stok-minimum')
        ->middleware('permission:edit,barang');
    Route::post('/master/barang/bulk-kelompokan-produk', [BarangController::class, 'bulkKelompokanProduk'])
        ->name('barang.bulk-kelompokan-produk');

    Route::get('/master/hpp-riwayat', [HppRiwayatController::class, 'index'])
        ->name('hpp-riwayat.index')
        ->middleware('permission:lihat,barang');


    /*
    |--------------------------------------------------------------------------
    | PRODUK
    |--------------------------------------------------------------------------
    */
    Route::get('/master/produk', [ProdukController::class, 'index'])
        ->name('produk.index')
        ->middleware('permission:lihat,barang');
    Route::get('/master/produk/create', [ProdukController::class, 'create'])
        ->name('produk.create')
        ->middleware('permission:tambah,barang');
    Route::post('/master/produk/store', [ProdukController::class, 'store'])
        ->name('produk.store')
        ->middleware('permission:tambah,barang');
    Route::get('/master/produk/edit/{id}', [ProdukController::class, 'edit'])
        ->name('produk.edit')
        ->middleware('permission:edit,barang');
    Route::put('/master/produk/update/{id}', [ProdukController::class, 'update'])
        ->name('produk.update')
        ->middleware('permission:edit,barang');
    Route::delete('/master/produk/delete/{id}', [ProdukController::class, 'destroy'])
        ->name('produk.destroy')
        ->middleware('permission:hapus,barang');

    /*
    |--------------------------------------------------------------------------
    | PRODUK VARIAN
    |--------------------------------------------------------------------------
    */
    Route::get('/master/produk-varian', [ProdukController::class, 'varian'])
        ->name('produk_varian.index')
        ->middleware('permission:lihat,barang');

    /*
    |--------------------------------------------------------------------------
    | PRODUK FOTO
    |--------------------------------------------------------------------------
    */
    Route::get('/master/produk-foto', [ProdukController::class, 'foto'])
        ->name('produk_foto.index')
        ->middleware('permission:lihat,barang');


    /*
    |--------------------------------------------------------------------------
    | DISCOUNT
    |--------------------------------------------------------------------------
    */
    Route::get('/master/discount', [DiscountController::class, 'index'])
        ->name('discount.index')
        ->middleware('permission:lihat,barang');
    Route::get('/master/discount/create', [DiscountController::class, 'create'])
        ->name('discount.create')
        ->middleware('permission:tambah,barang');
    Route::post('/master/discount/store', [DiscountController::class, 'store'])
        ->name('discount.store')
        ->middleware('permission:tambah,barang');
    Route::get('/master/discount/edit/{id}', [DiscountController::class, 'edit'])
        ->name('discount.edit')
        ->middleware('permission:edit,barang');
    Route::put('/master/discount/update/{id}', [DiscountController::class, 'update'])
        ->name('discount.update')
        ->middleware('permission:edit,barang');
    Route::delete('/master/discount/delete/{id}', [DiscountController::class, 'destroy'])
        ->name('discount.destroy')
        ->middleware('permission:hapus,barang');


    /*
    |--------------------------------------------------------------------------
    | VOUCHER
    |--------------------------------------------------------------------------
    */
    Route::get('/master/voucher', [VoucherController::class, 'index'])
        ->name('voucher.index')
        ->middleware('permission:lihat,barang');
    Route::get('/master/voucher/create', [VoucherController::class, 'create'])
        ->name('voucher.create')
        ->middleware('permission:tambah,barang');
    Route::post('/master/voucher/store', [VoucherController::class, 'store'])
        ->name('voucher.store')
        ->middleware('permission:tambah,barang');
    Route::get('/master/voucher/edit/{id}', [VoucherController::class, 'edit'])
        ->name('voucher.edit')
        ->middleware('permission:edit,barang');
    Route::put('/master/voucher/update/{id}', [VoucherController::class, 'update'])
        ->name('voucher.update')
        ->middleware('permission:edit,barang');
    Route::delete('/master/voucher/delete/{id}', [VoucherController::class, 'destroy'])
        ->name('voucher.destroy')
        ->middleware('permission:hapus,barang');


    /*
    |--------------------------------------------------------------------------
    | USER VOUCHER
    |--------------------------------------------------------------------------
    */
    Route::get('/master/user-voucher', [UserVoucherController::class, 'index'])
        ->name('user_voucher.index')
        ->middleware('permission:lihat,barang');
    Route::get('/master/user-voucher/users', [UserVoucherController::class, 'users'])
        ->name('user_voucher.users');
    Route::get('/master/user-voucher/create', [UserVoucherController::class, 'create'])
        ->name('user_voucher.create')
        ->middleware('permission:tambah,barang');
    Route::post('/master/user-voucher/store', [UserVoucherController::class, 'store'])
        ->name('user_voucher.store')
        ->middleware('permission:tambah,barang');
    Route::delete('/master/user-voucher/delete/{id}', [UserVoucherController::class, 'destroy'])
        ->name('user_voucher.destroy')
        ->middleware('permission:hapus,barang');
    Route::get('/master/user-voucher/edit/{id}', [UserVoucherController::class, 'edit'])
        ->name('user_voucher.edit')
        ->middleware('permission:edit,barang');
    Route::put('/master/user-voucher/update/{id}', [UserVoucherController::class, 'update'])
        ->name('user_voucher.update')
        ->middleware('permission:edit,barang');


    /*
    |--------------------------------------------------------------------------
    | CHATBOT FAQ
    |--------------------------------------------------------------------------
    */
    Route::get('/master/chatbot-faq', [ChatbotFaqController::class, 'index'])
        ->name('chatbot_faq.index')
        ->middleware('permission:lihat,barang');
    Route::get('/master/chatbot-faq/create', [ChatbotFaqController::class, 'create'])
        ->name('chatbot_faq.create')
        ->middleware('permission:tambah,barang');
    Route::post('/master/chatbot-faq/store', [ChatbotFaqController::class, 'store'])
        ->name('chatbot_faq.store')
        ->middleware('permission:tambah,barang');
    Route::get('/master/chatbot-faq/edit/{id}', [ChatbotFaqController::class, 'edit'])
        ->name('chatbot_faq.edit')
        ->middleware('permission:edit,barang');
    Route::put('/master/chatbot-faq/update/{id}', [ChatbotFaqController::class, 'update'])
        ->name('chatbot_faq.update')
        ->middleware('permission:edit,barang');
    Route::delete('/master/chatbot-faq/delete/{id}', [ChatbotFaqController::class, 'destroy'])
        ->name('chatbot_faq.destroy')
        ->middleware('permission:hapus,barang');
    Route::post('/master/chatbot-faq/sync/{id}', [ChatbotFaqController::class, 'sync'])
        ->name('chatbot_faq.sync')
        ->middleware('permission:edit,barang');


    /*
    |--------------------------------------------------------------------------
    | KELOLA BANNER
    |--------------------------------------------------------------------------
    */
    Route::get('/master/banner', [BannerController::class, 'index'])
        ->name('banner.index')
        ->middleware('permission:lihat,barang');
    Route::get('/master/banner/create', [BannerController::class, 'create'])
        ->name('banner.create')
        ->middleware('permission:tambah,barang');
    Route::post('/master/banner/store', [BannerController::class, 'store'])
        ->name('banner.store')
        ->middleware('permission:tambah,barang');
    Route::get('/master/banner/edit/{id}', [BannerController::class, 'edit'])
        ->name('banner.edit')
        ->middleware('permission:edit,barang');
    Route::put('/master/banner/update/{id}', [BannerController::class, 'update'])
        ->name('banner.update')
        ->middleware('permission:edit,barang');
    Route::delete('/master/banner/delete/{id}', [BannerController::class, 'destroy'])
        ->name('banner.destroy')
        ->middleware('permission:hapus,barang');


    /*
    |--------------------------------------------------------------------------
    | STOK BARANG
    |--------------------------------------------------------------------------
    */
    Route::get('/stok-barang', [StokBarangController::class, 'index'])
        ->middleware('permission:lihat,manajemen_stok');

    Route::get('/stok-barang/create', [StokBarangController::class, 'create'])
        ->middleware('permission:tambah,manajemen_stok');

    Route::post('/stok-barang/store', [StokBarangController::class, 'store'])
        ->middleware('permission:tambah,manajemen_stok');

    Route::get('/stok-barang/edit/{id}', [StokBarangController::class, 'edit'])
        ->middleware('permission:edit,manajemen_stok');

    Route::post('/stok-barang/update/{id}', [StokBarangController::class, 'update'])
        ->middleware('permission:edit,manajemen_stok');

    Route::get('/stok-barang/delete/{id}', [StokBarangController::class, 'destroy'])
        ->middleware('permission:edit,manajemen_stok');


    /*
    |--------------------------------------------------------------------------
    | STOK MOVEMENT
    |--------------------------------------------------------------------------
    */
    Route::get('/stok-movement', [StokMovementController::class, 'index'])
        ->middleware('permission:lihat,manajemen_stok');

    Route::get('/stok-movement/create', [StokMovementController::class, 'create'])
        ->middleware('permission:tambah,manajemen_stok');

    Route::post('/stok-movement/store', [StokMovementController::class, 'store'])
        ->middleware('permission:tambah,manajemen_stok');

    Route::get('/stok-movement/edit/{id}', [StokMovementController::class, 'edit'])
        ->middleware('permission:edit,manajemen_stok');

    Route::post('/stok-movement/update/{id}', [StokMovementController::class, 'update'])
        ->middleware('permission:edit,manajemen_stok');

    Route::get('/stok-movement/delete/{id}', [StokMovementController::class, 'destroy'])
        ->middleware('permission:edit,manajemen_stok');


    /*
    |--------------------------------------------------------------------------
    | PEMBELIAN
    |--------------------------------------------------------------------------
    */
    Route::get('/transaksi/pembelian', [PembelianController::class, 'index'])
        ->name('pembelian.index')
        ->middleware('permission:lihat,pembelian');

    Route::get('/transaksi/pembelian/create', [PembelianController::class, 'create'])
        ->name('pembelian.create')
        ->middleware('permission:buat,pembelian');

    Route::get('/transaksi/pembelian/create-cepat', [PembelianController::class, 'create'])
        ->name('pembelian.create-cepat')
        ->middleware('permission:buat,pembelian');

    Route::post('/transaksi/pembelian/store', [PembelianController::class, 'store'])
        ->name('pembelian.store')
        ->middleware('permission:buat,pembelian');

    Route::get('/transaksi/pembelian/edit/{id}', [PembelianController::class, 'edit'])
        ->name('pembelian.edit')
        ->middleware('permission:buat,pembelian');

    Route::post('/transaksi/pembelian/update/{id}', [PembelianController::class, 'update'])
        ->name('pembelian.update')
        ->middleware('permission:buat,pembelian');

    Route::delete('/transaksi/pembelian/delete/{id}', [PembelianController::class, 'destroy'])
        ->name('pembelian.destroy')
        ->middleware('permission:hapus,pembelian');
        
    Route::post('/transaksi/pembelian/bulk-delete', [PembelianController::class, 'bulkDelete'])->name('pembelian.bulk-delete');


    /*
    |--------------------------------------------------------------------------
    | PENJUALAN
    |--------------------------------------------------------------------------
    */
    Route::get('/transaksi/penjualan', [PenjualanController::class, 'index'])
        ->name('penjualan.index')
        ->middleware('permission:lihat,penjualan');

    Route::get('/transaksi/penjualan/analisa-stok', [PenjualanController::class, 'analisaStok'])
        ->name('penjualan.analisa')
        ->middleware('permission:lihat,penjualan');

    Route::get('/transaksi/penjualan/draft', [PenjualanController::class, 'draft'])
        ->name('penjualan.draft')
        ->middleware('permission:lihat,penjualan');

    Route::get('/transaksi/penjualan/web', [PenjualanController::class, 'webIndex'])
        ->name('penjualan.web')
        ->middleware('permission:lihat,penjualan');

    Route::get('/transaksi/pembayaran', [PembayaranController::class, 'index'])
        ->name('pembayaran.index')
        ->middleware('permission:lihat,penjualan');

    /*
    |--------------------------------------------------------------------------
    | NOTIFIKASI (bell header)
    |--------------------------------------------------------------------------
    */
    Route::get('/notifikasi/data', [NotifikasiController::class, 'data'])
        ->name('notifikasi.data');

    Route::post('/notifikasi/read', [NotifikasiController::class, 'markRead'])
        ->name('notifikasi.read');

    Route::get('/konfigurasi/notifikasi', [NotifikasiController::class, 'index'])
        ->name('notifikasi.index')
        ->middleware('permission:lihat,pengaturan_web');

    Route::post('/transaksi/penjualan/draft/release/preview', [PenjualanController::class, 'draftReleasePreview'])
        ->name('penjualan.draft.release-preview')
        ->middleware('permission:buat,penjualan');

    Route::post('/transaksi/penjualan/draft/release/process', [PenjualanController::class, 'draftReleaseProcess'])
        ->name('penjualan.draft.release-process')
        ->middleware('permission:buat,penjualan');

    Route::get('/transaksi/penjualan/create', [PenjualanController::class, 'create'])
        ->name('penjualan.create')
        ->middleware('permission:buat,penjualan');

    Route::post('/transaksi/penjualan/store', [PenjualanController::class, 'store'])
        ->name('penjualan.store')
        ->middleware('permission:buat,penjualan');

    Route::get('/transaksi/penjualan/edit/{id}', [PenjualanController::class, 'edit'])
        ->name('penjualan.edit')
        ->middleware('permission:buat,penjualan');

    Route::post('/transaksi/penjualan/update/{id}', [PenjualanController::class, 'update'])
        ->name('penjualan.update')
        ->middleware('permission:buat,penjualan');

    Route::delete('/transaksi/penjualan/delete/{id}', [PenjualanController::class, 'destroy'])
        ->name('penjualan.destroy')
        ->middleware('permission:hapus,penjualan');

    Route::get('/transaksi/penjualan/multiple/create', [PenjualanController::class, 'createMultiple'])
        ->name('penjualan.create.multiple')
        ->middleware('permission:buat,penjualan');

    Route::post('/transaksi/penjualan/multiple/store', [PenjualanController::class, 'storeMultiple'])
        ->name('penjualan.store.multiple')
        ->middleware('permission:buat,penjualan');

    Route::post('/transaksi/penjualan/bulk-delete', [PenjualanController::class, 'bulkDelete'])->name('penjualan.bulk-delete');

    // Route::get('/transaksi/penjualan/{id}/struk', [PenjualanController::class, 'struk'])->name('penjualan.struk');
    Route::get('/transaksi/penjualan/{id}/struk', [PenjualanController::class, 'struk'])->name('penjualan.struk');
    Route::get('/transaksi/penjualan/{id}/struk/download', [PenjualanController::class, 'strukDownload'])->name('penjualan.struk.download');
    Route::post('/transaksi/penjualan/bulk-struk-download', [PenjualanController::class, 'bulkStrukDownload'])
    ->name('penjualan.bulk.struk.download');

    Route::get('/transaksi/penjualan/retur/{id}', [ReturPenjualanController::class, 'create'])
        ->name('penjualan.retur.create');
    Route::post('/transaksi/penjualan/return/{id}', [ReturPenjualanController::class, 'store'])
        ->name('penjualan.retur.store');

    Route::post('/laporan/penjualan/list-retur/bulk-status', [ReturPenjualanController::class, 'bulkUpdateStatus'])->name('laporan.retur.bulk-status');
    Route::get('/laporan/penjualan/list-retur', [ReturPenjualanController::class, 'index'])->name('laporan.retur');
    Route::get('/laporan/penjualan/list-retur/{id}', [ReturPenjualanController::class, 'show'])->name('laporan.retur.show');
    Route::get('/laporan/penjualan/list-retur/{id}/edit',    [ReturPenjualanController::class, 'edit'])   ->name('laporan.retur.edit');
    Route::put('/laporan/penjualan/list-retur/{id}',         [ReturPenjualanController::class, 'update']) ->name('laporan.retur.update');
    Route::patch('/laporan/penjualan/list-retur/{id}/status', [ReturPenjualanController::class, 'updateStatus'])->name('laporan.retur.update-status');

    Route::delete('/laporan/penjualan/list-retur/{id}', [ReturPenjualanController::class, 'destroy'])
        ->name('laporan.retur.destroy')
        ->middleware('permission:edit,laporan_retur');

    /*
    |--------------------------------------------------------------------------
    | MANAGE STOK
    |--------------------------------------------------------------------------
    */
    Route::get('/transaksi/manage-stok', [AdjustStokController::class, 'index'])
        ->name('manage-stok.index')
        ->middleware('permission:lihat,manajemen_stok');

    Route::get('/transaksi/manage-stok/create', [AdjustStokController::class, 'create'])
        ->name('manage-stok.create')
        ->middleware('permission:tambah,manajemen_stok');

    Route::post('/transaksi/manage-stok/store', [AdjustStokController::class, 'store'])
        ->name('manage-stok.store')
        ->middleware('permission:tambah,manajemen_stok');

    Route::get('/transaksi/manage-stok/edit/{id}', [AdjustStokController::class, 'edit'])
        ->name('manage-stok.edit')
        ->middleware('permission:edit,manajemen_stok');

    Route::post('/transaksi/manage-stok/update/{id}', [AdjustStokController::class, 'update'])
        ->name('manage-stok.update')
        ->middleware('permission:edit,manajemen_stok');

    Route::get('/transaksi/manage-stok/delete/{id}', [AdjustStokController::class, 'destroy'])
        ->name('manage-stok.destroy')
        ->middleware('permission:hapus,manajemen_stok');

    /*
    |--------------------------------------------------------------------------
    | HITUNG STOK
    |--------------------------------------------------------------------------
    */
    Route::get('/transaksi/hitung-stok', [HitungStokController::class, 'index'])
        ->name('hitung-stok.index')
        ->middleware('permission:lihat,hitung_stok');

    Route::get('/transaksi/hitung-stok/create', [HitungStokController::class, 'create'])
        ->name('hitung-stok.create')
        ->middleware('permission:tambah,hitung_stok');

    Route::post('/transaksi/hitung-stok/store', [HitungStokController::class, 'store'])
        ->name('hitung-stok.store')
        ->middleware('permission:tambah,hitung_stok');

    Route::get('/transaksi/hitung-stok/edit/{id}', [HitungStokController::class, 'edit'])
        ->name('hitung-stok.edit')
        ->middleware('permission:edit,hitung_stok');

    Route::post('/transaksi/hitung-stok/update/{id}', [HitungStokController::class, 'update'])
        ->name('hitung-stok.update')
        ->middleware('permission:edit,hitung_stok');

    Route::get('/transaksi/hitung-stok/delete/{id}', [HitungStokController::class, 'destroy'])
        ->name('hitung-stok.destroy')
        ->middleware('permission:hapus,hitung_stok');

    /*
    |--------------------------------------------------------------------------
    | LAPORAN
    |--------------------------------------------------------------------------
    */
    Route::get('/laporan/pembelian', [ReportController::class, 'pembelian'])->name('laporan.pembelian');
    Route::get('/laporan/pembelian/pdf', [ReportController::class, 'pembelianPdf'])->name('laporan.pembelian.pdf');
    Route::get('/laporan/pembelian/excel', [ReportController::class, 'pembelianExcel'])->name('laporan.pembelian.excel');
    Route::get('/laporan/pembelian/print', [ReportController::class, 'pembelianPrint'])->name('laporan.pembelian.print');
    Route::get('/laporan/penjualan', [ReportController::class, 'penjualan'])->name('laporan.penjualan');
    Route::get('/laporan/penjualan/pdf', [ReportController::class, 'penjualanPdf'])->name('laporan.penjualan.pdf');
    Route::get('/laporan/penjualan/excel', [ReportController::class, 'penjualanExcel'])->name('laporan.penjualan.excel');
    Route::get('/laporan/penjualan/print', [ReportController::class, 'penjualanPrint'])->name('laporan.penjualan.print');
    Route::get('/laporan/penjualan-web', [ReportController::class, 'penjualanWeb'])->name('laporan.penjualan-web');
    Route::get('/laporan/penjualan-web/pdf', [ReportController::class, 'penjualanWebPdf'])->name('laporan.penjualan-web.pdf');
    Route::get('/laporan/penjualan-web/excel', [ReportController::class, 'penjualanWebExcel'])->name('laporan.penjualan-web.excel');
    Route::get('/laporan/penjualan-web/print', [ReportController::class, 'penjualanWebPrint'])->name('laporan.penjualan-web.print');
    Route::get('/laporan/pembayaran', [ReportController::class, 'pembayaran'])->name('laporan.pembayaran');
    Route::get('/laporan/pembayaran/pdf', [ReportController::class, 'pembayaranPdf'])->name('laporan.pembayaran.pdf');
    Route::get('/laporan/pembayaran/excel', [ReportController::class, 'pembayaranExcel'])->name('laporan.pembayaran.excel');
    Route::get('/laporan/pembayaran/print', [ReportController::class, 'pembayaranPrint'])->name('laporan.pembayaran.print');
    Route::get('/laporan/stok', [ReportController::class, 'stok'])->name('laporan.stok');
    Route::post('/laporan/stok', [ReportController::class, 'storeStokReport'])->name('laporan.stok.store');
    Route::patch('/laporan/stok/{stokReport}/confirm', [ReportController::class, 'confirmStokReport'])->name('laporan.stok.confirm');
    Route::get('/laporan/stok/pdf', [ReportController::class, 'stokPdf'])->name('laporan.stok.pdf');
    Route::get('/laporan/stok/excel', [ReportController::class, 'stokExcel'])->name('laporan.stok.excel');
    Route::get('/laporan/stok/print', [ReportController::class, 'stokPrint'])->name('laporan.stok.print');
    Route::get('/laporan/stok/input/pdf', [ReportController::class, 'stokInputPdf'])->name('laporan.stok.input.pdf');
    Route::get('/laporan/stok/input/excel', [ReportController::class, 'stokInputExcel'])->name('laporan.stok.input.excel');
    Route::get('/laporan/stok/input/print', [ReportController::class, 'stokInputPrint'])->name('laporan.stok.input.print');
    Route::get('/laporan/stok/summary/pdf', [ReportController::class, 'stokSummaryPdf'])->name('laporan.stok.summary.pdf');
    Route::get('/laporan/stok/summary/excel', [ReportController::class, 'stokSummaryExcel'])->name('laporan.stok.summary.excel');
    Route::get('/laporan/stok/summary/print', [ReportController::class, 'stokSummaryPrint'])->name('laporan.stok.summary.print');
    Route::get('/laporan/barang', [ReportController::class, 'barang'])->name('laporan.barang');
    Route::get('/laporan/barang/pdf', [ReportController::class, 'barangPdf'])->name('laporan.barang.pdf');
    Route::get('/laporan/barang/excel', [ReportController::class, 'barangExcel'])->name('laporan.barang.excel');
    Route::get('/laporan/barang/print', [ReportController::class, 'barangPrint'])->name('laporan.barang.print');
    Route::get('/laporan/stok-kritis', [ReportController::class, 'stokKritis'])->name('laporan.stok-kritis');
    Route::get('/laporan/stok-kritis/pdf', [ReportController::class, 'stokKritisPdf'])->name('laporan.stok-kritis.pdf');
    Route::get('/laporan/stok-kritis/excel', [ReportController::class, 'stokKritisExcel'])->name('laporan.stok-kritis.excel');
    Route::get('/laporan/stok-kritis/print', [ReportController::class, 'stokKritisPrint'])->name('laporan.stok-kritis.print');

    Route::patch('/transaksi/penjualan/{id}/harga-cair', [PenjualanController::class, 'updateHargaCair'])
    ->name('penjualan.update-harga-cair');

    Route::get('/transaksi/penjualan/harga-keuntungan/manual-count', [PenjualanController::class, 'countManualHargaKeuntungan'])
    ->name('penjualan.harga-keuntungan.manual-count');

    Route::patch('/transaksi/penjualan/{id}/harga-keuntungan', [PenjualanController::class, 'updateHargaKeuntungan'])
    ->name('penjualan.update-harga-keuntungan');

    Route::patch('/transaksi/penjualan/{id}/transit', [PenjualanController::class, 'updateTransit'])
    ->name('penjualan.update-transit');

    Route::post('/transaksi/penjualan/{id}/dropshipper', [PenjualanController::class, 'updateDropshipper'])
    ->name('penjualan.update-dropshipper')
    ->middleware('permission:edit,penjualan');

    Route::post('/transaksi/penjualan/web/draft/{id}/confirm-payment', [PenjualanController::class, 'confirmDraftPayment'])
    ->name('penjualan.web.confirm-payment')
    ->middleware('permission:edit,penjualan');


    /*
    |--------------------------------------------------------------------------
    | BACKUP DATABASE
    |--------------------------------------------------------------------------
    */
    Route::get('/backup-database', [BackupController::class, 'index'])
        ->name('backup.index')
        ->middleware('permission:lihat,backup_database');

    Route::post('/backup-database', [BackupController::class, 'backup'])
        ->name('backup.run')
        ->middleware('permission:buat,backup_database');

    Route::post('/reset-database', [BackupController::class, 'resetDb'])
        ->name('reset.run')
        ->middleware('permission:buat,reset_db');

    /*
    |--------------------------------------------------------------------------
    | PENGATURAN WEB
    |--------------------------------------------------------------------------
    */
    Route::get('/pengaturan-web', [PengaturanWebController::class, 'index'])
        ->name('pengaturan_web.index')
        ->middleware('permission:lihat,pengaturan_web');
    Route::get('/pengaturan-web/create', [PengaturanWebController::class, 'create'])
        ->name('pengaturan_web.create')
        ->middleware('permission:tambah,pengaturan_web');
    Route::post('/pengaturan-web/store', [PengaturanWebController::class, 'store'])
        ->name('pengaturan_web.store')
        ->middleware('permission:tambah,pengaturan_web');
    Route::put('/pengaturan-web/update', [PengaturanWebController::class, 'update'])
        ->name('pengaturan_web.update')
        ->middleware('permission:edit,pengaturan_web');
});
