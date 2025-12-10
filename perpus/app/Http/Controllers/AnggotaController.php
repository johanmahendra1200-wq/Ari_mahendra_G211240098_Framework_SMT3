<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota_m;

class AnggotaController extends Controller
{
    public function index(Anggota_m $anggota)
    {
        $data = [
            'query' => $anggota->paginate(5),
        ];
        return view('anggota.list', $data);
    }

    public function add_new()
    {
        $data = [
            'is_update' => 0,
        ];
        return view('anggota.add', $data);
    }

    public function save(Anggota_m $anggota, Request $request)
    {
        $nim = trim($request->input('nim'));
        $nama = trim($request->input('nama'));
        $progdi = trim($request->input('progdi'));
        $is_update = $request->input('is_update');

        // Validasi: field tidak boleh kosong (termasuk hanya spasi)
        if (empty($nim) || empty($nama) || empty($progdi)) {
            return redirect('anggota/add')->with('error', 'Harap isi semua field! NIM, Nama, dan Progdi tidak boleh kosong.');
        }

        $data['nim'] = $nim;
        $data['nama'] = $nama;
        $data['progdi'] = $progdi;

        if ($is_update == 0) {
            if ($anggota->insert_record($data)) {
                return redirect('anggota');
            }
        } else {
            $id = $request->input('id');
            if ($anggota->update_by_id($data, $id)) {
                return redirect('anggota');
            }
        }
        return redirect('anggota');
    }

    public function edit($id, Anggota_m $anggota)
    {
        $data = [
            'query' => $anggota->get_records($id)->first(),
            'is_update' => 1,
        ];
        return view('anggota.edit', $data);
    }

    public function delete($id, Anggota_m $anggota)
    {
        if ($anggota->delete_by_id($id)) {
            return redirect('anggota');
        }
        return redirect('anggota');
    }
}
