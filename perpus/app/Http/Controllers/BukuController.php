<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku_m;

class BukuController extends Controller
{
    var $data;

    public function __construct()
    {
        $this->data['opt_kategori'] = [
            '' => '-Pilih salah satu -',
            'novel' => 'Novel',
            'komik' => 'Komik',
            'kamus' => 'Kamus',
            'program' => 'Pemrograman'
        ];
    }

    public function index(Buku_m $buku)
    {
        $data = [
            'query' => $buku->paginate(5),
            'optkategori' => $this->data['opt_kategori']
        ];
        return view('buku.list', $data);
    }

    public function add_new()
    {
        $data = [
            'is_update' => 0,
            'optkategori' => $this->data['opt_kategori']
        ];
        return view('buku.add', $data);
    }

    public function save(Buku_m $buku, Request $request)
    {
        $judul = trim($request->input('Judul'));
        $pengarang = trim($request->input('Pengarang'));
        $kategori = $request->input('kategori');
        $is_update = $request->input('is_update');

        // Validasi: field tidak boleh kosong (termasuk hanya spasi)
        if (empty($judul) || empty($pengarang) || empty($kategori)) {
            return redirect('buku/add')->with('error', 'Harap isi semua field! Judul, Pengarang, dan Kategori tidak boleh kosong.');
        }

        $data['Judul'] = $judul;
        $data['Pengarang'] = $pengarang;
        $data['Kategori'] = $kategori;

        if ($is_update == 0) {
            if ($buku->insert_record($data)) {
                return redirect('buku');
            }
        } else {
            $id = $request->input('id');
            if ($buku->update_by_id($data, $id)) {
                return redirect('buku');
            }
        }
        return redirect('buku');
    }

    public function edit($id, Buku_m $buku)
    {
        $data = [
            'query' => $buku->get_records($id)->first(),
            'is_update' => 1,
            'optkategori' => $this->data['opt_kategori']
        ];
        return view('buku.edit', $data);
    }

    public function delete($id, Buku_m $buku)
    {
        if ($buku->delete_by_id($id)) {
            return redirect('buku');
        }
        return redirect('buku');
    }
}
