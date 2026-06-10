let map, markersLayer, routingControl = null, allLapangan = [];
const activeFilters = new Set();

function initMap() {
    map = L.map('map').setView([POLMED_LAT, POLMED_LNG], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© <a href="https://www.openstreetmap.org/">OpenStreetMap</a>',
        maxZoom: 19
    }).addTo(map);

    markersLayer = L.layerGroup().addTo(map);

    // Marker Polmed
    L.marker([POLMED_LAT, POLMED_LNG], {
        icon: L.divIcon({
            html: `<div style="background:#E04A2F;width:34px;height:34px;border-radius:50%;border:3px solid white;box-shadow:0 3px 12px rgba(224,74,47,.5);display:flex;align-items:center;justify-content:center;font-size:16px;">🎓</div>`,
            iconSize: [34, 34], iconAnchor: [17, 17], className: ''
        })
    }).addTo(map).bindTooltip('<strong>Politeknik Negeri Medan</strong>', {direction:'top', offset:[0,-20]});

    loadAllLapangan();
    initFilters();
    initModal();
}

function markerIcon(highlight = false) {
    const bg = highlight ? '#19A7CE' : '#0B2447';
    const br = highlight ? '#0B2447' : '#19A7CE';
    return L.divIcon({
        html: `<div style="background:${bg};width:30px;height:30px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:3px solid ${br};box-shadow:0 3px 10px rgba(0,0,0,.35);"></div>`,
        iconSize: [30, 30], iconAnchor: [15, 30], className: ''
    });
}

// ─── LOAD & RENDER ─────────────────────────────────────────────────────────
// Fetch dari API dengan filter aktif → update peta + rekomendasi sekaligus
async function loadAllLapangan(filters = {}) {
    const params = new URLSearchParams(filters);
    try {
        const res  = await fetch(`${BASE_URL}api/lapangan?${params}`);
        const json = await res.json();
        const filtered = json.data || [];

        allLapangan = filtered;
        renderMarkers(filtered);
        renderRekGrid(filtered);       // rekomendasi ikut filtered
        renderSidebarList(filtered);   // sidebar list di halaman map juga ikut
        document.getElementById('countLapangan').textContent = filtered.length;

        // Untuk halaman map.php yang punya rekomendasiGrid terpisah
        if (typeof renderRekomendasiGrid === 'function') {
            renderRekomendasiGrid(filtered);
        }

        // Auto-buka modal jika ada OPEN_ID (dari halaman map)
        if (typeof OPEN_ID !== 'undefined' && OPEN_ID) {
            setTimeout(() => openDetailModal(OPEN_ID), 600);
        }
    } catch(err) { console.error('Gagal fetch lapangan:', err); }
}

function renderMarkers(lapangan) {
    markersLayer.clearLayers();
    lapangan.forEach(lap => {
        const m = L.marker([lap.latitude, lap.longitude], {icon: markerIcon()});
        m.bindTooltip(
            `<strong>${lap.nama}</strong><br>⭐ ${parseFloat(lap.rating).toFixed(1)}`,
            {direction:'top', offset:[0,-32]}
        );
        m.on('click', () => openDetailModal(lap.id));
        m.addTo(markersLayer);
    });
}

// Sidebar daftar lapangan (khusus halaman map.php)
function renderSidebarList(lapangan) {
    const list = document.getElementById('rekList');
    if (!list) return;
    list.innerHTML = lapangan.map(lap => `
        <div class="rek-list-item" onclick="focusAndOpen(${lap.latitude},${lap.longitude},${lap.id})" style="cursor:pointer;padding:10px 12px;border-radius:10px;margin-bottom:8px;background:var(--bg);transition:background .15s;" onmouseover="this.style.background='#dde8f5'" onmouseout="this.style.background='var(--bg)'">
            <div style="font-weight:700;font-size:13px;color:var(--navy);margin-bottom:2px;">${lap.nama}</div>
            <div style="font-size:12px;color:var(--muted);">⭐ ${parseFloat(lap.rating).toFixed(1)} · ${lap.jumlah_lapangan} lapangan</div>
        </div>
    `).join('');
}

