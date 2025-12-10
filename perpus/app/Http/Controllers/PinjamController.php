<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pinjam_m;
use App\Models\Anggota_m;
use App\Models\Buku_m;

class PinjamController extends Controller
{
    public function index(Pinjam_m $pinjam)
    {
        $data = [
            'query' => $pinjam->paginate_with_join(5),
        ];
        return view('pinjam.list', $data);
    }

    public function add_new(Anggota_m $anggota, Buku_m $buku)
    {
        $data = [
            'optAnggota' => $anggota->opt_Anggota(),
            'optBuku' => $buku->opt_Buku(),
            'is_update' => 0,
        ];
        return view('pinjam.add', $data);
    }

    public function save(Pinjam_m $pinjam, Request $request)
    {
        $id_anggota = $request->input('ID_Anggota');
        $id_buku = $request->input('ID_Buku');
        $tgl_pinjam = $request->input('tgl_pinjam');
        $tgl_kembali = $request->input('tgl_kembali');
        $is_update = $request->input('is_update');

        // Validasi: field tidak boleh kosong
        if (empty($id_anggota) || empty($id_buku) || empty($tgl_pinjam) || empty($tgl_kembali)) {
            return redirect('pinjam/add')->with('error', 'Harap isi semua field! Anggota, Buku, Tanggal Pinjam, dan Tanggal Kembali tidak boleh kosong.');
        }

        // Validasi: tgl_kembali harus > tgl_pinjam (tidak boleh sama hari)
        if (strtotime($tgl_kembali) <= strtotime($tgl_pinjam)) {
            return redirect('pinjam/add')->with('error', 'Tanggal kembali harus lebih besar dari tanggal pinjam (tidak boleh sama hari)!');
        }

        $data['ID_Anggota'] = $id_anggota;
        $data['ID_Buku'] = $id_buku;
        $data['tgl_pinjam'] = $tgl_pinjam;
        $data['tgl_kembali'] = $tgl_kembali;

        if ($is_update == 0) {
            if ($pinjam->insert_record($data)) {
                return redirect('pinjam');
            }
        } else {
            $id = $request->input('id');
            if ($pinjam->update_by_id($data, $id)) {
                return redirect('pinjam');
            }
        }
        return redirect('pinjam');
    }

    public function edit($id, Pinjam_m $pinjam, Anggota_m $anggota, Buku_m $buku)
    {
        $data = [
            'query' => $pinjam->get_records($id)->first(),
            'optAnggota' => $anggota->opt_Anggota(),
            'optBuku' => $buku->opt_Buku(),
            'is_update' => 1,
        ];
        return view('pinjam.edit', $data);
    }

    public function delete($id, Pinjam_m $pinjam)
    {
        if ($pinjam->delete_by_id($id)) {
            return redirect('pinjam');
        }
        return redirect('pinjam');
    }
}
