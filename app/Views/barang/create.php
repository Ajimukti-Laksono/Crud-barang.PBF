<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card-custom">
            <div class="p-4">
                <!-- Header -->
                <div class="d-flex align-items-center gap-3 mb-4 pb-3" style="border-bottom: 1px solid var(--border);">
                    <div style="width:44px;height:44px;background:var(--gradient-1);border-radius:12px;display:grid;place-items:center;">
                        <i class="bi bi-plus-lg text-white" style="font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0" style="font-size:1.1rem;">Tambah Barang Baru</h5>
                        <p class="text-secondary mb-0" style="font-size:.78rem;">Isi formulir berikut untuk menambahkan produk baru</p>
                    </div>
                </div>

                <!-- Validation Errors -->
                <?php $errors = session()->getFlashdata('validation'); ?>
                <?php if ($errors && is_array($errors)): ?>
                    <div class="alert alert-custom error mb-4">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div>
                            <strong>Terjadi kesalahan:</strong>
                            <ul class="mb-0 mt-1 ps-3" style="font-size:.8rem;">
                                <?php foreach ($errors as $err): ?>
                                    <li><?= esc($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('/barang/store') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="row g-4">
                        <!-- Left: Form fields -->
                        <div class="col-md-7">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label for="kode_barang" class="form-label form-label-custom">
                                        Kode Barang <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control form-control-custom" id="kode_barang" name="kode_barang" 
                                           placeholder="Contoh: BRG-001" value="<?= old('kode_barang') ?>" required>
                                </div>
                                <div class="col-sm-6">
                                    <label for="nama_barang" class="form-label form-label-custom">
                                        Nama Barang <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control form-control-custom" id="nama_barang" name="nama_barang" 
                                           placeholder="Nama produk" value="<?= old('nama_barang') ?>" required>
                                </div>
                                <div class="col-sm-6">
                                    <label for="kategori" class="form-label form-label-custom">
                                        Kategori <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control form-control-custom" id="kategori" name="kategori" 
                                           placeholder="Contoh: Elektronik" value="<?= old('kategori') ?>" required list="kategoriList">
                                    <datalist id="kategoriList">
                                        <option value="Elektronik"><option value="ATK"><option value="Makanan">
                                        <option value="Minuman"><option value="Pakaian"><option value="Peralatan">
                                        <option value="Furniture"><option value="Lainnya">
                                    </datalist>
                                </div>
                                <div class="col-sm-6">
                                    <label for="satuan" class="form-label form-label-custom">
                                        Satuan <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select form-select-custom" id="satuan" name="satuan" required>
                                        <option value="">Pilih satuan...</option>
                                        <?php $satuanList = ['pcs'=>'Pcs','unit'=>'Unit','kg'=>'Kilogram','gram'=>'Gram','liter'=>'Liter','meter'=>'Meter','box'=>'Box','lusin'=>'Lusin','rim'=>'Rim','set'=>'Set']; ?>
                                        <?php foreach($satuanList as $val => $label): ?>
                                            <option value="<?= $val ?>" <?= old('satuan') == $val ? 'selected' : '' ?>><?= $label ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label for="harga" class="form-label form-label-custom">
                                        Harga (Rp) <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" class="form-control form-control-custom" id="harga" name="harga" 
                                           placeholder="0" value="<?= old('harga') ?>" min="0" step="100" required>
                                </div>
                                <div class="col-sm-6">
                                    <label for="stok" class="form-label form-label-custom">
                                        Stok <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" class="form-control form-control-custom" id="stok" name="stok" 
                                           placeholder="0" value="<?= old('stok') ?>" min="0" required>
                                </div>
                                <div class="col-12">
                                    <label for="deskripsi" class="form-label form-label-custom">Deskripsi</label>
                                    <textarea class="form-control form-control-custom" id="deskripsi" name="deskripsi" 
                                              rows="3" placeholder="Deskripsi produk (opsional)"><?= old('deskripsi') ?></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Photo Upload -->
                        <div class="col-md-5">
                            <label class="form-label form-label-custom">Foto Produk</label>
                            <div class="upload-area" id="uploadArea" onclick="document.getElementById('fotoInput').click()">
                                <div id="uploadPlaceholder">
                                    <div class="upload-icon"><i class="bi bi-cloud-arrow-up"></i></div>
                                    <p class="fw-medium">Klik atau seret foto ke sini</p>
                                    <small>JPG, PNG, WebP • Maks. 2MB</small>
                                </div>
                                <div id="uploadPreview" class="upload-preview" style="display:none;">
                                    <img id="previewImg" src="" alt="Preview">
                                    <button type="button" class="remove-btn" onclick="removePreview(event)">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                            </div>
                            <input type="file" id="fotoInput" name="foto" accept="image/jpeg,image/png,image/webp" 
                                   style="display:none" onchange="previewFile(this)">
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3" style="border-top:1px solid var(--border);">
                        <a href="<?= base_url('/barang') ?>" class="btn btn-light" style="border-radius:var(--radius-sm);padding:.55rem 1.25rem;">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-check-lg me-1"></i> Simpan Barang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const uploadArea = document.getElementById('uploadArea');

// Drag & Drop
['dragenter','dragover'].forEach(e => uploadArea.addEventListener(e, ev => { ev.preventDefault(); uploadArea.classList.add('dragover'); }));
['dragleave','drop'].forEach(e => uploadArea.addEventListener(e, ev => { ev.preventDefault(); uploadArea.classList.remove('dragover'); }));
uploadArea.addEventListener('drop', e => {
    const files = e.dataTransfer.files;
    if (files.length) {
        document.getElementById('fotoInput').files = files;
        previewFile(document.getElementById('fotoInput'));
    }
});

function previewFile(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('uploadPlaceholder').style.display = 'none';
            document.getElementById('uploadPreview').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function removePreview(e) {
    e.stopPropagation();
    document.getElementById('fotoInput').value = '';
    document.getElementById('uploadPlaceholder').style.display = '';
    document.getElementById('uploadPreview').style.display = 'none';
}
</script>
<?= $this->endSection() ?>
