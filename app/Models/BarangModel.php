<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table            = 'barang';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'kode_barang',
        'nama_barang',
        'kategori',
        'harga',
        'stok',
        'satuan',
        'deskripsi',
        'foto',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation rules
    protected $validationRules = [
        'kode_barang' => 'required|max_length[50]|is_unique[barang.kode_barang,id,{id}]',
        'nama_barang' => 'required|max_length[255]',
        'kategori'    => 'required|max_length[100]',
        'harga'       => 'required|numeric|greater_than_equal_to[0]',
        'stok'        => 'required|integer|greater_than_equal_to[0]',
        'satuan'      => 'required|max_length[50]',
    ];

    protected $validationMessages = [
        'kode_barang' => [
            'required'    => 'Kode barang wajib diisi.',
            'is_unique'   => 'Kode barang sudah digunakan.',
            'max_length'  => 'Kode barang maksimal 50 karakter.',
        ],
        'nama_barang' => [
            'required'   => 'Nama barang wajib diisi.',
            'max_length' => 'Nama barang maksimal 255 karakter.',
        ],
        'kategori' => [
            'required'   => 'Kategori wajib diisi.',
            'max_length' => 'Kategori maksimal 100 karakter.',
        ],
        'harga' => [
            'required'                => 'Harga wajib diisi.',
            'numeric'                 => 'Harga harus berupa angka.',
            'greater_than_equal_to'   => 'Harga tidak boleh negatif.',
        ],
        'stok' => [
            'required'              => 'Stok wajib diisi.',
            'integer'               => 'Stok harus berupa bilangan bulat.',
            'greater_than_equal_to' => 'Stok tidak boleh negatif.',
        ],
        'satuan' => [
            'required'   => 'Satuan wajib diisi.',
            'max_length' => 'Satuan maksimal 50 karakter.',
        ],
    ];
}
