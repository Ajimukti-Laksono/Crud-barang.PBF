<?php

namespace App\Controllers;

use App\Models\BarangModel;

class Barang extends BaseController
{
    protected $barangModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
    }

    /**
     * Display list of all barang
     */
    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        $kategori = $this->request->getGet('kategori');

        $builder = $this->barangModel;

        if ($keyword) {
            $builder = $builder->groupStart()
                ->like('nama_barang', $keyword)
                ->orLike('kode_barang', $keyword)
                ->groupEnd();
        }

        if ($kategori) {
            $builder = $builder->where('kategori', $kategori);
        }

        $data = [
            'title'      => 'Daftar Barang',
            'barang'     => $builder->orderBy('created_at', 'DESC')->paginate(12),
            'pager'      => $this->barangModel->pager,
            'keyword'    => $keyword,
            'kategori'   => $kategori,
            'kategories' => $this->barangModel->distinct()->findColumn('kategori') ?? [],
            'totalBarang' => $this->barangModel->countAll(),
            'totalStok'   => $this->barangModel->selectSum('stok')->first()['stok'] ?? 0,
            'totalNilai'  => $this->barangModel->select('SUM(harga * stok) as total')->first()['total'] ?? 0,
        ];

        return view('barang/index', $data);
    }

    /**
     * Show create form
     */
    public function create()
    {
        $data = [
            'title'      => 'Tambah Barang Baru',
            'validation' => session()->getFlashdata('validation') ?? \Config\Services::validation(),
        ];

        return view('barang/create', $data);
    }

    /**
     * Store new barang
     */
    public function store()
    {
        $data = [
            'kode_barang' => $this->request->getPost('kode_barang'),
            'nama_barang' => $this->request->getPost('nama_barang'),
            'kategori'    => $this->request->getPost('kategori'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
            'satuan'      => $this->request->getPost('satuan'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
        ];

        // Handle file upload
        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            // Validate image
            $validationRules = [
                'foto' => [
                    'rules' => 'uploaded[foto]|max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png,image/webp]',
                    'errors' => [
                        'max_size' => 'Ukuran foto maksimal 2MB.',
                        'is_image' => 'File harus berupa gambar.',
                        'mime_in'  => 'Format foto harus JPG, PNG, atau WebP.',
                    ]
                ]
            ];

            if (!$this->validate($validationRules)) {
                return redirect()->back()
                    ->withInput()
                    ->with('validation', $this->validator->getErrors())
                    ->with('error', 'Gagal upload foto. Periksa kembali file Anda.');
            }

            $fotoName = $foto->getRandomName();
            $foto->move(FCPATH . 'uploads/barang', $fotoName);
            $data['foto'] = $fotoName;
        }

        if (!$this->barangModel->save($data)) {
            return redirect()->back()
                ->withInput()
                ->with('validation', $this->barangModel->errors())
                ->with('error', 'Gagal menyimpan data barang. Periksa kembali form Anda.');
        }

        return redirect()->to('/barang')
            ->with('success', 'Data barang berhasil ditambahkan!');
    }

    /**
     * Show detail of a barang
     */
    public function show($id)
    {
        $barang = $this->barangModel->find($id);

        if (!$barang) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Barang tidak ditemukan');
        }

        $data = [
            'title'  => 'Detail Barang',
            'barang' => $barang,
        ];

        return view('barang/show', $data);
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $barang = $this->barangModel->find($id);

        if (!$barang) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Barang tidak ditemukan');
        }

        $data = [
            'title'      => 'Edit Barang',
            'barang'     => $barang,
            'validation' => session()->getFlashdata('validation') ?? \Config\Services::validation(),
        ];

        return view('barang/edit', $data);
    }

    /**
     * Update barang data
     */
    public function update($id)
    {
        $barang = $this->barangModel->find($id);

        if (!$barang) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Barang tidak ditemukan');
        }

        $data = [
            'id'          => $id,
            'kode_barang' => $this->request->getPost('kode_barang'),
            'nama_barang' => $this->request->getPost('nama_barang'),
            'kategori'    => $this->request->getPost('kategori'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
            'satuan'      => $this->request->getPost('satuan'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
        ];

        // Handle file upload
        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $validationRules = [
                'foto' => [
                    'rules' => 'uploaded[foto]|max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png,image/webp]',
                    'errors' => [
                        'max_size' => 'Ukuran foto maksimal 2MB.',
                        'is_image' => 'File harus berupa gambar.',
                        'mime_in'  => 'Format foto harus JPG, PNG, atau WebP.',
                    ]
                ]
            ];

            if (!$this->validate($validationRules)) {
                return redirect()->back()
                    ->withInput()
                    ->with('validation', $this->validator->getErrors())
                    ->with('error', 'Gagal upload foto. Periksa kembali file Anda.');
            }

            // Delete old photo if exists
            if ($barang['foto'] && file_exists(FCPATH . 'uploads/barang/' . $barang['foto'])) {
                unlink(FCPATH . 'uploads/barang/' . $barang['foto']);
            }

            $fotoName = $foto->getRandomName();
            $foto->move(FCPATH . 'uploads/barang', $fotoName);
            $data['foto'] = $fotoName;
        }

        // Handle remove photo
        if ($this->request->getPost('remove_foto') == '1') {
            if ($barang['foto'] && file_exists(FCPATH . 'uploads/barang/' . $barang['foto'])) {
                unlink(FCPATH . 'uploads/barang/' . $barang['foto']);
            }
            $data['foto'] = null;
        }

        if (!$this->barangModel->save($data)) {
            return redirect()->back()
                ->withInput()
                ->with('validation', $this->barangModel->errors())
                ->with('error', 'Gagal mengupdate data barang. Periksa kembali form Anda.');
        }

        return redirect()->to('/barang')
            ->with('success', 'Data barang berhasil diupdate!');
    }

    /**
     * Delete barang
     */
    public function delete($id)
    {
        $barang = $this->barangModel->find($id);

        if (!$barang) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Barang tidak ditemukan');
        }

        // Delete photo file if exists
        if ($barang['foto'] && file_exists(FCPATH . 'uploads/barang/' . $barang['foto'])) {
            unlink(FCPATH . 'uploads/barang/' . $barang['foto']);
        }

        $this->barangModel->delete($id);

        return redirect()->to('/barang')
            ->with('success', 'Data barang berhasil dihapus!');
    }
}