// ─── REKOMENDASI GRID (home/index.php) ─────────────────────────────────────
// Menerima data yang sudah difilter dari Supabase via backend
function renderRekGrid(lapangan) {
    const grid     = document.getElementById('rekGrid');
    const noResult = document.getElementById('noResult');
    const subtitle = document.getElementById('rekSubtitle');
    if (!grid) return;

    if (!lapangan.length) {
        grid.innerHTML = '';
        if (noResult) noResult.style.display = 'flex';
        if (subtitle) subtitle.textContent = 'Tidak ada lapangan yang sesuai filter yang dipilih.';
        return;
    }
    if (noResult) noResult.style.display = 'none';

    const filterLabels = {
        parkir: '🚗 Parkir', kantin: '🍽️ Kantin',
        ac: '❄️ AC', musholla: '🕌 Musholla'
    };
    const activeArr = [...activeFilters];

    if (subtitle) {
        subtitle.textContent = activeArr.length
            ? `Menampilkan ${lapangan.length} lapangan dengan: ${activeArr.map(f => filterLabels[f] || f).join(', ')}`
            : `Menampilkan ${lapangan.length} lapangan terdekat dari Polmed`;
    }

    grid.innerHTML = lapangan.map(lap => {
        const fas = [
            lap.fasilitas_musholla                                     ? '🕌' : '',
            (lap.fasilitas_parkir_mobil || lap.fasilitas_parkir_motor) ? '🚗' : '',
            lap.fasilitas_kantin                                        ? '🍽️' : '',
            lap.fasilitas_ac                                            ? '❄️' : '',
            lap.fasilitas_toilet                                        ? '🚻' : '',
        ].filter(Boolean).join(' ');

        return `
        <div class="lapangan-card" onclick="focusAndOpen(${lap.latitude},${lap.longitude},${lap.id})">
            <div class="card-img">
                <img src="${lap.foto_utama || ''}" alt="${lap.nama}"
                     onerror="this.src='https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=400'">
                <span class="card-badge">⭐ ${parseFloat(lap.rating).toFixed(1)}</span>
            </div>
            <div class="card-body">
                <h3 class="card-name">${lap.nama}</h3>
                <p class="card-addr">📍 ${lap.alamat}</p>
                <div class="card-meta-row">
                    <span class="card-harga">Rp ${Number(lap.harga_min).toLocaleString('id')}+/jam</span>
                    <span class="card-fas-icons">${fas}</span>
                </div>
                <div class="card-actions">
                    <button class="btn-detail"
                        onclick="event.stopPropagation();focusAndOpen(${lap.latitude},${lap.longitude},${lap.id})">
                        🗺️ Lihat di Peta
                    </button>
                    <a href="${BASE_URL}lapangan/${lap.id}" class="btn-secondary"
                       onclick="event.stopPropagation()">📋 Detail</a>
                </div>
            </div>
        </div>`;
    }).join('');
}

// ─── FOCUS & MODAL ─────────────────────────────────────────────────────────
function focusAndOpen(lat, lng, id) {
    const petaEl = document.getElementById('peta');
    if (petaEl) petaEl.scrollIntoView({behavior:'smooth', block:'center'});
    setTimeout(() => {
        map.flyTo([lat, lng], 17, {animate:true, duration:.8});
        setTimeout(() => openDetailModal(id), 700);
    }, 400);
}

