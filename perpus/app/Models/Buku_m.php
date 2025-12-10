<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku_m extends Model
{
    use HasFactory;
    
    // Properti Konfigurasi Model
    protected $table = 'mst_buku';
    protected $primaryKey = 'ID_Buku';
    public $timestamps = false;
    
    // Properti Mass Assignment
    protected $fillable = [
        'Judul',
        'Pengarang',
        'Kategori',
    ];
    // 1. METHOD UNTUK MENGAMBIL DATA (Read)
    public function get_records($criteria = '')
    {
        $result = self::select('*')
            ->when($criteria, function ($query, $criteria) {
                return $query->where('ID_Buku', $criteria);
            })
            ->get();
        return $result;
    }

    // 1a. METHOD UNTUK MENGAMBIL DATA DENGAN PAGINATION
    public function paginate($perPage = 5)
    {
        $result = self::select('*')
            ->paginate($perPage);
        return $result;
    }

    // 2. METHOD UNTUK MENAMBAH DATA (Create)
    public function insert_record($data)
    {
        $result = self::insert($data);
        return $result;
    }

    // 3. METHOD UNTUK MENGUPDATE DATA BERDASARKAN ID (Update)
    public function update_by_id($data, $id)
    {
        $result = self::where('ID_Buku', $id)
            ->update($data);
        return $result;
    }

    // 4. METHOD UNTUK MENGHAPUS DATA BERDASARKAN ID (Delete)
    public function delete_by_id($id)
    {
        $result = self::where('ID_Buku', $id)
            ->delete();
        return $result;
    }

    // tambahan fungsi untuk transaksi pinjam (dropdown)
    public function opt_Buku()
    {
        $result = self::select('ID_Buku', 'Judul', 'Pengarang')
            ->get();
        $rowBuku = [];
        foreach ($result as $row) {
            $rowBuku[$row->ID_Buku] = $row->Judul . " - " . $row->Pengarang;
        }
        return $rowBuku;
    }
}
