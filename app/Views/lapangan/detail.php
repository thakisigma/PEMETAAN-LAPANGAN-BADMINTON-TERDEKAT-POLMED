<?php helper(['format']); ?>

<div class="detail-page">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= base_url('/') ?>">Beranda</a>
            <span>›</span>
            <a href="<?= base_url('/#peta') ?>">Peta</a>
            <span>›</span>
            <span><?= esc($lapangan['nama']) ?></span>
        </div>

        <div class="detail-grid">
            <!-- Kiri -->
            <div class="detail-main">
                <div class="detail-hero-img">
                    <img src="<?= esc($lapangan['foto_utama']) ?>" alt="<?= esc($lapangan['nama']) ?>"
                         onerror="this.src='https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=800'">
                    <div class="hero-img-overlay">
                        <span class="hero-badge-type"><?= ucfirst($lapangan['jenis_lantai'] ?? 'Indoor') ?></span>
                        <div class="hero-rating-pill">⭐ <?= number_format($lapangan['rating'], 1) ?> · <?= $lapangan['total_ulasan'] ?> ulasan</div>
                    </div>
                </div>

                <div class="detail-header">
                    <div>
                        <h1 class="detail-name"><?= esc($lapangan['nama']) ?></h1>
                        <p class="detail-address">📍 <?= esc($lapangan['alamat']) ?></p>
                    </div>
                </div>

                <div class="info-cards">
                    <div class="info-card">
                        <span class="info-icon">💰</span>
                        <div>
                            <small>Harga Sewa</small>
                            <?php if ($lapangan['harga_min'] == 10000): ?>
                                <strong>Rp 10.000/sesi + Rp 3.000/kok</strong>
                            <?php else: ?>
                                <strong><?= format_rupiah($lapangan['harga_min']) ?>/jam</strong>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="info-card">
                        <span class="info-icon">🏸</span>
                        <div>
                            <small>Jumlah Lapangan</small>
                            <strong><?= $lapangan['jumlah_lapangan'] ?> lapangan</strong>
                        </div>
                    </div>
                    <div class="info-card">
                        <span class="info-icon">🕐</span>
                        <div>
                            <small>Jam Buka</small>
                            <strong><?= esc($lapangan['jam_buka']) ?></strong>
                        </div>
                    </div>
                    <div class="info-card">
                        <span class="info-icon">📊</span>
                        <div>
                            <small>Jenis Lantai</small>
                            <strong><?= ucfirst($lapangan['jenis_lantai'] ?? '-') ?></strong>
                        </div>
                    </div>
                    <?php if (!empty($lapangan['telepon'])): ?>
                    <div class="info-card">
                        <span class="info-icon">📞</span>
                        <div>
                            <small>Telepon</small>
                            <strong><?= esc($lapangan['telepon']) ?></strong>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($lapangan['deskripsi'])): ?>
                <div class="detail-section">
                    <h3>Tentang Lapangan</h3>
                    <p><?= esc($lapangan['deskripsi']) ?></p>
                </div>
                <?php endif; ?>

                <div class="detail-section">
                    <h3>Fasilitas</h3>
                    <div class="fasilitas-grid">
                        <?php
                        $fasilitasList = [
                            'fasilitas_musholla'     => ['🕌', 'Musholla'],
                            'fasilitas_parkir_mobil' => ['🚗', 'Parkir Mobil'],
                            'fasilitas_parkir_motor' => ['🏍️', 'Parkir Motor'],
                            'fasilitas_kantin'       => ['🍽️', 'Kantin'],
                            'fasilitas_wifi'         => ['📶', 'Free WiFi'],
                            'fasilitas_toilet'       => ['🚻', 'Toilet'],
                            'fasilitas_tribun'       => ['🏟️', 'Tribun'],
                            'fasilitas_ac'           => ['❄️', 'AC'],
                        ];
                        foreach ($fasilitasList as $key => [$icon, $label]):
                        ?>
                        <div class="fasilitas-item <?= $lapangan[$key] ? 'available' : 'unavailable' ?>">
                            <span class="fas-icon"><?= $icon ?></span>
                            <span class="fas-name"><?= $label ?></span>
                            <span class="fas-status"><?= $lapangan[$key] ? '✓' : '✗' ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="detail-actions">
                    <a href="<?= base_url('/#peta') ?>" class="btn-outline">← Kembali ke Peta</a>
                </div>
            </div>

            <!-- Kanan -->
            <div class="detail-sidebar">

                <!-- Lokasi & Navigasi — tanpa minimap -->
                <div class="detail-section lokasi-section">
                    <h3>Lokasi & Navigasi</h3>

                    <!-- Jarak info card -->
                    <div class="jarak-card">
                        <div class="jarak-row">
                            <div class="jarak-dot dot-merah">🎓</div>
                            <div class="jarak-label">
                                <small>Titik Awal</small>
                                <strong>Politeknik Negeri Medan</strong>
                            </div>
                        </div>
                        <div class="jarak-line">
                            <div class="jarak-dashed"></div>
                            <span class="jarak-badge" id="jarakTeks">Menghitung…</span>
                        </div>
                        <div class="jarak-row">
                            <div class="jarak-dot dot-biru">🏸</div>
                            <div class="jarak-label">
                                <small>Tujuan</small>
                                <strong><?= esc($lapangan['nama']) ?></strong>
                            </div>
                        </div>
                    </div>

                    <!-- Koordinat info -->
                    <div class="koordinat-info">
                        <span>📌 <?= number_format($lapangan['latitude'], 5) ?>, <?= number_format($lapangan['longitude'], 5) ?></span>
                    </div>

                    <!-- Tombol aksi navigasi -->
                    <div class="nav-btn-group">
                        <a href="<?= base_url('/') ?>?route=<?= $lapangan['latitude'] ?>,<?= $lapangan['longitude'] ?>#peta"
                           class="btn-primary btn-full">
                            🧭 Tampilkan Rute dari Polmed
                        </a>

                    </div>
                </div>

                <!-- Ulasan -->
                <div class="detail-section">
                    <h3>Ulasan Pengguna</h3>
                    <?php if (empty($ulasan)): ?>
                        <p class="no-ulasan">Belum ada ulasan.</p>
                    <?php else: ?>
                        <div class="ulasan-list">
                        <?php foreach ($ulasan as $u): ?>
                            <div class="ulasan-item">
                                <div class="ulasan-header">
                                    <span class="ulasan-nama"><?= esc($u['nama_pengulas']) ?></span>
                                    <span class="ulasan-rating"><?= str_repeat('⭐', $u['rating']) ?></span>
                                </div>
                                <p class="ulasan-komentar"><?= esc($u['komentar']) ?></p>
                                <small class="ulasan-date"><?= date('d M Y', strtotime($u['created_at'])) ?></small>
                            </div>
                        <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