async function openDetailModal(id) {
    const overlay = document.getElementById('modalOverlay');
    const content = document.getElementById('modalContent');
    overlay.classList.add('active');
    content.innerHTML = '<div class="modal-loading"><div class="spinner"></div><p>Memuat detail...</p></div>';

    try {
        const res  = await fetch(`${BASE_URL}api/lapangan/${id}`);
        const json = await res.json();
        const lap  = json.lapangan;
        const ul   = json.ulasan || [];
        if (!lap) { content.innerHTML = '<p>Data tidak ditemukan.</p>'; return; }

        const fasHTML = [
            lap.fasilitas_musholla     ? '<span class="modal-fas">🕌 Musholla</span>'     : '',
            lap.fasilitas_parkir_mobil ? '<span class="modal-fas">🚗 Parkir Mobil</span>' : '',
            lap.fasilitas_parkir_motor ? '<span class="modal-fas">🏍️ Parkir Motor</span>' : '',
            lap.fasilitas_kantin       ? '<span class="modal-fas">🍽️ Kantin</span>'       : '',
            lap.fasilitas_toilet       ? '<span class="modal-fas">🚻 Toilet</span>'        : '',
            lap.fasilitas_ac           ? '<span class="modal-fas">❄️ AC</span>'            : '',
            lap.fasilitas_tribun       ? '<span class="modal-fas">🏟️ Tribun</span>'       : '',
        ].filter(Boolean).join('');

        const ulHTML = ul.slice(0,3).map(u => `
            <div class="modal-ulasan-item">
                <div class="modal-ulasan-top">
                    <strong>${u.nama_pengulas}</strong>
                    <span>${'⭐'.repeat(u.rating)}</span>
                </div>
                <p>${u.komentar}</p>
            </div>`).join('') || '<p class="no-ulasan">Belum ada ulasan.</p>';

        content.innerHTML = `
            <div class="modal-img">
                <img src="${lap.foto_utama || ''}" alt="${lap.nama}"
                     onerror="this.src='https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=800'">
                <div class="modal-img-badge">⭐ ${parseFloat(lap.rating).toFixed(1)} · ${lap.total_ulasan} ulasan</div>
            </div>
            <div class="modal-body">
                <h2 class="modal-title">${lap.nama}</h2>
                <p class="modal-address">📍 ${lap.alamat}</p>
                <div class="modal-meta">
                    <span>💰 Rp ${Number(lap.harga_min).toLocaleString('id')} – ${Number(lap.harga_max).toLocaleString('id')}/jam</span>
                    <span>🏸 ${lap.jumlah_lapangan} lapangan</span>
                    <span>🕐 ${lap.jam_buka}</span>
                    <span>📊 Lantai ${lap.jenis_lantai || '-'}</span>
                </div>
                <div class="modal-fasilitas">${fasHTML || '<span class="no-fas">Info fasilitas tidak tersedia</span>'}</div>
                <div class="modal-ulasan"><h4>Ulasan Terbaru</h4>${ulHTML}</div>
                <div class="modal-actions">
                    <button class="btn-route btn-full"
                        onclick="showRouteOnMap(${lap.latitude},${lap.longitude})">
                        🧭 Navigasi ke Lokasi
                    </button>
                    <a href="${BASE_URL}lapangan/${lap.id}" class="btn-outline btn-full">📋 Detail Lengkap</a>
                </div>
            </div>`;

        map.flyTo([lap.latitude, lap.longitude], 17, {animate:true, duration:1});
    } catch(err) {
        content.innerHTML = '<p>❌ Gagal memuat detail.</p>';
    }
}

