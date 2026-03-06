<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card-custom overflow-hidden">
            <div class="row g-0">
                <!-- Left: Photo -->
                <div class="col-md-5">
                    <div style="height:100%;min-height:320px;background:linear-gradient(135deg,#f1f5f9,#e2e8f0);position:relative;display:flex;align-items:center;justify-content:center;">
                        <?php if ($barang['foto'] && file_exists(FCPATH . 'uploads/barang/' . $barang['foto'])): ?>
                            <img src="<?= base_url('uploads/barang/' . $barang['foto']) ?>" 
                                 alt="<?= esc($barang['nama_barang']) ?>"
                                 style="width:100%;height:100%;object-fit:cover;position:absolute;top:0;left:0;">
                        <?php else: ?>
                            <div class="text-center">
                                <i class="bi bi-image" style="font-size:4rem;color:var(--text-muted);opacity:0.3;"></i>
                                <p class="text-muted mt-2" style="font-size:.8rem;">Tidak ada foto</p>
                            </div>
                        <?php endif; ?>
                        <span class="badge-kategori" style="position:absolute;top:1rem;left:1rem;background:rgba(255,255,255,0.92);backdrop-filter:blur(8px);color:var(--text-primary);box-shadow:0 2px 8px rgba(0,0,0,0.08);">
                            <i class="bi bi-tag-fill me-1"></i><?= esc($barang['kategori']) ?>
                        </span>
                    </div>
                </div>

                <!-- Right: Details -->
                <div class="col-md-7">
                    <div class="p-4">
                        <!-- Kode & Name -->
                        <div class="mb-3">
                            <span style="font-size:.7rem;font-weight:600;color:var(--primary);text-transform:uppercase;letter-spacing:0.5px;">
                                <?= esc($barang['kode_barang']) ?>
                            </span>
                            <h4 class="fw-bold mt-1 mb-0" style="line-height:1.3;"><?= esc($barang['nama_barang']) ?></h4>
                        </div>

                        <!-- Price -->
                        <div class="mb-4 pb-3" style="border-bottom:1px solid var(--border);">
                            <span style="font-size:1.5rem;font-weight:800;color:var(--primary);">
                                Rp <?= number_format($barang['harga'], 0, ',', '.') ?>
                            </span>
                            <span class="text-secondary" style="font-size:.85rem;">/ <?= esc($barang['satuan']) ?></span>
                        </div>

                        <!-- Info Grid -->
                        <div class="row g-3 mb-4">
                            <div class="col-4">
                                <div style="background:var(--bg-body);border-radius:var(--radius-sm);padding:.85rem;text-align:center;">
                                    <i class="bi bi-stack" style="font-size:1.2rem;color:var(--secondary);"></i>
                                    <p class="text-secondary mb-0 mt-1" style="font-size:.65rem;text-transform:uppercase;letter-spacing:.5px;">Stok</p>
                                    <p class="fw-bold mb-0" style="font-size:1.05rem;">
                                        <?= number_format($barang['stok']) ?> <small class="text-secondary fw-normal"><?= esc($barang['satuan']) ?></small>
                                    </p>
                                </div>
                            </div>
                            <div class="col-4">
                                <div style="background:var(--bg-body);border-radius:var(--radius-sm);padding:.85rem;text-align:center;">
                                    <i class="bi bi-coin" style="font-size:1.2rem;color:var(--accent);"></i>
                                    <p class="text-secondary mb-0 mt-1" style="font-size:.65rem;text-transform:uppercase;letter-spacing:.5px;">Nilai Total</p>
                                    <p class="fw-bold mb-0" style="font-size:.85rem;">
                                        Rp <?= number_format($barang['harga'] * $barang['stok'], 0, ',', '.') ?>
                                    </p>
                                </div>
                            </div>
                            <div class="col-4">
                                <div style="background:var(--bg-body);border-radius:var(--radius-sm);padding:.85rem;text-align:center;">
                                    <?php
                                        $stokClass = 'success'; $stokLabel = 'Tersedia';
                                        if ($barang['stok'] <= 5) { $stokClass = 'danger'; $stokLabel = 'Kritis'; }
                                        elseif ($barang['stok'] <= 20) { $stokClass = 'accent'; $stokLabel = 'Terbatas'; }
                                    ?>
                                    <i class="bi bi-circle-fill" style="font-size:.6rem;color:var(--<?= $stokClass ?>);"></i>
                                    <p class="text-secondary mb-0 mt-1" style="font-size:.65rem;text-transform:uppercase;letter-spacing:.5px;">Status</p>
                                    <p class="fw-bold mb-0" style="font-size:.85rem;"><?= $stokLabel ?></p>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <?php if ($barang['deskripsi']): ?>
                        <div class="mb-4">
                            <p class="form-label-custom"><i class="bi bi-card-text me-1"></i> Deskripsi</p>
                            <p class="mb-0" style="font-size:.875rem;line-height:1.7;color:var(--text-secondary);">
                                <?= nl2br(esc($barang['deskripsi'])) ?>
                            </p>
                        </div>
                        <?php endif; ?>

                        <!-- Timestamps -->
                        <div class="d-flex gap-4 flex-wrap mb-4" style="font-size:.72rem;color:var(--text-muted);">
                            <?php if ($barang['created_at']): ?>
                                <span><i class="bi bi-calendar-plus me-1"></i> Dibuat: <?= date('d M Y, H:i', strtotime($barang['created_at'])) ?></span>
                            <?php endif; ?>
                            <?php if ($barang['updated_at']): ?>
                                <span><i class="bi bi-calendar-check me-1"></i> Diperbarui: <?= date('d M Y, H:i', strtotime($barang['updated_at'])) ?></span>
                            <?php endif; ?>
                        </div>

                        <!-- Actions -->
                        <div class="d-flex gap-2 pt-3" style="border-top:1px solid var(--border);">
                            <a href="<?= base_url('/barang') ?>" class="btn btn-light" style="border-radius:var(--radius-sm);padding:.5rem 1rem;font-size:.85rem;">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                            <a href="<?= base_url('/barang/edit/' . $barang['id']) ?>" class="btn btn-primary-custom" style="background:var(--gradient-4);box-shadow:0 4px 12px rgba(245,158,11,0.25);">
                                <i class="bi bi-pencil me-1"></i> Edit
                            </a>
                            <button type="button" class="btn btn-outline-danger" 
                                    style="border-radius:var(--radius-sm);padding:.5rem 1rem;font-size:.85rem;"
                                    onclick="if(confirm('Yakin ingin menghapus barang ini?')) window.location='<?= base_url('/barang/delete/' . $barang['id']) ?>'">
                                <i class="bi bi-trash3 me-1"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
