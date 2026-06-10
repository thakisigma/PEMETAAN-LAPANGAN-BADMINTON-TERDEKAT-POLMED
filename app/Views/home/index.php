<?php helper(['format']); ?>

<section class="hero" id="beranda">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-badge">📍 Politeknik Negeri Medan</div>
        <h1 class="hero-title">Lapangan<br><span>Badminton</span><br>Terdekat</h1>
        <p class="hero-desc">
            Temukan <?= $total_lapangan ?> lapangan badminton terbaik di sekitar Politeknik Negeri Medan.
            Lengkap dengan informasi fasilitas, harga, dan navigasi rute.
        </p>
        <div class="hero-actions">
            <a href="#peta" class="btn-primary hero-btn nav-link" data-section="peta">🗺️ Buka Peta Interaktif</a>
            <a href="#rekomendasi" class="btn-outline hero-btn nav-link" data-section="rekomendasi">📋 Lihat Rekomendasi</a>
        </div>
    </div>
    <div class="hero-stats-float">
        <div class="stat-card">
            <span class="stat-number"><?= $total_lapangan ?></span>
            <span class="stat-label">Lapangan Terdaftar</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">±8km</span>
            <span class="stat-label">Radius dari Polmed</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">4.6⭐</span>
            <span class="stat-label">Rata-rata Rating</span>
        </div>
    </div>
</section>

<!-- SECTION PETA -->
<section class="map-section" id="peta">
    <div class="map-section-header">
        <h2 class="section-title">🗺️ Peta Lapangan</h2>
        <p class="section-sub">Klik titik di peta untuk melihat detail & navigasi ke lapangan</p>
    </div>
    <div class="map-wrapper">
        <aside class="map-sidebar">
            <div class="sidebar-header">
                <h3>Filter Fasilitas</h3>
                <p>Pilih fasilitas yang kamu butuhkan</p>
            </div>
            <div class="filter-group">
                <label class="filter-toggle">
                    <input type="checkbox" id="f-parkir" value="parkir">
                    <span class="toggle-box"></span>
                    <span class="toggle-text">🚗 Parkir</span>
                </label>
                <label class="filter-toggle">
                    <input type="checkbox" id="f-kantin" value="kantin">
                    <span class="toggle-box"></span>
                    <span class="toggle-text">🍽️ Kantin</span>
                </label>
                <label class="filter-toggle">
                    <input type="checkbox" id="f-ac" value="ac">
                    <span class="toggle-box"></span>
                    <span class="toggle-text">❄️ AC</span>
                </label>
                <label class="filter-toggle">
                    <input type="checkbox" id="f-musholla" value="musholla">
                    <span class="toggle-box"></span>
                    <span class="toggle-text">🕌 Musholla</span>
                </label>
            </div>
            <button class="btn-reset-filter" id="resetFilter">↺ Reset Filter</button>
            <div class="sidebar-count">
                <span id="countLapangan">0</span> lapangan ditemukan
            </div>
        </aside>
        <div class="map-container">
            <div id="map"></div>
        </div>
    </div>
</section>

<!-- SECTION REKOMENDASI — otomatis sinkron dengan filter di atas -->
<section class="rekomendasi-section" id="rekomendasi">
    <div class="rek-header">
        <h2 class="section-title">🏆 Rekomendasi Lapangan</h2>
        <p class="section-sub" id="rekSubtitle">Menampilkan 10 lapangan terdekat dari Polmed</p>
    </div>
    <div class="cards-grid" id="rekGrid"></div>
    <div class="no-result-box" id="noResult" style="display:none;">
        <span>😔</span>
        <p>Tidak ada lapangan yang sesuai filter yang dipilih.</p>
    </div>
</section>

<!-- MODAL POPUP -->
<div class="modal-overlay" id="modalOverlay">
    <div class="modal-box" id="modalBox">
        <button class="modal-close" id="modalClose">✕</button>
        <div id="modalContent"></div>
    </div>
</div>

<script>
    const BASE_URL   = '<?= base_url() ?>';
    const POLMED_LAT = 3.5480;
    const POLMED_LNG = 98.6837;
</script>