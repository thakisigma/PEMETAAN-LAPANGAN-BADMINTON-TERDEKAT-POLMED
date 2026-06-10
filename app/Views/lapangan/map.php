<!-- MAP PAGE -->
<div class="map-page">

    <!-- ===================== SIDEBAR FILTER ===================== -->
    <aside class="map-sidebar">

        <!-- Header -->
        <div class="sidebar-map-header" style="margin-bottom: 28px;">
            <h2 class="sidebar-main-title">Master Filters</h2>
        </div>

        <!-- Filter: Harga -->
        <div class="filter-group">
            <div class="filter-group-label">💰 HARGA MAKSIMAL / JAM</div>
            <div class="price-range-labels">
                <span>Rp10.000</span>
                <span>Rp90.000</span>
            </div>
            <div class="price-slider-wrap">
                <input type="range" id="priceSlider" class="price-slider"
                       min="10000" max="90000" step="5000" value="90000">
            </div>
            <div class="price-current" id="priceLabel">≤ Rp90.000</div>
        </div>

        <!-- Filter: Fasilitas -->
        <div class="filter-group">
            <div class="filter-group-label">🎯 FASILITAS</div>
            <div class="filter-checkbox-list">
                <label class="filter-toggle">
                    <input type="checkbox" id="f-musholla" value="musholla">
                    <span class="toggle-box"></span>
                    <span class="toggle-label"><span class="toggle-emoji">🕌</span> Musholla</span>
                </label>
                <label class="filter-toggle">
                    <input type="checkbox" id="f-parkir_mobil" value="parkir_mobil">
                    <span class="toggle-box"></span>
                    <span class="toggle-label"><span class="toggle-emoji">🚗</span> Parkir Mobil</span>
                </label>
                <label class="filter-toggle">
                    <input type="checkbox" id="f-parkir_motor" value="parkir_motor">
                    <span class="toggle-box"></span>
                    <span class="toggle-label"><span class="toggle-emoji">🏍</span> Parkir Motor</span>
                </label>
                <label class="filter-toggle">
                    <input type="checkbox" id="f-kantin" value="kantin">
                    <span class="toggle-box"></span>
                    <span class="toggle-label"><span class="toggle-emoji">🍽</span> Kantin</span>
                </label>
                <label class="filter-toggle">
                    <input type="checkbox" id="f-toilet" value="toilet">
                    <span class="toggle-box"></span>
                    <span class="toggle-label"><span class="toggle-emoji">🚻</span> Toilet</span>
                </label>
                <label class="filter-toggle">
                    <input type="checkbox" id="f-ac" value="ac">
                    <span class="toggle-box"></span>
                    <span class="toggle-label"><span class="toggle-emoji">❄️</span> AC</span>
                </label>
            </div>
        </div>

        <!-- Reset + Count -->
        <button class="btn-reset-filter" id="resetFilter">↺ Reset Filter</button>
        <div class="filter-result-count">
            Menampilkan <strong id="countLapangan">0</strong> lapangan
        </div>

        <!-- Sidebar daftar lapangan -->
        <div class="sidebar-rekomendasi" id="sidebarRek" style="margin-top: 28px;">
            <div class="filter-group-label" style="margin-bottom: 12px;">
                DAFTAR LAPANGAN
            </div>
            <div class="rek-list" id="rekList">
                <!-- Diisi oleh JS -->
            </div>
        </div>
    </aside>

    <!-- ===================== MAP AREA ===================== -->
    <div class="map-area">
        <div class="map-header">
            <div class="map-section-label">📍 PETA INTERAKTIF</div>
            <h1 class="map-main-title">Peta Lapangan Badminton</h1>
            <p class="map-sub">Klik marker untuk melihat detail lengkap lapangan</p>
        </div>

        <div class="map-container">
            <div id="map"></div>
        </div>
    </div>
</div>

<!-- ===================== REKOMENDASI SECTION ===================== -->
<section class="rekomendasi-section" id="rekomendasiSection">
    <h2 class="section-title">Tempat yang Direkomendasikan</h2>
    <p class="section-sub" id="rekSubtitleMap">Hasil berdasarkan filter aktif Anda</p>

    <div class="cards-grid" id="rekomendasiGrid">
        <!-- Diisi oleh JS -->
    </div>
</section>

<!-- ===================== MODAL DETAIL ===================== -->
<div class="modal-overlay" id="modalOverlay">
    <div class="modal-box" id="modalBox">
        <button class="modal-close" id="modalClose">✕</button>
        <div id="modalContent"><!-- diisi JS --></div>
    </div>
