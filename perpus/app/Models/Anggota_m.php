<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota_m extends Model
{
    use HasFactory;

    protected $table = 'mst_anggota';
    protected $primaryKey = 'ID_Anggota';
    public $timestamps = false;

    protected $fillable = [
        'nim',
        'nama',
        'progdi',
    ];

    public function get_records($criteria = '')
    {
        $result = self::select('*')
            ->when($criteria, function ($query, $criteria) {
                return $query->where('ID_Anggota', $criteria);
            })
            ->get();
        return $result;
    }

    public function insert_record($data)
    {
        $result = self::insert($data);
        return $result;
    }

    public function update_by_id($data, $id)
    {
        $result = self::where('ID_Anggota', $id)
            ->update($data);
        return $result;
    }

    public function delete_by_id($id)
    {
        $result = self::where('ID_Anggota', $id)
            ->delete();
        return $result;
    }

    // tambahan fungsi untuk transaksi pinjam (dropdown)
    public function opt_Anggota()
    {
        $result = self::select('ID_Anggota','nim','nama')
            ->get();
        $rowAnggota = [];
        foreach ($result as $row) {
            $rowAnggota[$row->ID_Anggota] = $row->nim . ' - ' . $row->nama;
        }
        return $rowAnggota;
    }
}