/* ── Hero image overlay ───────────────────────────── */
.detail-hero-img { position: relative; }
.hero-img-overlay {
    position: absolute;
    bottom: 0; left: 0; right: 0;
    padding: 20px 20px 18px;
    background: linear-gradient(to top, rgba(11,36,71,.75) 0%, transparent 100%);
    border-radius: 0 0 20px 20px;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
}
.hero-badge-type {
    background: var(--teal);
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .6px;
    text-transform: uppercase;
    padding: 5px 12px;
    border-radius: 20px;
}
.hero-rating-pill {
    background: rgba(255,255,255,.15);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,.25);
    color: #fff;
    font-size: 13px;
    font-weight: 700;
    padding: 6px 14px;
    border-radius: 20px;
}

/* ── Jarak card ──────────────────────────────────── */
.jarak-card {
    background: #f4f7ff;
    border: 1px solid #e0e8f8;
    border-radius: 16px;
    padding: 18px 16px;
    margin-bottom: 14px;
}
.jarak-row {
    display: flex;
    align-items: center;
    gap: 14px;
}
.jarak-dot {
    width: 40px; height: 40px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
    box-shadow: 0 2px 8px rgba(0,0,0,.1);
}
.dot-merah { background: #fff0ee; border: 1.5px solid #f5c4bb; }
.dot-biru  { background: #e8f5fd; border: 1.5px solid #b8dff5; }
.jarak-label small {
    display: block;
    font-size: 11px;
    color: #7a8ab0;
    text-transform: uppercase;
    letter-spacing: .4px;
    font-weight: 600;
    margin-bottom: 2px;
}
.jarak-label strong {
    font-size: 13px;
    color: var(--navy);
    font-weight: 700;
    line-height: 1.3;
}
.jarak-line {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 8px 0 8px 19px;
}
.jarak-dashed {
    width: 2px;
    height: 28px;
    background: repeating-linear-gradient(
        to bottom,
        #c5d0ea 0px, #c5d0ea 5px,
        transparent 5px, transparent 10px
    );
    flex-shrink: 0;
}
.jarak-badge {
    font-size: 12px;
    font-weight: 700;
    color: var(--teal2);
    background: #e0f5fb;
    padding: 4px 12px;
    border-radius: 20px;
    border: 1px solid #b0dff0;
    white-space: nowrap;
}

/* ── Koordinat ───────────────────────────────────── */
.koordinat-info {
    font-size: 12px;
    color: #9aabbf;
    text-align: center;
    margin-bottom: 16px;
    letter-spacing: .3px;
}

/* ── Nav button group ────────────────────────────── */
.nav-btn-group {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.btn-gmaps {
    display: block;
    text-align: center;
    padding: 13px;
    border-radius: 14px;
    font-weight: 700;
    font-size: 14px;
    text-decoration: none;
    background: #fff;
    color: var(--navy);
    border: 2px solid var(--navy);
    transition: all .2s;
}
.btn-gmaps:hover {
    background: var(--navy);
    color: #fff;
}
</style>

<script>
const POLMED_LAT = 3.5480;
const POLMED_LNG = 98.6837;
const LAP_LAT    = <?= $lapangan['latitude'] ?>;
const LAP_LNG    = <?= $lapangan['longitude'] ?>;

function hitungJarak(lat1, lng1, lat2, lng2) {
    const R = 6371;
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLng = (lng2 - lng1) * Math.PI / 180;
    const a = Math.sin(dLat/2)*Math.sin(dLat/2) +
              Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*
              Math.sin(dLng/2)*Math.sin(dLng/2);
    return (6371 * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a))).toFixed(1);
}

document.getElementById('jarakTeks').textContent =
    '± ' + hitungJarak(POLMED_LAT, POLMED_LNG, LAP_LAT, LAP_LNG) + ' km dari Polmed';
</script>