<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pinjam_m extends Model
{
    use HasFactory;

    protected $table = 'pinjam';
    protected $primaryKey = 'ID_Pinjaman';
    public $timestamps = false;

    protected $fillable = [
        'ID_Anggota',
        'ID_Buku',
        'tgl_pinjam',
        'tgl_kembali'
    ];

    public function insert_record($data)
    {
        $result = self::insert($data);
        return $result;
    }

    public function get_records($criteria = '')
    {
        $result = self::select('*')
            ->when($criteria, function ($query, $criteria) {
                return $query->where('ID_Pinjaman', $criteria);
            })
            ->get();
        return $result;
    }

    public function get_records_with_join()
    {
        $result = self::select('pinjam.*', 'mst_anggota.nim', 'mst_anggota.nama', 'mst_buku.Judul', 'mst_buku.Pengarang')
            ->leftJoin('mst_anggota', 'pinjam.ID_Anggota', '=', 'mst_anggota.ID_Anggota')
            ->leftJoin('mst_buku', 'pinjam.ID_Buku', '=', 'mst_buku.ID_Buku')
            ->get();
        return $result;
    }

    public function paginate($perPage = 5)
    {
        return self::select('*')->paginate($perPage);
    }

    public function paginate_with_join($perPage = 5)
    {
        return self::select('pinjam.*', 'mst_anggota.nim', 'mst_anggota.nama', 'mst_buku.Judul', 'mst_buku.Pengarang')
            ->leftJoin('mst_anggota', 'pinjam.ID_Anggota', '=', 'mst_anggota.ID_Anggota')
            ->leftJoin('mst_buku', 'pinjam.ID_Buku', '=', 'mst_buku.ID_Buku')
            ->paginate($perPage);
    }

    public function update_by_id($data, $id)
    {
        $result = self::where('ID_Pinjaman', $id)
            ->update($data);
        return $result;
    }

    public function delete_by_id($id)
    {
        $result = self::where('ID_Pinjaman', $id)
            ->delete();
        return $result;
    }
}
