<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Statistics -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card purple">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <p class="stat-label mb-1">Total Barang</p>
                    <p class="stat-value"><?= number_format($totalBarang) ?></p>
                </div>
                <div class="stat-icon"><i class="bi bi-box-seam-fill"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card blue">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <p class="stat-label mb-1">Total Stok</p>
                    <p class="stat-value"><?= number_format($totalStok) ?></p>
                </div>
                <div class="stat-icon"><i class="bi bi-archive-fill"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card green">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <p class="stat-label mb-1">Nilai Inventaris</p>
                    <p class="stat-value" style="font-size:clamp(0.9rem, 1.8vw, 1.3rem); white-space:nowrap;">Rp <?= number_format($totalNilai, 0, ',', '.') ?></p>
                </div>
                <div class="stat-icon"><i class="bi bi-coin"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card yellow">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <p class="stat-label mb-1">Kategori</p>
                    <p class="stat-value"><?= count($kategories) ?></p>
                </div>
                <div class="stat-icon"><i class="bi bi-tags-fill"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Toolbar -->
<div class="card-custom mb-4">
    <div class="p-3">
        <form action="<?= base_url('/barang') ?>" method="get" class="d-flex flex-wrap gap-3 align-items-center">
            <div class="search-wrapper flex-grow-1" style="min-width:200px;">
                <i class="bi bi-search"></i>
                <input type="text" name="keyword" class="form-control form-control-custom" 
                       placeholder="Cari barang..." value="<?= esc($keyword ?? '') ?>">
            </div>
            <select name="kategori" class="form-select form-select-custom" style="width:auto; min-width:160px;">
                <option value="">Semua Kategori</option>
                <?php foreach ($kategories as $kat): ?>
                    <option value="<?= esc($kat) ?>" <?= ($kategori == $kat) ? 'selected' : '' ?>><?= esc($kat) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary-custom">
                <i class="bi bi-funnel-fill me-1"></i> Filter
            </button>
            <?php if ($keyword || $kategori): ?>
                <a href="<?= base_url('/barang') ?>" class="btn btn-outline-secondary" style="border-radius: var(--radius-sm);">
                    <i class="bi bi-x-lg"></i>
                </a>
            <?php endif; ?>
            <a href="<?= base_url('/barang/create') ?>" class="btn btn-primary-custom ms-auto">
                <i class="bi bi-plus-lg me-1"></i> Tambah Barang
            </a>
        </form>
    </div>
</div>

<!-- Product Grid -->
<?php if (!empty($barang)): ?>
<div class="row g-3">
    <?php foreach ($barang as $i => $item): ?>
    <div class="col-xl-3 col-lg-4 col-md-6 fade-in-up" style="animation-delay: <?= $i * 0.05 ?>s">
        <div class="product-card">
            <!-- Image -->
            <div class="product-img-wrapper">
                <?php if ($item['foto'] && file_exists(FCPATH . 'uploads/barang/' . $item['foto'])): ?>
                    <img src="<?= base_url('uploads/barang/' . $item['foto']) ?>" alt="<?= esc($item['nama_barang']) ?>">
                <?php else: ?>
                    <i class="bi bi-image placeholder-icon"></i>
                <?php endif; ?>
                <span class="badge-kategori-float">
                    <i class="bi bi-tag-fill me-1"></i><?= esc($item['kategori']) ?>
                </span>
                <?php
                    $stokClass = 'high';
                    $stokLabel = 'Tersedia';
                    if ($item['stok'] <= 5) { $stokClass = 'low'; $stokLabel = 'Hampir Habis'; }
                    elseif ($item['stok'] <= 20) { $stokClass = 'medium'; $stokLabel = 'Terbatas'; }
                ?>
                <span class="badge-stok-float <?= $stokClass ?>">
                    <?= $stokLabel ?>
                </span>
            </div>

            <!-- Body -->
            <div class="product-body">
                <div class="kode"><?= esc($item['kode_barang']) ?></div>
                <div class="title"><?= esc($item['nama_barang']) ?></div>
                <div class="price">
                    Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                    <small>/ <?= esc($item['satuan']) ?></small>
                </div>
            </div>

            <!-- Footer -->
            <div class="product-footer">
                <div class="stock-info">
                    Stok: <strong><?= number_format($item['stok']) ?></strong> <?= esc($item['satuan']) ?>
                </div>
                <div class="product-actions">
                    <a href="<?= base_url('/barang/show/' . $item['id']) ?>" class="btn-icon" title="Detail">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="<?= base_url('/barang/edit/' . $item['id']) ?>" class="btn-icon warning" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <button type="button" class="btn-icon danger" title="Hapus"
                            onclick="confirmDelete(<?= $item['id'] ?>, '<?= esc($item['nama_barang']) ?>')">
                        <i class="bi bi-trash3"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-between align-items-center mt-4">
    <p class="text-secondary mb-0" style="font-size: 0.8rem;">
        Menampilkan <?= count($barang) ?> dari <?= $pager->getTotal() ?> barang
    </p>
    <?= $pager->links('default', 'custom_pager') ?>
</div>

<?php else: ?>
<div class="card-custom">
    <div class="empty-state">
        <div class="empty-icon"><i class="bi bi-inbox"></i></div>
        <h5>Belum Ada Data Barang</h5>
        <p class="mb-3">Mulai tambahkan data barang pertama Anda dengan foto produk</p>
        <a href="<?= base_url('/barang/create') ?>" class="btn btn-primary-custom">
            <i class="bi bi-plus-lg me-1"></i> Tambah Barang Pertama
        </a>
    </div>
</div>
<?php endif; ?>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div style="width:56px;height:56px;background:#fef2f2;border-radius:50%;display:grid;place-items:center;margin:0 auto 1rem;">
                    <i class="bi bi-trash3-fill" style="font-size:1.3rem;color:#ef4444;"></i>
                </div>
                <h6 class="fw-bold mb-2">Hapus Barang?</h6>
                <p class="text-secondary mb-0" style="font-size:.85rem;">
                    <strong id="deleteItemName"></strong> akan dihapus permanen.
                </p>
            </div>
            <div class="modal-footer justify-content-center border-0 pb-4 gap-2">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius:var(--radius-sm);padding:.5rem 1.25rem;">Batal</button>
                <a href="#" id="deleteLink" class="btn btn-danger" style="border-radius:var(--radius-sm);padding:.5rem 1.25rem;">
                    <i class="bi bi-trash3 me-1"></i> Hapus
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function confirmDelete(id, name) {
    document.getElementById('deleteItemName').textContent = name;
    document.getElementById('deleteLink').href = '<?= base_url('/barang/delete/') ?>' + id;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
<?= $this->endSection() ?>