</div>

<!-- Script vars -->
<script>
    const BASE_URL = '<?= base_url() ?>';
    const POLMED_LAT = 3.5480;   
    const POLMED_LNG = 98.6837;  
    const OPEN_ID  = <?= isset($_GET['id']) ? (int)$_GET['id'] : 'null' ?>;

    document.addEventListener('DOMContentLoaded', function() {
        const slider = document.getElementById('priceSlider');
        const label  = document.getElementById('priceLabel');

        function formatRp(v) {
            return '≤ Rp' + parseInt(v).toLocaleString('id-ID');
        }

        if (slider && label) {
            slider.addEventListener('input', function() {
                label.textContent = formatRp(this.value);
                const pct = ((this.value - this.min) / (this.max - this.min)) * 100;
                this.style.background = `linear-gradient(to right, var(--teal) 0%, var(--teal) ${pct}%, #D2C46D ${pct}%, #D2C46D 100%)`;
                if (typeof applyFilters === 'function') applyFilters();
            });
            // Init gradient
            const pct = ((slider.value - slider.min) / (slider.max - slider.min)) * 100;
            slider.style.background = `linear-gradient(to right, var(--teal) 0%, var(--teal) ${pct}%, #D2C46D ${pct}%, #D2C46D 100%)`;
        }
    });

    // Render rekomendasi grid dari data lapangan yang sudah difilter
    function renderRekomendasiGrid(lapangan) {
        const grid     = document.getElementById('rekomendasiGrid');
        const subtitle = document.getElementById('rekSubtitleMap');
        if (!grid) return;

        if (!lapangan || lapangan.length === 0) {
            grid.innerHTML = '<p style="color:var(--muted); grid-column:1/-1; text-align:center; padding: 40px 0;">Tidak ada lapangan yang sesuai filter.</p>';
            if (subtitle) subtitle.textContent = 'Tidak ada lapangan yang sesuai filter.';
            return;
        }

        if (subtitle) subtitle.textContent = `Menampilkan ${lapangan.length} lapangan`;

        const fasMap = {
            fasilitas_musholla:     ['🕌', 'Musholla'],
            fasilitas_parkir_mobil: ['🚗', 'Parkir Mobil'],
            fasilitas_parkir_motor: ['🏍', 'Parkir Motor'],
            fasilitas_kantin:       ['🍽', 'Kantin'],
            fasilitas_toilet:       ['🚻', 'Toilet'],
            fasilitas_ac:           ['❄️', 'AC'],
        };

        grid.innerHTML = lapangan.map(lap => {
            const lantai = (lap.jenis_lantai || 'indoor').toUpperCase();
            const rating = parseFloat(lap.rating || 0).toFixed(1);
            const courts = lap.jumlah_lapangan || '?';
            const harga  = lap.harga_min
                ? 'Rp' + parseInt(lap.harga_min).toLocaleString('id-ID') + ' – Rp' + parseInt(lap.harga_max || lap.harga_min).toLocaleString('id-ID') + '/jam'
                : '';

            const tags = Object.entries(fasMap)
                .filter(([k]) => lap[k])
                .slice(0, 4)
                .map(([_, [emoji, label]]) => `<span class="rek-tag">${emoji} ${label}</span>`)
                .join('');

            const imgHtml = lap.foto_utama
                ? `<img src="${lap.foto_utama}" alt="${lap.nama}" onerror="this.src='https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=400'">`
                : `<div class="rek-card-img-placeholder">🏸</div>`;

            return `
            <div class="rek-card">
                <div class="rek-card-img">
                    ${imgHtml}
                    <span class="rek-type-badge">${lantai}</span>
                    <span class="rek-court-badge">${courts} court</span>
                </div>
                <div class="rek-card-body">
                    <h3 class="rek-card-name">${lap.nama}</h3>
                    <div class="rek-card-rating">★★★★ ${rating}</div>
                    <p class="rek-card-harga">${harga}</p>
                    <div class="rek-card-tags">${tags}</div>
                    <p class="rek-card-address">📍 ${lap.alamat || ''}</p>
                    <div class="rek-card-actions">
                        <a href="https://maps.google.com/?q=${lap.latitude},${lap.longitude}"
                           target="_blank" class="btn-nav-link">
                           🗺️ Navigasi
                        </a>
                        <a href="${BASE_URL}lapangan/${lap.id}" class="btn-detail-link">
                            📋 Detail
                        </a>
                    </div>
                </div>
            </div>`;
        }).join('');
    }
</script>