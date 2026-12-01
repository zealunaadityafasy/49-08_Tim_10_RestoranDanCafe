<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MenuController extends Controller
{
    // MENAMPILKAN DAFTAR MENU
    public function index()
    {
        $menu = Menu::orderBy('id')->get()->groupBy('kategori');

        $data = [
            'Main Course' => $menu->get('Main Course', collect()),
            'Dessert'     => $menu->get('Dessert', collect()),
            'Drink'       => $menu->get('Drink', collect()),
        ];

        return view('menu.index', compact('data'));
    }

    // FORM TAMBAH MENU
    public function create()
    {
        return view('menu.tambah');
    }

    // MENYIMPAN MENU BARU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'      => 'required|string|max:100',
            'harga'     => 'required|integer|min:0',
            'kategori'  => 'required|in:Main Course,Dessert,Drink',
            'halal'     => 'required|in:Halal,Non Halal',
            'deskripsi' => 'nullable|string',
            'alergen'   => 'nullable|string|max:100',
            'foto'      => 'nullable|image|max:2048',
    
        ]);

        $namaFoto = null;

        if ($request->hasFile('foto')) {
            $folder = public_path('uploads');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0755, true);
            }

            $file = $request->file('foto');
            $namaFoto = time() . '_' . preg_replace(
                '/[^A-Za-z0-9._-]/',
                '',
                $file->getClientOriginalName()
            );

            $file->move($folder, $namaFoto);
        }

        $menu = new Menu();
        $menu->nama = $validated['nama'];
        $menu->harga = $validated['harga'];
        $menu->kategori = $validated['kategori'];
        $menu->halal = $validated['halal'];
        $menu->deskripsi = $validated['deskripsi'] ?? '';
        $menu->alergen = $validated['alergen'] ?? '';
        $menu->foto = $namaFoto;
        $menu->save();

        return redirect()->route('menu.index')
            ->with('sukses', 'Menu berhasil ditambahkan.');
    }

    // FORM EDIT MENU
    public function edit($id)
    {
        $menu = Menu::findOrFail($id);

        return view('menu.edit', compact('menu'));
    }

    // MEMPERBARUI MENU
    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $validated = $request->validate([
            'nama'      => 'required|string|max:100',
            'harga'     => 'required|integer|min:0',
            'kategori'  => 'required|in:Main Course,Dessert,Drink',
            'halal'     => 'required|in:Halal,Non Halal',
            'deskripsi' => 'nullable|string',
            'alergen'   => 'nullable|string|max:100',
            'foto'      => 'nullable|image|max:2048',
        ], [
            'nama.required' => 'Nama menu wajib diisi.',
            'nama.max' => 'Nama menu maksimal 100 karakter.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.integer' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga tidak boleh kurang dari 0.',
            'kategori.required' => 'Kategori menu wajib dipilih.',
            'kategori.in' => 'Kategori menu tidak valid.',
            'halal.required' => 'Status halal wajib dipilih.',
            'halal.in' => 'Status halal tidak valid.',
            'foto.image' => 'File yang diunggah harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('foto')) {
            $folder = public_path('uploads');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0755, true);
            }

            if ($menu->foto && File::exists($folder . '/' . $menu->foto)) {
                File::delete($folder . '/' . $menu->foto);
            }

            $file = $request->file('foto');
            $namaFoto = time() . '_' . preg_replace(
                '/[^A-Za-z0-9._-]/',
                '',
                $file->getClientOriginalName()
            );

            $file->move($folder, $namaFoto);
            $menu->foto = $namaFoto;
        }

        $menu->nama = $validated['nama'];
        $menu->harga = $validated['harga'];
        $menu->kategori = $validated['kategori'];
        $menu->halal = $validated['halal'];
        $menu->deskripsi = $validated['deskripsi'] ?? '';
        $menu->alergen = $validated['alergen'] ?? '';
        $menu->save();

        return redirect()->route('menu.index')
            ->with('sukses', 'Menu berhasil diperbarui.');
    }

    // MENGHAPUS MENU
    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);

        if ($menu->foto) {
            $pathFoto = public_path('uploads/' . $menu->foto);

            if (File::exists($pathFoto)) {
                File::delete($pathFoto);
            }
        }

        $menu->delete();

        return redirect()->route('menu.index')
            ->with('sukses', 'Menu berhasil dihapus.');
    }
}
