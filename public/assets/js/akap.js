(function () {
    var form = document.querySelector('#pencarian form');
    var peta = document.getElementById('akap-peta');
    if (!form && !peta) { return; }

    // Nama:lintang:bujur:pulau (S=Sumatra J=Jawa B=Bali N=NTB K=Kalimantan W=Sulawesi)
    var kota = ('Banda Aceh:5.55:95.32:S,Lhokseumawe:5.18:97.15:S,Medan:3.59:98.67:S,Pematangsiantar:2.96:99.06:S,Sibolga:1.74:98.78:S,' +
        'Padang:-0.95:100.35:S,Bukittinggi:-0.31:100.37:S,Pekanbaru:0.51:101.45:S,Dumai:1.67:101.45:S,Jambi:-1.61:103.61:S,Palembang:-2.99:104.75:S,' +
        'Lubuklinggau:-3.30:102.86:S,Bengkulu:-3.80:102.27:S,Bandar Lampung:-5.43:105.26:S,' +
        'Cikarang:-6.31:107.17:J,Purwakarta:-6.56:107.44:J,Subang:-6.57:107.76:J,Indramayu:-6.33:108.32:J,Kuningan:-6.98:108.48:J,Cianjur:-6.82:107.14:J,Ciamis:-7.33:108.35:J,Brebes:-6.87:109.04:J,Pemalang:-6.89:109.38:J,Kebumen:-7.67:109.65:J,Purworejo:-7.71:110.01:J,Banjarnegara:-7.40:109.69:J,Temanggung:-7.32:110.17:J,Salatiga:-7.33:110.50:J,Boyolali:-7.53:110.60:J,Klaten:-7.71:110.61:J,Demak:-6.89:110.64:J,Jepara:-6.59:110.67:J,Rembang:-6.71:111.34:J,Blora:-6.97:111.42:J,Ngawi:-7.40:111.45:J,Pacitan:-8.20:111.09:J,Trenggalek:-8.05:111.71:J,Nganjuk:-7.60:111.90:J,Jombang:-7.55:112.23:J,Mojokerto:-7.47:112.43:J,Bojonegoro:-7.15:111.88:J,Lamongan:-7.12:112.42:J,Gresik:-7.16:112.65:J,Sidoarjo:-7.45:112.72:J,Pasuruan:-7.65:112.91:J,Probolinggo:-7.75:113.22:J,Lumajang:-8.13:113.22:J,Situbondo:-7.71:114.01:J,Solok:-0.79:100.66:S,Payakumbuh:-0.22:100.63:S,Muara Bungo:-1.49:102.11:S,Baturaja:-4.13:104.17:S,Metro:-5.11:105.31:S,' +
        'Merak:-5.93:106.00:J,Serang:-6.12:106.15:J,Tangerang:-6.18:106.63:J,Jakarta:-6.20:106.85:J,Depok:-6.40:106.82:J,Bogor:-6.60:106.80:J,Bekasi:-6.24:106.99:J,' +
        'Karawang:-6.32:107.34:J,Sukabumi:-6.92:106.93:J,Bandung:-6.92:107.61:J,Garut:-7.22:107.90:J,Tasikmalaya:-7.33:108.22:J,Cirebon:-6.73:108.55:J,' +
        'Tegal:-6.87:109.14:J,Pekalongan:-6.89:109.68:J,Purwokerto:-7.42:109.23:J,Cilacap:-7.73:109.02:J,Wonosobo:-7.36:109.90:J,Magelang:-7.48:110.22:J,' +
        'Semarang:-6.97:110.42:J,Kudus:-6.80:110.84:J,Pati:-6.75:111.04:J,Yogyakarta:-7.80:110.37:J,Surakarta:-7.57:110.83:J,Wonogiri:-7.82:110.92:J,' +
        'Madiun:-7.63:111.52:J,Ponorogo:-7.87:111.46:J,Kediri:-7.82:112.01:J,Tulungagung:-8.07:111.90:J,Blitar:-8.10:112.17:J,Tuban:-6.90:112.06:J,' +
        'Surabaya:-7.25:112.75:J,Malang:-7.98:112.63:J,Jember:-8.17:113.70:J,Banyuwangi:-8.22:114.37:J,Sumenep:-7.01:113.86:J,' +
        'Denpasar:-8.65:115.22:B,Singaraja:-8.11:115.09:B,Mataram:-8.58:116.12:N,Sumbawa Besar:-8.49:117.42:N,Bima:-8.46:118.73:N,' +
        'Pontianak:-0.03:109.34:K,Singkawang:0.91:108.98:K,Sintang:0.07:111.50:K,Palangka Raya:-2.21:113.92:K,Banjarmasin:-3.32:114.59:K,Balikpapan:-1.27:116.83:K,Samarinda:-0.50:117.15:K,' +
        'Makassar:-5.15:119.43:W,Parepare:-4.01:119.63:W,Palopo:-2.99:120.20:W,Toraja:-3.09:119.86:W,Palu:-0.90:119.87:W,Poso:-1.40:120.75:W,Gorontalo:0.54:123.06:W,Manado:1.47:124.84:W')
        .split(',').map(function (s) { var p = s.split(':'); return { n: p[0], pos: [+p[1], +p[2]], p: p[3] }; })
        .sort(function (a, b) { return a.n.localeCompare(b.n); });

    var opsi = kota.map(function (k, i) { return '<option value="' + i + '">' + k.n + '</option>'; }).join('');
    var urut = { S: 0, J: 1, B: 2, N: 3 };

    function darat(a, b) { return a.p === b.p || (a.p in urut && b.p in urut); }

    function jam(a, b, km) {
        var laju = (a.p === 'J' && b.p === 'J') ? 60 : 40;
        var kapal = a.p in urut ? Math.abs(urut[a.p] - urut[b.p]) * 3 : 0;
        return Math.max(1, Math.round(km / laju + kapal));
    }

    function hasil(box, a, b, km) {
        var sl = function (n) { return n === 'Surakarta' ? 'solo' : n.toLowerCase().replace(/ /g, '-'); };
        var o = sl(a.n), d = sl(b.n);
        var link = [['redBus', 'https://www.redbus.id/tiket-bus/' + o + '-ke-' + d],
            ['Traveloka', 'https://www.traveloka.com/id-id/bus-and-shuttle/route/' + o + '.' + d],
            ['tiket.com', 'https://www.tiket.com/id-id/bus-travel/rute/' + o + '-ke-' + d]];
        // RM-AMAN
        if (!(a.n === 'Jakarta' && ['Surabaya', 'Malang', 'Yogyakarta', 'Ponorogo', 'Padang', 'Denpasar'].indexOf(b.n) > -1)) {
            link = [['redBus', 'https://www.redbus.id/'], ['Traveloka', 'https://www.traveloka.com/id-id/bus-and-shuttle'], ['tiket.com', 'https://www.tiket.com/bus-travel']];
        } else if (b.n === 'Ponorogo') {
            link[1][1] = 'https://www.traveloka.com/id-id/bus-and-shuttle/to/ponorogo';
        }
        box.innerHTML = '<div class="card shadow-sm mt-3"><div class="card-body"><h5 class="fw-bold">' + a.n + ' &rarr; ' + b.n + '</h5>' +
            '<p class="mb-2">Sekitar <strong>' + jam(a, b, km) + ' jam</strong>, ' + Math.round(km) + ' km (perkiraan kasar, belum termasuk macet).</p>' +
            link.map(function (l) { return '<a class="btn btn-primary me-2 mb-2" target="_blank" rel="noopener" href="' + l[1] + '">Cek di ' + l[0] + '</a>'; }).join('') +
            '<p class="small text-muted mb-0">Ketersediaan trayek dan jam berangkat dicek di platform tujuan.</p></div></div>';
    }

    function lurus(a, b) {
        var r = Math.PI / 180;
        var x = Math.sin((b.pos[0] - a.pos[0]) * r / 2), y = Math.sin((b.pos[1] - a.pos[1]) * r / 2);
        var h = x * x + Math.cos(a.pos[0] * r) * Math.cos(b.pos[0] * r) * y * y;
        return 12742 * Math.asin(Math.sqrt(h)) * 1.3;
    }

    function pasang(asal, tujuan, box, gambar) {
        var a = kota[asal.value], b = kota[tujuan.value];
        if (!a || !b) { return; }
        if (a === b) { box.innerHTML = '<div class="alert alert-danger mt-3">Kota asal dan tujuan harus berbeda.</div>'; return; }
        if (!darat(a, b)) { box.innerHTML = '<div class="alert alert-danger mt-3">Kedua kota tidak terhubung jalur bus darat.</div>'; return; }
        hasil(box, a, b, lurus(a, b));
        if (gambar) { gambar(a, b); }
    }

    if (form) {
        var s = form.querySelectorAll('select');
        s[0].innerHTML = '<option value="">Pilih kota asal</option>' + opsi;
        s[1].innerHTML = '<option value="">Pilih kota tujuan</option>' + opsi;
        form.querySelector('input[type="date"]').required = false;
        var box = document.createElement('div');
        form.appendChild(box);
        form.addEventListener('submit', function (e) { e.preventDefault(); pasang(s[0], s[1], box); });
    }

    if (peta) {
        peta.innerHTML = '<div class="row g-2 mb-3"><div class="col-md-6"><label class="form-label">Kota asal</label><select class="form-select"><option value="">Pilih kota asal</option>' + opsi +
            '</select></div><div class="col-md-6"><label class="form-label">Kota tujuan</label><select class="form-select"><option value="">Pilih kota tujuan</option>' + opsi +
            '</select></div></div><div id="akap-map" style="height:460px;border-radius:12px;z-index:0"></div><div></div>';
        var css = document.createElement('link');
        css.rel = 'stylesheet';
        css.href = 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css';
        document.head.appendChild(css);
        var js = document.createElement('script');
        js.src = 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js';
        js.onload = mulai;
        document.body.appendChild(js);
    }

    function mulai() {
        var map = L.map('akap-map', { scrollWheelZoom: false }).setView([-2.5, 117], 5);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18, attribution: '&copy; OpenStreetMap' }).addTo(map);
        kota.forEach(function (k) { L.circleMarker(k.pos, { radius: 4 }).bindTooltip(k.n).addTo(map); });
        var layer = L.layerGroup().addTo(map), timer, ke = 0;
        var s = peta.querySelectorAll('select'), box = peta.lastChild;

        function jalan(titik) {
            clearInterval(timer);
            layer.clearLayers();
            var garis = L.polyline(titik, { weight: 4 }).addTo(layer);
            map.fitBounds(garis.getBounds(), { padding: [30, 30] });
            var ikon = L.divIcon({ className: '', iconSize: [34, 34], iconAnchor: [17, 17], html: '<div style="width:34px;height:34px;border-radius:50%;background:#102b50;display:flex;align-items:center;justify-content:center"><i class="bi bi-bus-front-fill" style="font-size:20px;color:#ffc928"></i></div>' });
            var bus = L.marker(titik[0], { icon: ikon }).addTo(layer), i = 0;
            var langkah = Math.max(1, Math.round(titik.length / 250));
            timer = setInterval(function () { i = (i + langkah) % titik.length; bus.setLatLng(titik[i]); }, 50);
        }

        function gambar(a, b) {
            var nomor = ++ke, lurusTitik = [];
            for (var i = 0; i <= 200; i++) {
                lurusTitik.push([a.pos[0] + (b.pos[0] - a.pos[0]) * i / 200, a.pos[1] + (b.pos[1] - a.pos[1]) * i / 200]);
            }
            jalan(lurusTitik);
            fetch('https://router.project-osrm.org/route/v1/driving/' + a.pos[1] + ',' + a.pos[0] + ';' + b.pos[1] + ',' + b.pos[0] + '?overview=full&geometries=geojson')
                .then(function (r) { return r.json(); })
                .then(function (d) {
                    if (nomor !== ke) { return; }
                    var r = d.routes[0];
                    jalan(r.geometry.coordinates.map(function (c) { return [c[1], c[0]]; }));
                    hasil(box, a, b, r.distance / 1000);
                })
                .catch(function () {});
        }

        s[0].onchange = s[1].onchange = function () { pasang(s[0], s[1], box, gambar); };
        // RM-KARTU
        var q = new URLSearchParams(location.search);
        ['asal', 'tujuan'].forEach(function (nama, n) {
            kota.forEach(function (k, i) { if (k.n === q.get(nama)) { s[n].value = i; } });
        });
        pasang(s[0], s[1], box, gambar);
    }
})();
// RM-OPERATOR
document.querySelectorAll('.jm-card').forEach(function (card) {
    var op = card.querySelector('.jm-op'), aksi = card.querySelector('.jm-actions');
    if (!op || !aksi) { return; }
    var nama = op.childNodes[0].textContent.trim();
    var info = document.createElement('p');
    info.className = 'small text-muted mt-2 mb-0';
    info.textContent = 'Di platform, pilih operator: ' + nama + ' (namanya tersalin saat tombol diklik).';
    aksi.after(info);
    aksi.addEventListener('click', function () {
        if (navigator.clipboard) { navigator.clipboard.writeText(nama).catch(function () {}); }
    });
});
// RM-NAVBAR
(function () {
    var dasar = document.currentScript.src.split('assets/js/')[0];
    var masuk = document.querySelector('a[href$="/login"]');
    var menu = [['', 'house-door-fill', 'Beranda'], ['fitur', 'grid-fill', 'Fitur'], ['rute', 'map-fill', 'Rute'], ['berita', 'newspaper', 'Berita'],
        ['login', 'person-circle', masuk ? 'Masuk' : 'Akun']];
    var nav = document.createElement('nav');
    nav.id = 'rm-bawah';
    menu.forEach(function (m) {
        var a = document.createElement('a');
        a.href = dasar + m[0];
        a.innerHTML = '<i class="bi bi-' + m[1] + '"></i><span>' + m[2] + '</span>';
        var jalur = location.href.split('?')[0].replace('index.php/', '').replace(/\/$/, '');
        if (jalur === (dasar + m[0]).replace(/\/$/, '')) { a.className = 'aktif'; }
        if (m[0] === 'login' && !masuk) {
            a.onclick = function (e) {
                var t = document.querySelector('.navbar-toggler');
                if (t) { e.preventDefault(); window.scrollTo(0, 0); t.click(); }
            };
        }
        nav.appendChild(a);
    });
    document.body.appendChild(nav);

    var css = document.createElement('style');
    css.textContent = '#rm-bawah{display:none}' +
        '@media (max-width:991px){' +
        '#rm-bawah{display:flex;position:fixed;left:0;right:0;bottom:0;z-index:1050;background:#102b50;padding:6px 0 calc(6px + env(safe-area-inset-bottom))}' +
        '#rm-bawah a{flex:1;display:flex;flex-direction:column;align-items:center;color:#c5d3ea;text-decoration:none;font-size:11px}' +
        '#rm-bawah i{font-size:20px}' +
        '#rm-bawah a.aktif{color:#ffc928;font-weight:700}' +
        'body{padding-bottom:64px}' +
        '#rm-ke-peta{bottom:76px!important}}';
    document.head.appendChild(css);
})();
// RM-JURUSAN
(function () {
    var m = location.pathname.match(/(jakarta-malang)|rute-bus\/([a-z]+-[a-z]+)/);
    if (!m) { return; }
    var p = (m[1] || m[2]).split('-'), o = p[0], d = p[1];
    document.querySelectorAll('.jm-actions a').forEach(function (a) {
        if (a.hostname.indexOf('redbus') > -1) { a.href = 'https://www.redbus.id/tiket-bus/' + o + '-ke-' + d; }
        if (a.hostname.indexOf('tiket.com') > -1) { a.href = 'https://www.tiket.com/id-id/bus-travel/rute/' + o + '-ke-' + d; }
    });
})();
// RM-FAVORIT
(function () {
    var hero = document.querySelector('.hero-section');
    if (!hero) { return; }
    var dasar = document.querySelector('script[src*="akap.js"]').src.split('assets/js/')[0];
    var css = document.createElement('style');
    css.textContent = '@keyframes rmJalan{from{left:-10%}to{left:105%}}' +
        '#rm-fav{text-align:center;padding:28px 12px;background:#f4f7fc}' +
        '#rm-fav a{display:inline-block;margin:5px;padding:10px 18px;border-radius:30px;background:#fff;color:#102b50;font-weight:600;text-decoration:none;box-shadow:0 2px 8px rgba(16,43,80,.12);transition:.2s}' +
        '#rm-fav a:hover{background:#ffc928;transform:translateY(-3px)}' +
        '.rm-jalan{position:relative;height:34px;overflow:hidden;border-bottom:3px dashed #9db4d8;margin-top:16px}' +
        '.rm-jalan i{position:absolute;bottom:0;font-size:26px;color:#1769e0;animation:rmJalan 8s linear infinite}';
    document.head.appendChild(css);
    var kotak = document.createElement('div');
    kotak.id = 'rm-fav';
    kotak.innerHTML = '<h5 class="fw-bold">Mau jalan ke mana dari Jakarta?</h5>' +
        ['Bandung', 'Semarang', 'Yogyakarta', 'Surabaya', 'Malang', 'Denpasar'].map(function (k) {
            return '<a href="' + dasar + 'rute?asal=Jakarta&tujuan=' + k + '">' + k + '</a>';
        }).join('') +
        '<div class="rm-jalan"><i class="bi bi-bus-front-fill"></i></div>';
    hero.after(kotak);
})();
// RM-FAQ
(function () {
    var kartu = document.querySelector('.feature-card');
    if (!kartu) { return; }
    var css = document.createElement('style');
    css.textContent = '.feature-card{transition:.25s}.feature-card:hover{transform:translateY(-10px);box-shadow:0 16px 32px rgba(23,105,224,.2)!important}';
    document.head.appendChild(css);
    var tanya = [['Apakah harganya pasti sama di platform?', 'Tidak selalu. Harga di RouteMate hanya perkiraan, harga akhir mengikuti redBus, Traveloka, atau tiket.com.'],
        ['Apakah bisa beli tiket di RouteMate?', 'Pemesanan dilakukan di platform tujuan.'],
        ['Apakah bus di peta adalah posisi asli?', 'Bukan. Itu animasi untuk menggambarkan jalur perjalanan.'],
        ['Jam perjalanan dihitung dari mana?', 'Di Peta Rute, diperkirakan dari jarak dan kecepatan rata-rata, belum termasuk macet.']];
    var kotak = document.createElement('div');
    kotak.className = 'mt-5';
    kotak.innerHTML = '<h4 class="fw-bold text-center mb-3">Pertanyaan yang Sering Ditanyakan</h4>' + tanya.map(function (t) {
        return '<details class="card border-0 shadow-sm rounded-4 p-3 mb-2"><summary class="fw-bold">' + t[0] + '</summary><p class="mt-2 mb-0 text-muted">' + t[1] + '</p></details>';
    }).join('');
    kartu.closest('.row').after(kotak);
})();
// RM-CARAPAKAI
(function () {
    var kartu = document.querySelector('.feature-card');
    if (!kartu) { return; }
    var dasar = document.querySelector('script[src*="akap.js"]').src.split('assets/js/')[0];
    var langkah = [['geo-alt-fill', 'Pilih Kota', 'Tentukan kota asal dan tujuan.'],
        ['map-fill', 'Lihat Rute', 'Cek jalur, jarak, dan perkiraan jam.'],
        ['ticket-perforated-fill', 'Cek Tiket', 'Lanjut ke redBus, Traveloka, atau tiket.com.']];
    var kotak = document.createElement('div');
    kotak.className = 'mt-5 text-center';
    kotak.innerHTML = '<h4 class="fw-bold mb-3">Cara Pakai RouteMate</h4><div class="row g-3">' + langkah.map(function (l, i) {
        return '<div class="col-md-4"><div class="card border-0 shadow-sm rounded-4 p-4 h-100"><i class="bi bi-' + l[0] + ' fs-1 text-primary"></i>' +
            '<h5 class="fw-bold mt-2">' + (i + 1) + '. ' + l[1] + '</h5><p class="text-muted mb-0">' + l[2] + '</p></div></div>';
    }).join('') + '</div><a class="btn btn-warning btn-lg fw-bold mt-4" href="' + dasar + 'rute">Coba Peta Rute</a>';
    kartu.closest('.row').after(kotak);
})();
// RM-RAPI
(function () {
    var s = document.createElement('style');
    s.textContent = '@media (max-width:768px){' +
    'html,body{overflow-x:hidden}' +
    'section{padding-top:28px!important;padding-bottom:28px!important}' +
    'h1{font-size:1.6rem!important}h2{font-size:1.3rem!important}h4{font-size:1.1rem!important}' +
    'input,select,textarea{font-size:16px!important}img{max-width:100%}table{display:block;overflow-x:auto}' +
    '.hero-section,.page-banner,.page-header{text-align:center}' +
    '.hero-greeting{justify-content:center;text-align:left}' +
    '.hero-section .hero-icon{width:110px!important;height:110px!important;margin:16px auto 0!important;display:flex!important;align-items:center;justify-content:center}' +
    '.hero-section .hero-icon i{font-size:52px!important}' +
    '#pencarian,#pencarian .search-card{margin-top:0!important;transform:none!important}' +
    '#pencarian .search-card{padding:16px!important}#pencarian .btn,.cta-section .btn{width:100%}' +
    '#rm-fav{padding:16px 12px!important;display:flex;flex-wrap:wrap;justify-content:center;gap:8px}' +
    '#rm-fav h5,#rm-fav .rm-jalan{width:100%;margin-bottom:0}#rm-fav a{margin:0;padding:8px 14px}' +
    'body .row:has(.route-card),body .row:has(.news-card){flex-wrap:nowrap;overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:10px}' +
    'body .row>div:has(.route-card),body .row>div:has(.news-card){flex:0 0 82%;width:82%;scroll-snap-align:start}' +
    '.route-card,.news-card{height:100%;padding:16px!important}' +
    '.step-card,.feature-card{padding:18px 16px!important;text-align:center}' +
    '.stats-section .row>div{width:50%}' +
    '.card .btn.me-2{display:block;width:100%;margin-right:0!important}' +
    '.footer-custom{padding:20px 0!important;font-size:13px}' +
    '#debug-icon{display:none!important}}';
    document.head.appendChild(s);
})();
// RM-SAMPING
(function () {
    var s = document.createElement('style');
    var h = 'html body .hero-section ';
    s.textContent = '@media (max-width:768px){' +
    h + '.row{flex-wrap:nowrap!important;align-items:center;text-align:left;--bs-gutter-x:10px}' +
    h + '.row>div{width:66%!important;flex:0 0 66%!important;text-align:left}' +
    h + '.row>div:has(.hero-icon){width:34%!important;flex:0 0 34%!important}' +
    h + 'h1{font-size:1.35rem!important}' +
    h + '.row p{display:block!important;font-size:11.5px!important;line-height:1.5!important}' +
    h + '.btn{font-size:13px!important;min-height:38px;padding:8px 12px}' +
    h + '.hero-icon{width:100px!important;height:100px!important;margin:0 auto!important}' +
    h + '.hero-icon i{font-size:48px!important}}';
    document.head.appendChild(s);
})();
// RM-LANDSCAPE
(function () {
    var s = document.createElement('style');
    var h = 'html body .hero-section ';
    s.textContent = '@media (orientation:landscape) and (max-width:991px){' +
    'html body .navbar{padding-top:4px!important;padding-bottom:4px!important}' +
    'html body .hero-section{padding:12px 0!important;min-height:0!important;text-align:left!important}' +
    h + '.row{flex-wrap:nowrap!important;align-items:center}' +
    h + '.row>div{width:65%!important;flex:0 0 65%!important}' +
    h + '.row>div:has(.hero-icon){width:35%!important;flex:0 0 35%!important}' +
    h + 'h1{font-size:1.5rem!important;margin-bottom:6px!important}' +
    h + '.row p{display:block!important;font-size:12px!important;line-height:1.4!important;margin-bottom:8px!important}' +
    h + '.btn{font-size:13px!important;min-height:36px;padding:6px 12px}' +
    h + '.hero-icon{display:flex!important;align-items:center;justify-content:center;width:130px!important;height:130px!important;margin:0 auto!important}' +
    h + '.hero-icon i{font-size:60px!important}' +
    '#rm-bawah{padding:2px 0!important}#rm-bawah i{font-size:16px!important}' +
    'body{padding-bottom:46px!important}}';
    document.head.appendChild(s);
})();
// RM-ULASAN
(function () {
    if (!document.querySelector('.hero-section')) { return; }
    var url = document.querySelector('script[src*="akap.js"]').src.split('assets/js/')[0] + 'index.php/ulasan';
    var box = document.createElement('div');
    box.className = 'container py-4';
    box.style.maxWidth = '720px';
    box.innerHTML = '<h4 class="fw-bold text-center">Rating &amp; Komentar</h4><p class="text-center text-muted" id="rm-rata"></p>' +
        '<div class="card border-0 shadow-sm rounded-4 p-3 mb-3"><div id="rm-bintang" class="text-center"></div>' +
        '<input class="form-control mb-2" maxlength="30" placeholder="Nama kamu">' +
        '<textarea class="form-control mb-2" maxlength="300" rows="2" placeholder="Tulis komentar"></textarea>' +
        '<button type="button" class="btn btn-primary rm-kirim">Kirim</button><div class="small mt-2" id="rm-pesan"></div></div><div id="rm-daftar"></div>';
    var sebelum = document.querySelector('.footer-custom');
    if (sebelum) { sebelum.before(box); } else { document.body.appendChild(box); }

    var nilai = 0, nama = box.querySelector('input'), isi = box.querySelector('textarea'), kirim = box.querySelector('.rm-kirim');
    var pesan = box.querySelector('#rm-pesan'), bintang = [];
    [1, 2, 3, 4, 5].forEach(function (n) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'btn btn-link p-1 fs-2 text-warning text-decoration-none';
        b.textContent = '\u2606';
        b.setAttribute('aria-label', n + ' bintang');
        b.onclick = function () { nilai = n; bintang.forEach(function (x, j) { x.textContent = j < n ? '\u2605' : '\u2606'; }); };
        bintang.push(b);
        box.querySelector('#rm-bintang').appendChild(b);
    });

    function muat() {
        fetch(url).then(function (r) { return r.json(); }).then(function (d) {
            box.querySelector('#rm-rata').textContent = d.total > 0 ? '\u2605 ' + Number(d.rata).toFixed(1) + ' dari ' + d.total + ' ulasan' : 'Belum ada ulasan.';
            var daftar = box.querySelector('#rm-daftar');
            daftar.innerHTML = '';
            d.data.forEach(function (x) {
                var c = document.createElement('div');
                c.className = 'card border-0 shadow-sm rounded-4 p-3 mb-2';
                var j = document.createElement('strong');
                j.textContent = x.nama + '  ' + '\u2605'.repeat(Number(x.bintang));
                var p = document.createElement('div');
                p.textContent = x.komentar;
                c.append(j, p);
                daftar.appendChild(c);
            });
        }).catch(function () { pesan.textContent = 'Ulasan belum bisa dimuat.'; });
    }

    kirim.onclick = function () {
        if (!nilai || !nama.value.trim() || !isi.value.trim()) { pesan.textContent = 'Isi bintang, nama, dan komentar dulu.'; return; }
        var data = new FormData();
        data.append('nama', nama.value);
        data.append('komentar', isi.value);
        data.append('bintang', nilai);
        kirim.disabled = true;
        fetch(url, { method: 'POST', body: data, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) {
                if (!r.ok) { throw new Error(); }
                isi.value = '';
                pesan.textContent = 'Terima kasih atas ulasannya!';
                muat();
            })
            .catch(function () { pesan.textContent = 'Gagal mengirim. Coba lagi sebentar.'; })
            .finally(function () { kirim.disabled = false; });
    };
    muat();
})();
// RM-SETELAN
(function () {
    function ambil(k, d) { try { return localStorage.getItem(k) || d; } catch (e) { return d; } }
    function simpan(k, v) { try { localStorage.setItem(k, v); } catch (e) {} }
    var bahasa = ambil('rmBahasa', 'id'), tema = ambil('rmTema', 'light'), negara = ambil('rmNegara', 'ID');
    var dasar = document.querySelector('script[src*="akap.js"]').src.split('assets/js/')[0];

    var css = document.createElement('style');
    css.textContent = 'html[data-bs-theme=dark] body,html[data-bs-theme=dark] section:not(.hero-section):not(.page-banner):not(.cta-section):not(.stats-section),html[data-bs-theme=dark] #rm-fav{background:#0f1726!important;color:#e5ecf7!important}' +
        'html[data-bs-theme=dark] .card,html[data-bs-theme=dark] .search-card,html[data-bs-theme=dark] .step-card,html[data-bs-theme=dark] .feature-card,html[data-bs-theme=dark] .news-card,html[data-bs-theme=dark] .jm-card,html[data-bs-theme=dark] .modal-content,html[data-bs-theme=dark] #rm-fav a{background:#1a2438!important;color:#e5ecf7!important}' +
        'html[data-bs-theme=dark] h1,html[data-bs-theme=dark] h2,html[data-bs-theme=dark] h3,html[data-bs-theme=dark] h4,html[data-bs-theme=dark] h5,html[data-bs-theme=dark] label{color:#f2f6ff!important}' +
        'html[data-bs-theme=dark] p,html[data-bs-theme=dark] .text-muted{color:#aab8d0!important}' +
        '#rm-panel{display:none;position:fixed;inset:0;z-index:2000;background:rgba(0,0,0,.6);align-items:center;justify-content:center;padding:16px}' +
        '.goog-te-banner-frame,.skiptranslate iframe{display:none!important}body{top:0!important}';
    document.head.appendChild(css);
    document.documentElement.setAttribute('data-bs-theme', tema);

    var panel = document.createElement('div');
    panel.id = 'rm-panel';
    panel.innerHTML = '<div class="card p-3 rounded-4 w-100" style="max-width:380px"><h5 class="fw-bold">Pengaturan</h5>' +
        '<label class="mt-2">Bahasa</label><select class="form-select notranslate" id="rm-bhs"><option value="id">Indonesia</option><option value="en">English</option></select>' +
        '<label class="mt-2">Negara</label><select class="form-select notranslate" id="rm-neg"></select>' +
        '<label class="mt-2">Tampilan</label><select class="form-select" id="rm-tema"><option value="light">Terang</option><option value="dark">Gelap</option></select>' +
        '<a class="btn btn-primary mt-3" id="rm-akun">Masuk</a><button type="button" class="btn btn-outline-secondary mt-2" id="rm-tutup">Tutup</button></div>';
    document.body.appendChild(panel);

    var kode = 'AD AE AF AG AL AM AO AR AT AU AZ BA BB BD BE BF BG BH BI BJ BN BO BR BS BT BW BY BZ CA CD CF CG CH CI CL CM CN CO CR CU CV CY CZ DE DJ DK DM DO DZ EC EE EG ER ES ET FI FJ FM FR GA GB GD GE GH GM GN GQ GR GT GW GY HN HR HT HU ID IE IL IN IQ IR IS IT JM JO JP KE KG KH KI KM KN KP KR KW KZ LA LB LC LI LK LR LS LT LU LV LY MA MC MD ME MG MH MK ML MM MN MR MT MU MV MW MX MY MZ NA NE NG NI NL NO NP NR NZ OM PA PE PG PH PK PL PS PT PW PY QA RO RS RU RW SA SB SC SD SE SG SI SK SL SM SN SO SR SS ST SV SY SZ TD TG TH TJ TL TM TN TO TR TT TV TZ UA UG US UY UZ VA VC VE VN VU WS YE ZA ZM ZW'.split(' ');
    var nama = new Intl.DisplayNames([bahasa], { type: 'region' });
    var neg = panel.querySelector('#rm-neg'), bhs = panel.querySelector('#rm-bhs'), tm = panel.querySelector('#rm-tema');
    kode.map(function (k) { return [k, nama.of(k)]; }).sort(function (a, b) { return a[1].localeCompare(b[1]); })
        .forEach(function (n) { neg.add(new Option(n[1], n[0])); });
    neg.value = negara; bhs.value = bahasa; tm.value = tema;

    neg.onchange = function () { simpan('rmNegara', neg.value); };
    tm.onchange = function () { simpan('rmTema', tm.value); document.documentElement.setAttribute('data-bs-theme', tm.value); };
    bhs.onchange = function () {
        simpan('rmBahasa', bhs.value);
        if (bhs.value === 'en') { document.cookie = 'googtrans=/id/en;path=/'; }
        else {
            ['', ';domain=' + location.hostname, ';domain=.' + location.hostname].forEach(function (d) {
                document.cookie = 'googtrans=;expires=Thu, 01 Jan 1970 00:00:00 GMT;path=/' + d;
            });
        }
        location.reload();
    };

    var keluar = document.querySelector('a[href$="/logout"]'), akun = panel.querySelector('#rm-akun');
    akun.href = keluar ? keluar.href : dasar + 'index.php/login';
    if (keluar) { akun.textContent = 'Keluar'; }
    function buka(e) { e.preventDefault(); panel.style.display = 'flex'; }
    panel.querySelector('#rm-tutup').onclick = function () { panel.style.display = 'none'; };

    var bawah = document.querySelector('#rm-bawah a:last-child');
    if (bawah) { bawah.querySelector('span').textContent = 'Akun'; bawah.onclick = buka; }
    var menu = document.querySelector('.navbar-nav');
    if (menu) {
        var li = document.createElement('li');
        li.className = 'nav-item';
        li.innerHTML = '<a class="nav-link" href="#" aria-label="Pengaturan"><i class="bi bi-gear-fill"></i></a>';
        li.firstChild.onclick = buka;
        menu.appendChild(li);
    }
    var merek = document.querySelector('.navbar-brand');
    if (merek) { merek.classList.add('notranslate'); }

    if (bahasa === 'en') {
        document.cookie = 'googtrans=/id/en;path=/';
        var wadah = document.createElement('div');
        wadah.id = 'rm-google';
        wadah.style.display = 'none';
        document.body.appendChild(wadah);
        window.rmTerjemah = function () { new google.translate.TranslateElement({ pageLanguage: 'id', includedLanguages: 'en' }, 'rm-google'); };
        var g = document.createElement('script');
        g.src = 'https://translate.google.com/translate_a/element.js?cb=rmTerjemah';
        document.body.appendChild(g);
    }
})();
// RM-DRAWER
(function () {
    var panel = document.getElementById('rm-panel');
    if (!panel) { return; }
    var en = document.cookie.indexOf('googtrans=/id/en') > -1;
    var t = en ? ['More', 'Language', 'Country', 'Appearance', 'Sign in', 'Sign out', 'Light', 'Dark']
        : ['Lainnya', 'Bahasa', 'Negara', 'Tampilan', 'Masuk', 'Keluar', 'Terang', 'Gelap'];
    var css = document.createElement('style');
    css.textContent = '#rm-panel{justify-content:flex-end!important;align-items:stretch!important;padding:0!important}' +
        '#rm-lembar{width:min(86%,360px);height:100%;overflow-y:auto;background:#fff;color:#17202e;animation:rmGeser .25s ease-out}' +
        '@keyframes rmGeser{from{transform:translateX(100%)}}' +
        '.rm-kepala{display:flex;justify-content:space-between;align-items:center;padding:20px;font-size:22px;font-weight:700}' +
        '.rm-baris{position:relative;display:flex;align-items:center;gap:16px;padding:16px 20px;border:0;border-top:1px solid #e6e9ef;background:none;color:inherit;width:100%;text-align:left;text-decoration:none}' +
        '.rm-baris>i:first-child{font-size:22px;width:26px}.rm-baris .rm-teks{flex:1}.rm-baris small{display:block;color:#7b8494}' +
        '.rm-baris select{position:absolute;inset:0;width:100%;opacity:0;font-size:16px}' +
        '.rm-tutup{border:0;background:none;color:inherit;font-size:28px}' +
        'html[data-bs-theme=dark] #rm-lembar{background:#141d2e;color:#eef3fc}html[data-bs-theme=dark] .rm-baris{border-color:#2a3650}';
    document.head.appendChild(css);

    var bhs = panel.querySelector('#rm-bhs'), neg = panel.querySelector('#rm-neg'), tema = panel.querySelector('#rm-tema');
    var akun = panel.querySelector('#rm-akun'), tutup = panel.querySelector('#rm-tutup');
    tema.options[0].text = t[6];
    tema.options[1].text = t[7];

    var lembar = document.createElement('div');
    lembar.id = 'rm-lembar';
    lembar.className = 'notranslate';
    lembar.innerHTML = '<div class="rm-kepala"><span>' + t[0] + '</span></div>';
    tutup.className = 'rm-tutup';
    tutup.textContent = '\u00d7';
    tutup.setAttribute('aria-label', 'Tutup');
    lembar.firstChild.appendChild(tutup);

    function baris(ikon, judul, pilih) {
        var d = document.createElement('div');
        d.className = 'rm-baris';
        d.innerHTML = '<i class="bi bi-' + ikon + '"></i><span class="rm-teks">' + judul + '<small></small></span><i class="bi bi-chevron-right"></i>';
        var kecil = d.querySelector('small');
        function isi() { kecil.textContent = pilih.options[pilih.selectedIndex].text; }
        pilih.className = '';
        pilih.setAttribute('aria-label', judul);
        pilih.addEventListener('change', isi);
        d.appendChild(pilih);
        isi();
        lembar.appendChild(d);
    }
    baris('translate', t[1], bhs);
    baris('globe', t[2], neg);
    baris('moon-stars', t[3], tema);

    var keluar = /logout/.test(akun.href);
    akun.className = 'rm-baris';
    akun.innerHTML = '<i class="bi bi-box-arrow-' + (keluar ? 'right' : 'in-right') + '"></i><span class="rm-teks">' + (keluar ? t[5] : t[4]) + '</span><i class="bi bi-chevron-right"></i>';
    lembar.appendChild(akun);

    panel.innerHTML = '';
    panel.appendChild(lembar);
    panel.onclick = function (e) { if (e.target === panel) { panel.style.display = 'none'; } };
})();
// RM-PROFIL
(function () {
    var lembar = document.getElementById('rm-lembar');
    var ikon = document.querySelector('.navbar .bi-person-circle');
    if (!lembar || !ikon) { return; }
    var elemen = ikon.parentElement;
    var nama = elemen.textContent.trim();
    if (!nama) { return; }

    var profil = document.createElement('div');
    profil.className = 'rm-baris notranslate';
    profil.innerHTML = '<i class="bi bi-person-circle"></i><span class="rm-teks fw-bold"></span>';
    profil.querySelector('span').textContent = nama;
    lembar.firstChild.after(profil);

    (elemen.closest('li') || elemen).style.setProperty('display', 'none', 'important');
    var keluar = document.querySelector('.navbar a[href$="/logout"]');
    if (keluar) { (keluar.closest('li') || keluar).style.setProperty('display', 'none', 'important'); }
})();
// RM-GAYA
(function () {
    var css = document.createElement('style');
    css.textContent = 'body .hero-section,body .page-banner{background:#102b50!important}' +
        'body .hero-section::before,body .hero-section::after,body .page-banner::before,body .page-banner::after{display:none!important}' +
        'body .card,body .search-card,body .route-card,body .step-card,body .feature-card,body .news-card{border-radius:8px!important;box-shadow:none!important;border:1px solid rgba(130,150,180,.3)!important}' +
        'body .route-card{background:#163a68!important}' +
        'body .feature-card:hover,body #rm-fav a:hover{transform:none!important}' +
        'body #rm-fav a{border-radius:6px;box-shadow:none;border:1px solid #9db4d8}' +
        '.rm-foto{width:100%;max-height:300px;object-fit:cover;border-radius:8px;border-bottom:5px solid #ffc928}';
    document.head.appendChild(css);

    var judul = document.querySelector('.hero-section h1');
    if (judul) {
        judul.innerHTML = 'Mau naik bus ke mana?<br><span style="color:#ffc928">Cek dulu rute dan harganya.</span>';
        var teks = judul.parentElement.querySelector('p:not(.hero-greeting p)');
        if (teks) { teks.textContent = 'Lihat perkiraan jarak, lama di jalan, dan harga sebelum pesan di redBus, Traveloka, atau tiket.com.'; }
    }

    document.querySelectorAll('h4').forEach(function (h) {
        if (h.textContent.trim() === 'Cara Pakai RouteMate') { h.parentElement.style.display = 'none'; }
    });

    var bulat = document.querySelector('.hero-section .hero-icon');
    if (bulat) {
        var dasar = document.querySelector('script[src*="akap.js"]').src.split('assets/js/')[0];
        var foto = new Image();
        foto.className = 'rm-foto';
        foto.alt = 'Foto bus';
        foto.onload = function () { bulat.replaceWith(foto); };
        foto.src = dasar + 'assets/foto-bus.jpg';
    }
})();
// RM-TANPAGARIS
(function () {
    var s = document.createElement('style');
    s.textContent = '@media (max-width:991px){.navbar-toggler{display:none!important}}';
    document.head.appendChild(s);
})();
// RM-KARTUAKUN
(function () {
    var lembar = document.getElementById('rm-lembar');
    var bhs = document.getElementById('rm-bhs');
    if (!lembar || !bhs) { return; }
    var en = bhs.value === 'en';
    var isiNama = lembar.querySelector('.rm-teks.fw-bold');
    var nama = isiNama ? isiNama.textContent : (en ? 'Guest' : 'Tamu');
    if (isiNama) { isiNama.closest('.rm-baris').remove(); }

    var css = document.createElement('style');
    css.textContent = '.rm-pemandangan{position:relative;height:150px;overflow:hidden;background:#f4a259;color:#fff;padding:24px 20px}' +
        '.rm-pemandangan:before{content:"";position:absolute;right:30px;top:20px;width:40px;height:40px;border-radius:50%;background:#ffe08a}' +
        '.rm-pemandangan:after{content:"";position:absolute;left:0;right:0;bottom:0;height:34px;background:#102b50;border-top:4px solid #ffc928}' +
        '.rm-pemandangan b{position:relative;display:block;font-size:22px;text-shadow:0 1px 4px rgba(0,0,0,.4)}' +
        '.rm-pemandangan small{position:relative;text-shadow:0 1px 4px rgba(0,0,0,.4)}' +
        '.rm-pemandangan i{position:absolute;bottom:14px;z-index:1;font-size:30px;color:#ffc928;animation:rmLewat 7s linear infinite}' +
        '@keyframes rmLewat{from{left:-15%}to{left:105%}}';
    document.head.appendChild(css);

    var kepala = lembar.firstChild;
    kepala.firstElementChild.textContent = en ? 'Account' : 'Akun';

    var kartu = document.createElement('div');
    kartu.className = 'rm-pemandangan';
    kartu.innerHTML = '<b></b><small></small><i class="bi bi-bus-front-fill"></i>';
    kartu.querySelector('b').textContent = nama;
    kartu.querySelector('small').textContent = en ? 'Have a safe trip!' : 'Selamat jalan, hati-hati di perjalanan!';
    kepala.after(kartu);

    var pilihan = document.createElement('div');
    pilihan.className = 'p-3';
    pilihan.innerHTML = '<div class="fw-bold mb-2">' + (en ? 'Use RouteMate in your language' : 'Pakai RouteMate dalam bahasamu') + '</div>';
    [['en', 'English'], ['id', 'Bahasa Indonesia']].forEach(function (p) {
        var b = document.createElement('button');
        b.type = 'button';
        b.textContent = p[1];
        b.className = 'btn me-2 ' + (bhs.value === p[0] ? 'btn-primary' : 'btn-outline-secondary');
        b.onclick = function () {
            if (bhs.value === p[0]) { return; }
            bhs.value = p[0];
            bhs.dispatchEvent(new Event('change'));
        };
        pilihan.appendChild(b);
    });
    kartu.after(pilihan);
    bhs.closest('.rm-baris').style.display = 'none';
})();
// RM-ANGGOTA
(function () {
    var kartu = document.querySelector('.rm-pemandangan');
    if (!kartu) { return; }
    var en = document.getElementById('rm-bhs').value === 'en';
    var roda = function (x) {
        return '<g class="rm-roda" style="transform-origin:' + x + 'px 34px"><circle cx="' + x + '" cy="34" r="7" fill="#1b1f27"/><path d="M' + (x - 4) + ' 34h8M' + x + ' 30v8" stroke="#cfd6e4" stroke-width="1.5"/></g>';
    };
    var bus = '<svg viewBox="0 0 96 42" width="96" height="42"><rect x="2" y="3" width="90" height="30" rx="7" fill="#fff"/>' +
        '<path d="M2 23h90v5q0 5-7 5H9q-7 0-7-7z" fill="#1769e0"/><path d="M2 21h90" stroke="#ffc928" stroke-width="3"/>' +
        [8, 22, 36, 50, 64].map(function (x) { return '<rect x="' + x + '" y="8" width="11" height="10" rx="2" fill="#102b50"/>'; }).join('') +
        '<path d="M79 8h7q5 2 5 10H79z" fill="#8fd0ff"/>' + roda(22) + roda(72) + '</svg>';
    var lama = kartu.querySelector('i');
    var wadah = document.createElement('span');
    wadah.className = 'rm-bus';
    wadah.innerHTML = bus;
    if (lama) { lama.replaceWith(wadah); } else { kartu.appendChild(wadah); }

    var css = document.createElement('style');
    css.textContent = '.rm-bus{position:absolute;bottom:8px;z-index:1;line-height:0;animation:rmLewat 9s linear infinite}' +
        '.rm-roda{animation:rmPutar .8s linear infinite}@keyframes rmPutar{to{transform:rotate(360deg)}}';
    document.head.appendChild(css);

    var dasar = document.querySelector('script[src*="akap.js"]').src.split('assets/js/')[0];
    fetch(dasar + 'index.php/akun-info').then(function (r) { return r.json(); }).then(function (d) {
        if (!d.sejak) { return; }
        var tgl = new Date(d.sejak.replace(' ', 'T'));
        if (isNaN(tgl)) { return; }
        var baris = document.createElement('small');
        baris.className = 'd-block fw-bold';
        baris.textContent = (en ? 'RouteMate member since ' : 'Anggota RouteMate sejak ') +
            tgl.toLocaleDateString(en ? 'en-US' : 'id-ID', { month: 'long', year: 'numeric' });
        kartu.querySelector('b').after(baris);
    }).catch(function () {});
})();
// RM-IKSAN
(function () {
    function logo() {
        document.querySelectorAll('a[href*="redbus"], a[href*="traveloka"], a[href*="tiket.com"]').forEach(function (a) {
            if (a.querySelector('.rm-logo')) { return; }
            var g = document.createElement('img');
            g.className = 'rm-logo';
            g.alt = '';
            g.src = 'https://www.google.com/s2/favicons?sz=64&domain=' + a.hostname;
            g.style.cssText = 'width:20px;height:20px;margin-right:6px;vertical-align:middle;background:#fff;border-radius:4px;padding:1px';
            a.prepend(g);
        });
    }
    logo();
    new MutationObserver(logo).observe(document.body, { childList: true, subtree: true });

    var merek = document.querySelector('.navbar-brand');
    if (merek && /\/admin(\/|$|\?)/.test(location.href)) {
        merek.innerHTML = '<i class="bi bi-shield-lock-fill"></i> RouteMate Admin';
    }
})();
// RM-TIKET
(function () {
    var kode = { jakarta: 'a102813', bandung: 'a103859', yogyakarta: 'a107442', semarang: 'a106587', surabaya: 'a103570', denpasar: 'a102747',
        tangerang: 'a100330', bekasi: 'a103896', bogor: 'a103909', surakarta: 'a106469', sukabumi: 'a103916', kudus: 'a106965', garut: 'a104524',
        karawang: 'a104307', serang: 'a100344', malang: 'a103760', depok: 'a103988', medan: 'a106161' };

    function kota(n) { n = n.trim(); return n.toLowerCase() === 'surakarta' ? 'Solo' : n; }

    document.addEventListener('click', function (e) {
        var a = e.target.closest('a[href*="traveloka"]');
        if (!a) { return; }
        var asal, tujuan, judul = a.closest('.card-body');
        var h = judul && judul.querySelector('h5');
        var m = location.pathname.match(/(jakarta-malang)|rute-bus\/([a-z]+-[a-z]+)/);
        if (h && h.textContent.indexOf('\u2192') > -1) {
            var p = h.textContent.split('\u2192'); asal = p[0]; tujuan = p[1];
        } else if (m) {
            var q = (m[1] || m[2]).split('-'); asal = q[0]; tujuan = q[1];
        } else { return; }
        asal = asal.trim().toLowerCase(); tujuan = tujuan.trim().toLowerCase();
        if (!kode[asal] || !kode[tujuan]) { return; }

        var isian = document.querySelector('#pencarian input[type="date"]');
        var chip = document.querySelector('.jm-dates a.active');
        var tgl = (isian && isian.value) || new URLSearchParams(location.search).get('date') ||
            (chip && chip.href && new URL(chip.href).searchParams.get('date'));
        var d = tgl ? new Date(tgl + 'T00:00') : new Date();
        var dua = function (x) { return ('0' + x).slice(-2); };
        var nama = function (x) { return kota(x.charAt(0).toUpperCase() + x.slice(1)); };

        a.href = 'https://www.traveloka.com/id-id/bus-and-shuttle/search?' + new URLSearchParams({
            st: kode[asal] + '.' + kode[tujuan], stt: 'CITY_GEO.CITY_GEO', stn: nama(asal) + '.' + nama(tujuan),
            dt: dua(d.getDate()) + '-' + dua(d.getMonth() + 1) + '-' + d.getFullYear() + '.null',
            ps: '1', tab: 'BUS', pd: 'EXTRANET', initialTab: 'BUS', entry: 'BUS', action: 'SEARCH_FORM'
        });
    }, true);
})();
// RM-REDBUS
(function () {
    var kota = {
        jakarta: { id: '193490', nama: 'Jakarta', slug: 'jakarta' },
        malang: { id: '194481', nama: 'Terminal Arjosari, Malang', slug: 'terminal-arjosari' }
    };
    var bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

    document.addEventListener('click', function (e) {
        var a = e.target.closest('a[href*="redbus"]');
        if (!a) { return; }
        var asal, tujuan, kartu = a.closest('.card-body');
        var h = kartu && kartu.querySelector('h5');
        var m = location.pathname.match(/(jakarta-malang)|rute-bus\/([a-z]+-[a-z]+)/);
        if (h && h.textContent.indexOf('\u2192') > -1) {
            var p = h.textContent.split('\u2192'); asal = p[0]; tujuan = p[1];
        } else if (m) {
            var q = (m[1] || m[2]).split('-'); asal = q[0]; tujuan = q[1];
        } else { return; }
        var x = kota[asal.trim().toLowerCase()], y = kota[tujuan.trim().toLowerCase()];
        if (!x || !y) { return; }

        var isian = document.querySelector('#pencarian input[type="date"]');
        var chip = document.querySelector('.jm-dates a.active');
        var tgl = (isian && isian.value) || new URLSearchParams(location.search).get('date') ||
            (chip && chip.href && new URL(chip.href).searchParams.get('date'));
        var d = tgl ? new Date(tgl + 'T00:00') : new Date();

        a.href = 'https://www.redbus.id/tiket-bus/' + x.slug + '-ke-' + y.slug + '?' + new URLSearchParams({
            fromCityName: x.nama, toCityName: y.nama, fromCityId: x.id, toCityId: y.id,
            onward: ('0' + d.getDate()).slice(-2) + '-' + bulan[d.getMonth()] + '-' + d.getFullYear()
        }).toString().replace(/\+/g, '%20');
    }, true);
})();
// RM-KONTRAS
(function () {
    function warna(s) {
        var m = /rgba?\(([^)]+)\)/.exec(s || '');
        if (!m) { return null; }
        var p = m[1].split(',').map(parseFloat);
        return { terang: (0.299 * p[0] + 0.587 * p[1] + 0.114 * p[2]) / 255, a: p.length > 3 ? p[3] : 1 };
    }
    function latar(el) {
        var g = getComputedStyle(el);
        var w = warna(g.backgroundColor);
        if (w && w.a > 0.5) { return w; }
        return g.backgroundImage.indexOf('gradient') > -1 ? warna(g.backgroundImage) : null;
    }
    function periksa() {
        if (document.documentElement.getAttribute('data-bs-theme') !== 'dark') { return; }
        var semua = document.querySelectorAll('body *:not(script):not(style):not(img):not(svg):not(svg *):not(.leaflet-container):not(.leaflet-container *)');
        semua.forEach(function (el) {
            var l = latar(el);
            if (l && l.terang > 0.82 && !el.matches('.btn-light, .rm-logo, input, select, textarea')) {
                el.style.setProperty('background', '#1a2438', 'important');
            }
        });
        semua.forEach(function (el) {
            var adaTeks = Array.prototype.some.call(el.childNodes, function (n) { return n.nodeType === 3 && n.textContent.trim(); });
            if (!adaTeks && el.tagName !== 'I') { return; }
            var c = warna(getComputedStyle(el).color);
            if (!c || c.terang > 0.55) { return; }
            var p = el, l = null;
            while (p && !l) { l = latar(p); p = p.parentElement; }
            if (l && l.terang > 0.45) { return; }
            var biru = el.closest('a, .text-primary');
            el.style.setProperty('color', biru ? '#8ec2ff' : '#e8eefb', 'important');
        });
    }
    var tunda;
    function jadwal() { clearTimeout(tunda); tunda = setTimeout(periksa, 250); }
    jadwal();
    window.addEventListener('load', jadwal);
    new MutationObserver(jadwal).observe(document.body, { childList: true, subtree: true });
    var tema = document.getElementById('rm-tema');
    if (tema) { tema.addEventListener('change', function () { setTimeout(function () { location.reload(); }, 100); }); }
})();
// RM-KURSI
(function () {
    document.querySelectorAll('.jm-card').forEach(function (card) {
        var aksi = card.querySelector('.jm-actions'), op = card.querySelector('.jm-op');
        if (!aksi) { return; }
        var t = document.createElement('button');
        t.type = 'button';
        t.className = 'btn btn-warning fw-bold my-2';
        t.textContent = 'Pilih Kursi';
        aksi.before(t);
        t.onclick = function () { buka(op ? op.childNodes[0].textContent.trim() : 'Bus', aksi); };
    });

    function buka(nama, aksi) {
        var latar = document.createElement('div');
        latar.style.cssText = 'position:fixed;inset:0;z-index:3000;background:rgba(0,0,0,.6);display:flex;align-items:center;justify-content:center;padding:12px';
        latar.innerHTML = '<div class="card p-3 rounded-4 text-center" style="width:100%;max-width:340px;max-height:90vh;overflow:auto">' +
            '<h5 class="fw-bold mb-1"></h5><p class="small text-muted">Simulasi denah. Kursi yang tersedia dan pembayaran ada di platform resmi.</p>' +
            '<div class="rm-denah" style="display:grid;grid-template-columns:repeat(2,44px) 24px repeat(2,44px);gap:8px;justify-content:center"></div>' +
            '<p class="fw-bold mt-3 mb-2">Belum pilih kursi</p><div class="rm-lanjut d-grid gap-2"></div><button type="button" class="btn btn-link rm-tutup">Tutup</button></div>';
        latar.querySelector('h5').textContent = nama;
        var denah = latar.querySelector('.rm-denah'), info = latar.querySelector('.fw-bold.mt-3'), lanjut = latar.querySelector('.rm-lanjut'), pilih = [];
        for (var baris = 1; baris <= 8; baris++) {
            ['A', 'B', '', 'C', 'D'].forEach(function (k) {
                if (!k) { denah.appendChild(document.createElement('span')); return; }
                var b = document.createElement('button');
                b.type = 'button';
                b.className = 'btn btn-sm btn-outline-primary';
                b.textContent = baris + k;
                b.onclick = function () {
                    var i = pilih.indexOf(b.textContent);
                    if (i > -1) { pilih.splice(i, 1); } else { pilih.push(b.textContent); }
                    b.classList.toggle('btn-primary', i < 0);
                    b.classList.toggle('btn-outline-primary', i > -1);
                    info.textContent = pilih.length ? 'Kursi pilihanmu: ' + pilih.join(', ') : 'Belum pilih kursi';
                };
                denah.appendChild(b);
            });
        }
        aksi.querySelectorAll('a').forEach(function (a) {
            var salin = a.cloneNode(true);
            salin.className = 'btn btn-primary';
            salin.target = '_blank';
            lanjut.appendChild(salin);
        });
        latar.querySelector('.rm-tutup').onclick = function () { latar.remove(); };
        document.body.appendChild(latar);
    }
})();
// RM-TUTUPKECIL
(function () {
    var s = document.createElement('style');
    s.textContent = 'body button.rm-tutup.btn-link{font-size:16px!important;min-height:0!important;padding:4px 12px!important;margin:4px auto 0!important;width:auto!important}';
    document.head.appendChild(s);
})();
// RM-CATATAN
(function () {
    var box = document.createElement('div');
    box.className = 'alert alert-warning rounded-0 m-0 px-3 py-3 text-center rm-catatan';
    box.innerHTML = '<strong>Perlu diketahui</strong><br>RouteMate adalah proyek mahasiswa dan <b>tidak menjual tiket</b>. Kami bukan bagian dari redBus, Traveloka, atau tiket.com. ' +
        'Harga, jadwal, dan lama perjalanan hanya perkiraan. Bus di peta adalah animasi dan denah kursi hanya simulasi. Pemesanan dan pembayaran dilakukan di platform resmi.';
    var lama = document.querySelector('.alert-warning');
    var kaki = document.querySelector('.footer-custom');
    if (lama && /Harga di platform/.test(lama.textContent)) { lama.replaceWith(box); }
    else if (kaki) { kaki.before(box); }
    else { document.body.appendChild(box); }

    var atas = document.querySelector('#pencarian form, .jm-card');
    if (atas) {
        var kecil = document.createElement('p');
        kecil.className = 'small text-muted text-center my-2';
        kecil.textContent = 'Harga dan jadwal hanya perkiraan. Cek lagi di platform resmi sebelum membeli.';
        atas.before(kecil);
    }
})();
// RM-WAJIBLOGIN
(function () {
    var tombol = document.querySelector('.rm-kirim');
    if (!tombol) { return; }
    var kotak = tombol.closest('.card'), nama = kotak.querySelector('input');
    var dasar = document.querySelector('script[src*="akap.js"]').src.split('assets/js/')[0];
    nama.readOnly = true;
    fetch(dasar + 'index.php/ulasan').then(function (r) { return r.json(); }).then(function (d) {
        if (d.user) { nama.value = d.user; return; }
        kotak.innerHTML = '<p class="text-center mb-2">Masuk dulu untuk memberi ulasan.</p><a class="btn btn-primary">Masuk</a>';
        kotak.querySelector('a').href = dasar + 'index.php/login';
    }).catch(function () {});
})();
// RM-FEEDBACK
(function () {
    var css = document.createElement('style');
    css.textContent = '.rm-saran{position:absolute;left:0;right:0;z-index:1500;max-height:220px;overflow:auto;background:#fff;border:1px solid #cbd5e6;border-radius:8px;display:none}' +
        '.rm-saran div{padding:11px 14px;cursor:pointer;color:#17202e}.rm-saran div:hover{background:#e8f0ff}';
    document.head.appendChild(css);

    document.querySelectorAll('#pencarian form select, #akap-peta select').forEach(function (s) {
        var wadah = document.createElement('div'), input = document.createElement('input'), daftar = document.createElement('div');
        wadah.style.position = 'relative';
        input.className = 'form-control';
        input.placeholder = 'Ketik nama kota';
        input.autocomplete = 'off';
        daftar.className = 'rm-saran notranslate';
        wadah.append(input, daftar);
        s.after(wadah);
        s.style.display = 'none';
        s.required = false;

        function sinkron() { if (s.value !== '' && document.activeElement !== input) { input.value = s.options[s.selectedIndex].text; } }
        function pilih(o) {
            s.value = o ? o.value : '';
            if (o) { input.value = o.text; daftar.style.display = 'none'; }
            s.dispatchEvent(new Event('change'));
        }
        function tampil() {
            var q = input.value.trim().toLowerCase();
            daftar.innerHTML = '';
            Array.prototype.filter.call(s.options, function (o) { return o.value !== '' && o.text.toLowerCase().indexOf(q) === 0; })
                .forEach(function (o) {
                    var d = document.createElement('div');
                    d.textContent = o.text;
                    d.onmousedown = function (e) { e.preventDefault(); pilih(o); };
                    daftar.appendChild(d);
                });
            if (!daftar.children.length) { daftar.innerHTML = '<div>Kota belum tersedia</div>'; }
            daftar.style.display = 'block';
        }
        input.onfocus = function () { input.select(); tampil(); };
        input.oninput = function () { s.value = ''; tampil(); };
        input.onblur = function () {
            var q = input.value.trim().toLowerCase();
            var cocok = Array.prototype.find.call(s.options, function (o) { return o.value !== '' && o.text.toLowerCase() === q; });
            if (cocok) { pilih(cocok); }
            daftar.style.display = 'none';
        };
        s.addEventListener('change', sinkron);
        window.addEventListener('load', function () { setTimeout(sinkron, 1500); });
    });

    var fasilitas = [['sleeper', 'kursi rebah/tempat tidur, selimut, AC'], ['suite', 'kursi rebah/tempat tidur, selimut, AC'],
        ['president', 'kursi lega dengan sandaran kaki, AC, toilet'], ['executive', 'kursi rebah, AC, umumnya ada toilet'],
        ['patas', 'AC, perhentian terbatas'], ['ekonomi', 'kursi standar']];
    document.querySelectorAll('.jm-card').forEach(function (card) {
        var teks = card.textContent.toLowerCase();
        var f = fasilitas.find(function (x) { return teks.indexOf(x[0]) > -1; });
        var aksi = card.querySelector('.jm-actions');
        if (!f || !aksi) { return; }
        var p = document.createElement('p');
        p.className = 'small text-muted mb-2';
        p.textContent = 'Fasilitas umum kelas ini: ' + f[1] + '. Bisa beda tiap operator, cek di platform.';
        aksi.before(p);
    });
})();
// RM-GSAP
(function () {
    var dasar = document.querySelector('script[src*="akap.js"]').src.split('assets/js/')[0] + 'assets/vendor/';

    var chip = document.getElementById('coinChip');
    if (chip) {
        var lalu = 0;
        new MutationObserver(function () {
            if (!chip.classList.contains('coin-bump') || Date.now() - lalu < 2500) { return; }
            lalu = Date.now();
            var t = document.createElement('div');
            t.textContent = '+1 koin';
            var r = chip.getBoundingClientRect();
            t.style.cssText = 'position:fixed;z-index:2100;pointer-events:none;background:#ffc928;color:#102b50;font-weight:700;font-size:13px;padding:3px 10px;border-radius:20px;top:' + (r.bottom + 6) + 'px;left:' + r.left + 'px';
            document.body.appendChild(t);
            setTimeout(function () { t.remove(); }, 1500);
        }).observe(chip, { attributes: true, attributeFilter: ['class'] });
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
    function muat(nama, lanjut) {
        var s = document.createElement('script');
        s.src = dasar + nama;
        s.onload = lanjut;
        document.body.appendChild(s);
    }
    muat('gsap.min.js', function () {
        muat('ScrollTrigger.min.js', function () {
            gsap.registerPlugin(ScrollTrigger);
            var target = document.querySelectorAll('.route-card, .step-card, .feature-card, .news-card, .jm-card, #rm-fav, #pencarian .search-card');
            var bawah = Array.prototype.filter.call(target, function (el) { return el.getBoundingClientRect().top > window.innerHeight * 0.9; });
            if (!bawah.length) { return; }
            gsap.set(bawah, { autoAlpha: 0, y: 40 });
            ScrollTrigger.batch(bawah, {
                start: 'top 92%',
                once: true,
                onEnter: function (grup) {
                    gsap.to(grup, { autoAlpha: 1, y: 0, duration: 0.6, stagger: 0.1, ease: 'power2.out', clearProps: 'transform' });
                }
            });
        });
    });
})();
// RM-KUNCINAMA
(function () {
    var nama = ('Banda Aceh,Bandar Lampung,Sumbawa Besar,Palangka Raya,Muara Bungo,Lhokseumawe,Pematangsiantar,Sibolga,Padang,Bukittinggi,Pekanbaru,Dumai,Jambi,Palembang,Lubuklinggau,Bengkulu,Merak,Serang,Tangerang,Jakarta,Depok,Bogor,Bekasi,Cikarang,Karawang,Sukabumi,Bandung,Garut,Tasikmalaya,Cirebon,Tegal,Pekalongan,Purwokerto,Cilacap,Wonosobo,Magelang,Semarang,Kudus,Pati,Yogyakarta,Surakarta,Wonogiri,Madiun,Ponorogo,Kediri,Tulungagung,Blitar,Tuban,Surabaya,Malang,Jember,Banyuwangi,Sumenep,Denpasar,Mataram,Bima,Pontianak,Banjarmasin,Balikpapan,Samarinda,Makassar,Manado,Medan,Solo,' +
        'Medali Mas,Harapan Jaya,Pahala Kencana,Sumber Alam,Gunung Harta,Tiara Mas,Sari Indah,27 Trans,Cititrans,Handoyo,Haryanto,Sembodo,Santoso,DAMRI,Agramas,Sinar Jaya,Rosalia Indah').split(',');
    document.querySelectorAll('.jm-op').forEach(function (e) { var t = e.childNodes[0].textContent.trim(); if (t) { nama.push(t); } });
    document.querySelectorAll('.route-buses li').forEach(function (li) {
        var t = (li.firstElementChild ? li.firstElementChild.textContent : '').trim();
        if (t) { nama.push(t); }
    });
    nama = nama.filter(function (x, i) { return nama.indexOf(x) === i; }).sort(function (a, b) { return b.length - a.length; });
    var pola = new RegExp('\\b(' + nama.map(function (x) { return x.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'); }).join('|') + ')\\b', 'gi');

    function kunci(akar) {
        var jalan = document.createTreeWalker(akar, NodeFilter.SHOW_TEXT), daftar = [], n;
        while ((n = jalan.nextNode())) {
            var p = n.parentElement;
            if (!p || p.closest('script, style, select, textarea, .notranslate')) { continue; }
            pola.lastIndex = 0;
            if (pola.test(n.textContent)) { daftar.push(n); }
        }
        daftar.forEach(function (teks) {
            var isi = document.createDocumentFragment();
            teks.textContent.split(pola).forEach(function (bagian, i) {
                if (i % 2) {
                    var s = document.createElement('span');
                    s.className = 'notranslate';
                    s.setAttribute('translate', 'no');
                    s.textContent = bagian;
                    isi.appendChild(s);
                } else if (bagian) { isi.appendChild(document.createTextNode(bagian)); }
            });
            teks.replaceWith(isi);
        });
    }
    document.querySelectorAll('#pencarian select, #akap-peta select').forEach(function (s) { s.classList.add('notranslate'); });
    kunci(document.body);
    new MutationObserver(function (perubahan) {
        perubahan.forEach(function (m) {
            m.addedNodes.forEach(function (el) { if (el.nodeType === 1 && !el.closest('.notranslate')) { kunci(el); } });
        });
    }).observe(document.body, { childList: true, subtree: true });
})();
// RM-SALJU
(function () {
    if (new Date() >= new Date('2027-01-05T01:00:00+07:00')) { return; }

    var pita = document.createElement('div');
    pita.style.cssText = 'background:#dff1ff;color:#102b50;text-align:center;font-weight:700;font-size:13px;padding:6px 10px';
    pita.textContent = '\u2744 Event Liburan: Selamat Tahun Baru 2027 dari RouteMate! \u2744';
    var nav = document.querySelector('.navbar');
    if (nav) { nav.after(pita); }

    var css = document.createElement('style');
    css.textContent = '.rm-salju{position:fixed;top:-20px;z-index:1900;pointer-events:none;color:#fff;text-shadow:0 0 4px #5b9bd5;animation:rmSalju linear infinite}' +
        '@keyframes rmSalju{to{transform:translate(40px,110vh) rotate(360deg)}}';
    document.head.appendChild(css);
    var jumlah = window.innerWidth < 768 ? 18 : 40;
    for (var i = 0; i < jumlah; i++) {
        var s = document.createElement('span');
        s.className = 'rm-salju notranslate';
        s.textContent = '\u2744';
        s.setAttribute('aria-hidden', 'true');
        s.style.left = Math.random() * 100 + 'vw';
        s.style.fontSize = 8 + Math.random() * 12 + 'px';
        s.style.opacity = 0.5 + Math.random() * 0.5;
        s.style.animationDuration = 7 + Math.random() * 8 + 's';
        s.style.animationDelay = -Math.random() * 15 + 's';
        document.body.appendChild(s);
    }
})();
// RM-SANTA
(function () {
    if (new Date() >= new Date('2027-01-05T01:00:00+07:00')) { return; }

    function rusa(x, merah) {
        return '<g transform="translate(' + x + ',0)">' +
            '<g stroke="#6b4226" stroke-width="4" stroke-linecap="round" fill="none"><path class="rm-kaki" d="M14 52l-8 18M22 54l-2 18"/><path class="rm-kaki b" d="M40 54l4 18M48 50l12 16"/></g>' +
            '<ellipse cx="31" cy="46" rx="23" ry="12" fill="#9a6237"/><path d="M45 42l8-20 10 5-9 19z" fill="#9a6237"/>' +
            '<ellipse cx="61" cy="23" rx="11" ry="8" fill="#9a6237"/><circle cx="71" cy="25" r="3.5" fill="' + (merah ? '#e53935' : '#3b2416') + '"/><circle cx="62" cy="21" r="1.8" fill="#1b1208"/>' +
            '<path d="M56 16l-5-13M53 9l-7-3M61 15l3-13M63 8l7-4" stroke="#c9a26b" stroke-width="2.5" stroke-linecap="round" fill="none"/></g>';
    }

    var kereta = '<svg viewBox="0 0 290 92" width="290" height="92">' +
        '<path d="M70 46Q120 70 165 44M165 44Q200 60 245 42" stroke="#ffc928" stroke-width="2" fill="none"/>' +
        '<circle cx="20" cy="42" r="15" fill="#2e7d32"/>' +
        '<path d="M36 52q-4-28 16-28t16 28z" fill="#d32f2f"/><circle cx="53" cy="22" r="10" fill="#f6c7a1"/>' +
        '<path d="M44 25q9 18 19 0-9 5-19 0z" fill="#fff"/><path d="M43 18q6-18 24-6l-4 6z" fill="#d32f2f"/><rect x="42" y="15" width="23" height="5" rx="2.5" fill="#fff"/><circle cx="68" cy="13" r="4" fill="#fff"/><circle cx="57" cy="21" r="1.6" fill="#222"/>' +
        '<path d="M6 40q2 32 26 32h38q14-2 14-28-10 12-22 8H22q-6-12-16-12z" fill="#b71c1c"/>' +
        '<path d="M8 82h70q14 0 12-14M24 72v10M62 72v10" stroke="#ffc928" stroke-width="4" fill="none" stroke-linecap="round"/>' +
        rusa(128, false) + rusa(208, true) + '</svg>';

    var boneka = '<svg viewBox="0 0 80 110" width="100%" height="100%">' +
        '<g stroke="#b9cbe0" stroke-width="1.5" fill="#fff"><circle cx="40" cy="84" r="24"/><circle cx="40" cy="49" r="17"/><circle cx="40" cy="24" r="13"/></g>' +
        '<path d="M24 45L6 34M12 38l-2-8M56 45l18-11M68 38l2-8" stroke="#6b4226" stroke-width="3" stroke-linecap="round"/>' +
        '<path d="M26 34q14 8 28 0l1 6q-14 8-30 0zM49 40l7 18-8 2-4-17z" fill="#d32f2f"/>' +
        '<rect x="30" y="2" width="20" height="12" rx="2" fill="#263238"/><rect x="24" y="12" width="32" height="4" rx="2" fill="#263238"/>' +
        '<circle cx="35" cy="22" r="2" fill="#222"/><circle cx="45" cy="22" r="2" fill="#222"/><path d="M40 26l14 3-14 3z" fill="#fb8c00"/>' +
        '<circle cx="40" cy="50" r="2.5" fill="#263238"/><circle cx="40" cy="59" r="2.5" fill="#263238"/></svg>';

    var css = document.createElement('style');
    css.textContent = '.rm-hias{position:fixed;z-index:1890;pointer-events:none;line-height:0}' +
        '.rm-santa{top:84px;left:-320px;animation:rmTerbang 20s linear infinite}' +
        '@keyframes rmTerbang{0%{transform:translate(0,0)}20%{transform:translate(28vw,-18px)}40%{transform:translate(58vw,8px)}65%,100%{transform:translate(calc(100vw + 340px),-12px)}}' +
        '.rm-kaki{transform-box:fill-box;transform-origin:top center;animation:rmLari .5s ease-in-out infinite alternate}.rm-kaki.b{animation-delay:-.5s}' +
        '@keyframes rmLari{from{transform:rotate(-16deg)}to{transform:rotate(16deg)}}' +
        '.rm-boneka{left:10px;bottom:10px;width:66px;height:92px}' +
        '@media (max-width:991px){.rm-santa svg{width:190px;height:60px}.rm-boneka{bottom:70px;width:44px;height:60px}}';
    document.head.appendChild(css);

    [['rm-santa', kereta], ['rm-boneka', boneka]].forEach(function (h) {
        var el = document.createElement('div');
        el.className = 'rm-hias ' + h[0];
        el.innerHTML = h[1];
        el.setAttribute('aria-hidden', 'true');
        document.body.appendChild(el);
    });
})();
// RM-LEVEL
(function () {
    var nama = ['Angkot Kampung', 'Bus Ekonomi', 'Bus Patas', 'Bus Bisnis', 'Bus Eksekutif', 'Double Decker', 'Super Double Decker', 'Sleeper Class', 'Suite Class', 'Legenda AKAP', 'Sultan Jalanan'];
    var warna = ['#8d99ae', '#2fbf71', '#1e9bd7', '#1769e0', '#6c4ed9', '#d6336c', '#e8590c', '#c92a2a', '#0b7285', '#343a40', '#f2b705'];

    function koin() {
        try { return Number(JSON.parse(localStorage.getItem('routemate_coins_v1_' + (window.RM_UID || 0))).total) || 0; } catch (e) { return 0; }
    }
    function level() { return Math.min(100, 1 + Math.floor(koin() / 20)); }

    function bus(lv, lebar) {
        var t = Math.floor(lv / 10), c = warna[t], tingkat = lv >= 50, atas = tingkat ? 8 : 24;
        function kaca(y) {
            var n = 3 + Math.min(2, Math.floor(t / 2)), w = 62 / n, h = '';
            for (var i = 0; i < n; i++) {
                var x = 8 + i * w;
                h += '<path d="M' + x + ' ' + (y + i * w * 0.12) + 'l' + (w - 3) + ' ' + ((w - 3) * 0.12) + 'v11l-' + (w - 3) + ' -' + ((w - 3) * 0.12) + 'z" fill="#bfe6ff"/>';
            }
            return h;
        }
        function roda(x, y) { return '<ellipse cx="' + x + '" cy="' + y + '" rx="7" ry="8" fill="#111"/><ellipse cx="' + x + '" cy="' + y + '" rx="3" ry="3.5" fill="#cfd6e4"/>'; }
        return '<svg viewBox="0 0 100 80" width="' + lebar + '" height="' + (lebar * 0.8) + '">' +
            '<ellipse cx="50" cy="70" rx="46" ry="7" fill="#000" opacity=".25"/>' +
            '<path d="M4 ' + atas + 'l14-7 76 9-20 8z" fill="' + c + '"/><path d="M4 ' + atas + 'l14-7 76 9-20 8z" fill="#fff" opacity=".35"/>' +
            '<path d="M4 ' + atas + 'l70 10v' + (60 - atas) + 'L4 58z" fill="' + c + '"/>' +
            '<path d="M74 ' + (atas + 10) + 'l20-8v' + (58 - atas) + 'l-20 10z" fill="' + c + '"/><path d="M74 ' + (atas + 10) + 'l20-8v' + (58 - atas) + 'l-20 10z" fill="#000" opacity=".28"/>' +
            (tingkat ? kaca(13) : '') + kaca(29) +
            '<path d="M77 ' + (atas + 13) + 'l14-6v16l-14 6z" fill="#8fd0ff"/>' +
            (lv >= 20 ? '<path d="M4 48l70 9 20-9" stroke="#fff" stroke-width="3" fill="none"/>' : '') +
            (lv >= 40 ? '<path d="M4 53l70 9 20-9" stroke="#ffc928" stroke-width="2" fill="none"/>' : '') +
            roda(20, 61) + roda(62, 67) +
            '<circle cx="79" cy="60" r="2.5" fill="#fff6b0"/><circle cx="90" cy="55" r="2.5" fill="#fff6b0"/>' +
            (lv >= 100 ? '<path d="M38 8l2-8 5 5 5-6 4 7 5-4v9z" fill="#ffd43b" stroke="#8a6d00"/>' : '') + '</svg>';
    }

    function ikonPeta() {
        document.querySelectorAll('.leaflet-marker-icon').forEach(function (m) {
            if (m.dataset.rmLevel === String(level())) { return; }
            if (!m.dataset.rmLevel && !(m.querySelector('.bi-bus-front, .bi-bus-front-fill') || m.textContent.indexOf('\uD83D\uDE8C') > -1)) { return; }
            m.dataset.rmLevel = level();
            m.style.background = 'none';
            m.style.border = '0';
            m.style.boxShadow = 'none';
            m.innerHTML = '<div style="margin:-10px 0 0 -12px;line-height:0;width:60px">' + bus(level(), 60) + '</div>';
        });
    }

    var panel = document.querySelector('.coin-panel'), kotak;
    function gambar() {
        ikonPeta();
        if (!kotak) { return; }
        var lv = level(), sisa = lv * 20 - koin(), lanjut = Math.floor(lv / 10) + 1;
        kotak.innerHTML = '<div class="d-flex justify-content-between fw-bold"><span>Level ' + lv + ' / 100</span><span>' + nama[Math.floor(lv / 10)] + '</span></div>' +
            '<div style="height:8px;border-radius:8px;background:rgba(128,140,160,.3);margin:6px 0"><div style="height:8px;border-radius:8px;background:#ffc928;width:' + lv + '%"></div></div>' +
            '<div class="text-center" style="line-height:0">' + bus(lv, 120) + '</div>' +
            '<div class="small text-muted">' + (lv >= 100 ? 'Level maksimum!' : sisa + ' koin lagi ke level ' + (lv + 1) + (lanjut <= 10 ? '. ' + nama[lanjut] + ' terbuka di level ' + lanjut * 10 + '.' : '')) + '</div>' +
            '<div class="small text-muted mt-1">Koin hanya poin di web ini, tidak bernilai uang.</div>';
    }
    if (panel) {
        kotak = document.createElement('div');
        kotak.className = 'border-top pt-2 mt-2 notranslate';
        kotak.addEventListener('click', function (e) { e.stopPropagation(); });
        panel.appendChild(kotak);
        panel.style.maxHeight = '80vh';
        panel.style.overflowY = 'auto';
    }
    gambar();
    var chip = document.getElementById('coinChip');
    if (chip) {
        chip.addEventListener('click', gambar);
        new MutationObserver(gambar).observe(chip, { attributes: true, attributeFilter: ['class'] });
    }
    new MutationObserver(ikonPeta).observe(document.body, { childList: true, subtree: true });
})();
// RM-ILUSTRASI
(function () {
    var hero = document.querySelector('.hero-section');
    if (!hero) { return; }
    var dasar = document.querySelector('script[src*="akap.js"]').src.split('assets/js/')[0];
    var css = document.createElement('style');
    css.textContent = '.rm-banner{max-width:640px;margin:0 auto;border-radius:16px;overflow:hidden;background:#102b50;text-align:center}' +
        '.rm-banner img{display:block;width:100%;height:auto}.rm-banner .teks{padding:20px}' +
        'body .rm-banner h2{color:#fff!important;font-size:clamp(1.3rem,3vw,2rem)!important;font-weight:800}body .rm-banner p{color:#d6e2f5!important}';
    document.head.appendChild(css);
    var blok = document.createElement('section');
    blok.style.padding = '32px 0';
    blok.innerHTML = '<div class="container"><div class="rm-banner">' +
        '<img alt="Ilustrasi penumpang menunjukkan RouteMate di ponsel" src="' + dasar + 'assets/banner-routemate.jpg?v=3">' +
        '<div class="teks"><h2>Cek rute dulu, baru berangkat!</h2><p>Lihat jalur dan perkiraan lama perjalanan, lalu cek tiket di platform resmi.</p>' +
        '<a class="btn btn-warning fw-bold" href="' + dasar + 'index.php/rute">Cari Rute</a></div></div>' +
        '<div class="small text-muted text-center mt-2">Gambar ilustrasi</div></div>';
    var kartu = document.querySelector('.route-section');
    if (kartu) { kartu.before(blok); } else { hero.after(blok); }
})();
// RM-TUTORIAL
(function () {
    function jendela(isi) {
        var latar = document.createElement('div');
        latar.style.cssText = 'position:fixed;inset:0;z-index:3200;background:rgba(0,0,0,.65);display:flex;align-items:center;justify-content:center;padding:16px';
        latar.innerHTML = '<div class="card p-4 rounded-4 text-center" style="width:100%;max-width:360px;max-height:90vh;overflow:auto">' + isi + '</div>';
        latar.addEventListener('click', function (e) { if (e.target === latar || e.target.closest('.rm-x')) { latar.remove(); } });
        document.body.appendChild(latar);
        return latar;
    }

    document.querySelectorAll('.hero-section a.btn').forEach(function (a) {
        if (a.textContent.indexOf('Cari Tiket Sekarang') < 0) { return; }
        a.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            jendela('<h5 class="fw-bold mb-3">Cari tiket di mana?</h5><div class="d-grid gap-2">' +
                [['redBus', 'https://www.redbus.id/'], ['Traveloka', 'https://www.traveloka.com/id-id/bus-and-shuttle'], ['tiket.com', 'https://www.tiket.com/bus-travel']].map(function (p) {
                    return '<a class="btn btn-primary btn-lg notranslate" target="_blank" rel="noopener" href="' + p[1] + '">' + p[0] + '</a>';
                }).join('') + '</div><button type="button" class="btn btn-link mt-2 rm-x">Tutup</button>');
        }, true);
    });

    var langkah = [
        ['search', 'Cari rute', 'Di Beranda, ketik kota asal dan tujuan, lalu tekan Cari Tiket Bus.'],
        ['map', 'Lihat peta', 'Buka menu Rute untuk melihat jalur, jarak, dan perkiraan lama perjalanan.'],
        ['ticket-perforated', 'Cek tiket', 'Tekan redBus, Traveloka, atau tiket.com. Pilih bus, kursi, dan bayar di sana.'],
        ['exclamation-triangle', 'Perlu diingat', 'RouteMate tidak menjual tiket. Harga dan jam hanya perkiraan, bus di peta hanya animasi.'],
        ['bus-front', 'Foto bus & fasilitas', 'Mau lihat foto bus dan fasilitasnya? Buka salah satu platform, pilih rute, lalu klik busnya.']
    ];
    function tutorial() {
        var i = 0;
        var w = jendela('<div class="rm-isi"></div><div class="d-flex justify-content-between mt-3"><button type="button" class="btn btn-outline-secondary rm-x">Lewati</button><button type="button" class="btn btn-warning fw-bold rm-maju">Lanjut</button></div>');
        var kotak = w.querySelector('.rm-isi'), maju = w.querySelector('.rm-maju');
        // RM-YAKIN
        w.addEventListener('click', function (e) {
            var x = e.target.closest('.rm-x');
            if (!x || x.classList.contains('rm-ya')) { return; }
            e.stopImmediatePropagation();
            var kartu = w.firstChild;
            var isiKartu = Array.prototype.slice.call(kartu.children);
            isiKartu.forEach(function (el) { el.style.setProperty('display', 'none', 'important'); });
            var tanya = document.createElement('div');
            tanya.innerHTML = '<i class="bi bi-question-circle fs-1 text-warning"></i><h5 class="fw-bold mt-2">Lewati tutorial?</h5>' +
                '<p>Apakah Anda yakin ingin melewati tutorial RouteMate?</p><div class="d-grid gap-2">' +
                '<button type="button" class="btn btn-warning fw-bold rm-batal">Lanjutkan tutorial</button>' +
                '<button type="button" class="btn btn-outline-secondary rm-x rm-ya">Ya, lewati</button></div>';
            kartu.appendChild(tanya);
            tanya.querySelector('.rm-batal').onclick = function () {
                tanya.remove();
                isiKartu.forEach(function (el) { el.style.removeProperty('display'); });
            };
        }, true);
        // RM-KUNCIGULIR
        document.documentElement.style.overflow = 'hidden';
        document.body.style.overflow = 'hidden';
        w.style.overscrollBehavior = 'contain';
        w.addEventListener('click', function (e) { if (e.target === w) { e.stopImmediatePropagation(); } }, true);
        new MutationObserver(function (m, pengamat) {
            if (w.isConnected) { return; }
            document.documentElement.style.overflow = '';
            document.body.style.overflow = '';
            pengamat.disconnect();
        }).observe(document.body, { childList: true });
        function gambar() {
            var l = langkah[i];
            kotak.innerHTML = '<i class="bi bi-' + l[0] + ' fs-1 text-primary"></i><h5 class="fw-bold mt-2">' + l[1] + '</h5><p class="mb-2">' + l[2] + '</p><small class="text-muted">' + (i + 1) + ' / ' + langkah.length + '</small>';
            // RM-LANGKAH5
            if (i === 4) {
                var pilihan = document.createElement('div');
                pilihan.className = 'd-grid gap-2 mt-3';
                [['redBus', 'https://www.redbus.id/'], ['Traveloka', 'https://www.traveloka.com/id-id/bus-and-shuttle'], ['tiket.com', 'https://www.tiket.com/bus-travel']].forEach(function (p) {
                    var a = document.createElement('a');
                    a.className = 'btn btn-primary notranslate';
                    a.target = '_blank';
                    a.rel = 'noopener';
                    a.href = p[1];
                    a.textContent = p[0];
                    pilihan.appendChild(a);
                });
                kotak.appendChild(pilihan);
            }
            maju.textContent = i === langkah.length - 1 ? 'Mengerti' : 'Lanjut';
        }
        maju.onclick = function () { if (i === langkah.length - 1) { w.remove(); return; } i++; gambar(); };
        gambar();
    }

    var tombol = document.createElement('button');
    tombol.type = 'button';
    tombol.className = 'btn btn-light fw-bold';
    tombol.style.cssText = 'position:fixed;right:14px;bottom:84px;z-index:1895;border-radius:30px;box-shadow:0 4px 14px rgba(0,0,0,.3)';
    tombol.innerHTML = '<i class="bi bi-question-circle-fill"></i> Cara Pakai';
    tombol.onclick = tutorial;
    document.body.appendChild(tombol);

    if (document.querySelector('.hero-section')) {
        try {
            var kunci = 'rmTutorial_' + (window.RM_UID || 0); if (!localStorage.getItem(kunci)) { localStorage.setItem(kunci, '1'); tutorial(); }
        } catch (e) {}
    }
})();