// ─── RUTE ──────────────────────────────────────────────────────────────────
function showRouteOnMap(destLat, destLng) {
    document.getElementById('modalOverlay').classList.remove('active');
    if (routingControl) { map.removeControl(routingControl); routingControl = null; }

    routingControl = L.Routing.control({
        waypoints: [L.latLng(POLMED_LAT, POLMED_LNG), L.latLng(destLat, destLng)],
        routeWhileDragging: false,
        addWaypoints: false,
        draggableWaypoints: false,
        fitSelectedRoutes: true,
        lineOptions: {styles:[{color:'#0B2447', weight:6, opacity:.85}]},
        createMarker: function(i, wp) {
            return L.marker(wp.latLng, {
                icon: L.divIcon({
                    html: `<div style="background:${i===0?'#E04A2F':'#0B2447'};width:22px;height:22px;border-radius:50%;border:3px solid white;box-shadow:0 2px 8px rgba(0,0,0,.3)"></div>`,
                    iconSize:[22,22], iconAnchor:[11,11], className:''
                })
            });
        },
        show: false,
    }).addTo(map);

    let btn = document.getElementById('clearRouteBtn');
    if (!btn) {
        btn = document.createElement('button');
        btn.id = 'clearRouteBtn';
        btn.className = 'clear-route-btn';
        btn.innerHTML = '✕ Hapus Rute';
        btn.onclick = () => {
            if (routingControl) { map.removeControl(routingControl); routingControl = null; }
            btn.remove();
        };
        const mapContainer = document.querySelector('.map-container');
        if (mapContainer) mapContainer.appendChild(btn);
    }
}

// ─── FILTER ────────────────────────────────────────────────────────────────
function initFilters() {
    const checkboxes = document.querySelectorAll('.filter-toggle input[type="checkbox"]');

    checkboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            this.checked ? activeFilters.add(this.value) : activeFilters.delete(this.value);
            applyFilters();
        });
    });

    const resetBtn = document.getElementById('resetFilter');
    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            checkboxes.forEach(cb => cb.checked = false);
            activeFilters.clear();
            loadAllLapangan(); // reset → tampilkan semua 10
        });
    }
}

// applyFilters: kumpulkan semua filter aktif (checkbox + slider harga) lalu fetch ulang
function applyFilters() {
    const params = {};

    // Filter fasilitas dari checkbox
    activeFilters.forEach(f => {
        // normalisasi: parkir_mobil & parkir_motor → parkir
        if (f === 'parkir_mobil' || f === 'parkir_motor' || f === 'parkir') {
            params['parkir'] = 'true';
        } else {
            params[f] = 'true';
        }
    });

    // Filter harga dari slider (jika ada di halaman)
    const slider = document.getElementById('priceSlider');
    if (slider && parseInt(slider.value) < parseInt(slider.max)) {
        params['harga_max'] = slider.value;
    }

    loadAllLapangan(params);
}

// ─── MODAL CLOSE ───────────────────────────────────────────────────────────
function initModal() {
    const closeBtn = document.getElementById('modalClose');
    const overlay  = document.getElementById('modalOverlay');
    if (closeBtn) closeBtn.addEventListener('click', () => overlay.classList.remove('active'));
    if (overlay)  overlay.addEventListener('click', function(e) {
        if (e.target === this) this.classList.remove('active');
    });
}

document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('map')) {
        initMap();
        // Auto-trigger rute jika datang dari halaman detail lapangan
        // URL format: /?route=lat,lng#peta
        const params = new URLSearchParams(window.location.search);
        const routeParam = params.get('route');
        if (routeParam) {
            const parts = routeParam.split(',');
            if (parts.length === 2) {
                const destLat = parseFloat(parts[0]);
                const destLng = parseFloat(parts[1]);
                if (!isNaN(destLat) && !isNaN(destLng)) {
                    // Scroll ke peta dulu
                    const mapEl = document.getElementById('map');
                    if (mapEl) mapEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    // Tunggu peta dan data lapangan siap, lalu tampilkan rute
                    const waitAndRoute = setInterval(() => {
                        if (map && allLapangan.length > 0) {
                            clearInterval(waitAndRoute);
                            showRouteOnMap(destLat, destLng);
                            // Bersihkan URL param tanpa reload
                            const cleanUrl = window.location.pathname + '#peta';
                            window.history.replaceState({}, document.title, cleanUrl);
                        }
                    }, 300);
                    // Timeout safety 10 detik
                    setTimeout(() => clearInterval(waitAndRoute), 10000);
                }
            }
        }
    }
});