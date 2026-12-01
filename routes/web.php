
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\RestoranController;

// ==========================================
// LOGIN DAN REGISTER
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

});

// ==========================================
// LOGOUT
// ==========================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ==========================================
// HALAMAN YANG WAJIB LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    // ======================================
    // DASHBOARD
    // ======================================

    Route::get('/', function () {
        return view('dashboard');
    });

    Route::get('/dashboard', function () {
        return view('dashboard');
    });

    // ======================================
    // SUPPLIER
    // ======================================

    // TAMPIL DATA SUPPLIER
    Route::get('/supplier', function (Request $request) {

        $keyword = $request->query('keyword', '');

        $suppliers = Supplier::query()
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nama_supplier', 'like', "%{$keyword}%")
                      ->orWhere('jenis_pasokan', 'like', "%{$keyword}%")
                      ->orWhere('alamat', 'like', "%{$keyword}%");
                });
            })
            ->orderByDesc('id')
            ->get();

        return view('supplier', compact('suppliers', 'keyword'));
    });

    // TAMBAH SUPPLIER
    Route::get('/tambah', function () {
        return view('tambah');
    });

    Route::post('/tambah', function (Request $request) {

        $data = $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'jenis_pasokan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:30',
        ]);

        Supplier::create($data);

        return redirect('/supplier')
            ->with('pesan', 'Data supplier berhasil ditambahkan!');
    });

    // EDIT SUPPLIER
    Route::get('/edit/{id}', function ($id) {

        $supplier = Supplier::findOrFail($id);

        return view('edit', compact('supplier'));
    });

    Route::put('/edit/{id}', function (Request $request, $id) {

        $supplier = Supplier::findOrFail($id);

        $data = $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'jenis_pasokan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:30',
        ]);

        $supplier->update($data);

        return redirect('/supplier')
            ->with('pesan', 'Data supplier berhasil diubah!');
    });

    // HAPUS SUPPLIER
    Route::delete('/hapus/{id}', function ($id) {

        $supplier = Supplier::findOrFail($id);

        $supplier->delete();

        return redirect('/supplier')
            ->with('pesan', 'Data supplier berhasil dihapus!');
    });

    // ======================================
    // PEGAWAI
    // ======================================

    Route::resource('pegawai', PegawaiController::class)
        ->except(['show']);

    // ======================================
    // MENU
    // ======================================

    // TAMPIL DAFTAR MENU
    Route::get('/menu', [MenuController::class, 'index'])
        ->name('menu.index');

    // FORM TAMBAH MENU
    Route::get('/menu/tambah', [MenuController::class, 'create'])
        ->name('menu.create');

    // SIMPAN MENU
    Route::post('/menu', [MenuController::class, 'store'])
        ->name('menu.store');

    // FORM EDIT MENU
    Route::get('/menu/{id}/edit', [MenuController::class, 'edit'])
        ->name('menu.edit');

    // UPDATE MENU
    Route::put('/menu/{id}', [MenuController::class, 'update'])
        ->name('menu.update');

    // HAPUS MENU
    Route::delete('/menu/{id}', [MenuController::class, 'destroy'])
        ->name('menu.destroy');

    // ======================================
    // MEJA & AREA
    // ======================================

    // TAMPIL DAFTAR MEJA
    Route::get('/meja', [RestoranController::class, 'index'])
        ->name('meja.index');

    // FORM TAMBAH MEJA
    Route::get('/meja/tambah', [RestoranController::class, 'tambah'])
        ->name('meja.tambah');

    // SIMPAN MEJA
    Route::post('/meja', [RestoranController::class, 'simpan'])
        ->name('meja.simpan');

    // FORM EDIT MEJA
    Route::get('/meja/{id}/edit', [RestoranController::class, 'edit'])
        ->whereNumber('id')
        ->name('meja.edit');

    // UPDATE MEJA
    Route::post('/meja/{id}', [RestoranController::class, 'update'])
        ->whereNumber('id')
        ->name('meja.update');

    // HAPUS MEJA
    Route::delete('/meja/{id}', [RestoranController::class, 'hapus'])
        ->whereNumber('id')
        ->name('meja.hapus');

    // ======================================
    // BOOKING
    // ======================================

    // TAMPIL BOOKING
    Route::get('/booking', [RestoranController::class, 'booking'])
        ->name('booking.index');

    // SIMPAN BOOKING
    Route::post('/booking', [RestoranController::class, 'simpanBooking'])
        ->name('booking.store');

    // BATALKAN BOOKING
    Route::post('/booking/batal', [RestoranController::class, 'batalBooking'])
        ->name('booking.batal');

});
