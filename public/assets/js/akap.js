(function () {
    var form = document.querySelector('#pencarian form');
    var peta = document.getElementById('akap-peta');
    if (!form && !peta) { return; }

    // Nama:lintang:bujur:pulau (S=Sumatra J=Jawa B=Bali N=NTB K=Kalimantan W=Sulawesi)
    var kota = ('Banda Aceh:5.55:95.32:S,Lhokseumawe:5.18:97.15:S,Medan:3.59:98.67:S,Pematangsiantar:2.96:99.06:S,Sibolga:1.74:98.78:S,' +
        'Padang:-0.95:100.35:S,Bukittinggi:-0.31:100.37:S,Pekanbaru:0.51:101.45:S,Dumai:1.67:101.45:S,Jambi:-1.61:103.61:S,Palembang:-2.99:104.75:S,' +
        'Lubuklinggau:-3.30:102.86:S,Bengkulu:-3.80:102.27:S,Bandar Lampung:-5.43:105.26:S,' +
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
// RM-MOBILE
(function () {
    var css = document.createElement('style');
    css.textContent = '@media (max-width:768px){' +
        '.jm-dates{display:flex;flex-wrap:nowrap!important;overflow-x:auto;gap:8px;padding-bottom:8px;-webkit-overflow-scrolling:touch}' +
        '.jm-dates a{flex:0 0 auto}' +
        '#jmMap,#akap-map{height:320px!important}' +
        '.jm-actions{display:flex;flex-direction:column;gap:8px}' +
        '.jm-actions a{display:block;width:100%;text-align:center;padding:12px}' +
        '.jm-card:active{transform:scale(.98)}' +
        '#rm-ke-peta{position:fixed;right:16px;bottom:16px;z-index:1000;border-radius:30px;box-shadow:0 4px 12px rgba(0,0,0,.3)}}' +
        '@media (min-width:769px){#rm-ke-peta{display:none}}';
    document.head.appendChild(css);

    var aktif = document.querySelector('.jm-dates a.active');
    if (aktif) { aktif.parentNode.scrollLeft = aktif.offsetLeft - aktif.parentNode.offsetLeft; }

    var peta = document.querySelector('#jmMap, #akap-map');
    if (!peta) { return; }
    var tombol = document.createElement('button');
    tombol.id = 'rm-ke-peta';
    tombol.type = 'button';
    tombol.className = 'btn btn-warning fw-bold';
    tombol.textContent = 'Lihat peta';
    tombol.onclick = function () { peta.scrollIntoView({ behavior: 'smooth', block: 'center' }); };
    document.body.appendChild(tombol);

    document.querySelectorAll('.jm-card').forEach(function (card) {
        card.addEventListener('click', function (e) {
            if (e.target.closest('a, button')) { return; }
            var lihat = card.querySelector('.jm-showmap');
            if (lihat) { lihat.click(); }
        });
    });
})();
// RM-MOBILE2
(function () {
    var css = document.createElement('style');
    css.textContent = '@media (max-width:768px){' +
        'html,body{overflow-x:hidden}' +
        'img,video,iframe{max-width:100%}' +
        'h1{font-size:1.7rem!important}h2{font-size:1.4rem!important}' +
        '.hero-section,.page-header,.page-banner,.cta-section{padding-top:36px!important;padding-bottom:56px!important;text-align:center}' +
        '.btn{min-height:44px}' +
        '.search-card{padding:18px!important}' +
        '.search-card .btn,.cta-section .btn{width:100%}' +
        '.card .btn.me-2{display:block;width:100%;margin-right:0!important}' +
        'input,select,textarea{font-size:16px!important}' +
        'table{display:block;overflow-x:auto}}' +
        '.route-card:active,.news-card:active,.step-card:active,.bus-card:active,.btn:active{transform:scale(.97)}';
    document.head.appendChild(css);
})();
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
// RM-GRID
(function () {
    var css = document.createElement('style');
    css.textContent = '@media (max-width:768px){' +
        '.hero-icon{display:none}' +
        '.hero-section{padding-bottom:40px!important}' +
        '.hero-greeting{justify-content:center;text-align:left}' +
        '.route-section,.how-section,.stats-section,.news-section,.cta-section,.route-list-section{padding-top:32px!important;padding-bottom:32px!important}' +
        '.row:has(.route-card),.row:has(.step-card),.row:has(.feature-card),.stats-section .row{--bs-gutter-x:8px;--bs-gutter-y:8px}' +
        '.row>div:has(.route-card){width:50%}' +
        '.row>div:has(.step-card),.row>div:has(.feature-card){width:33.333%}' +
        '.stats-section .row>div{width:25%}' +
        '.route-card,.step-card,.feature-card{height:100%;padding:12px 8px!important}' +
        '.route-cities{font-size:13px!important;gap:4px!important;flex-wrap:wrap}' +
        '.route-meta,.route-buses li,.route-more{font-size:11px!important}' +
        '.route-buses li{flex-direction:column;align-items:flex-start!important}' +
        '.step-card i{font-size:24px!important;margin:8px 0!important}' +
        '.step-card h5,.feature-card h3,.feature-card h4,.feature-card h5{font-size:12px!important}' +
        '.step-card p,.feature-card p,.feature-card span{font-size:10.5px!important;line-height:1.4!important}' +
        '.feature-card i{font-size:22px!important}' +
        '.feature-card div:has(>i){width:44px!important;height:44px!important;margin-left:auto;margin-right:auto}' +
        '.stat-number{font-size:22px!important}.stat-label{font-size:10px!important}}';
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
        if (a.hostname.indexOf('traveloka') > -1) {
            a.href = 'https://www.traveloka.com/id-id/bus-and-shuttle/' + (d === 'ponorogo' ? 'to/ponorogo' : 'route/' + o + '.' + d);
        }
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
// RM-RINGKAS
(function () {
    var css = document.createElement('style');
    var geser = 'body .row:has(.route-card),body .row:has(.step-card),body .row:has(.feature-card),body .row:has(.news-card)';
    var isi = 'body .row>div:has(.route-card),body .row>div:has(.step-card),body .row>div:has(.feature-card),body .row>div:has(.news-card)';
    css.textContent = '@media (max-width:768px){' +
        '#pencarian,#pencarian>.container,#pencarian .search-card,.search-section,.search-card{margin-top:0!important;transform:none!important}' +
        '#pencarian{padding-top:16px!important}' +
        '#rm-fav{padding:16px 12px!important;white-space:nowrap;overflow-x:auto}' +
        '#rm-fav a{padding:8px 14px}' +
        '.rm-jalan{position:sticky;left:0;margin-top:8px!important}' +
        '#pencarian form .row>div:nth-child(1),#pencarian form .row>div:nth-child(2){width:50%}' +
        '#pencarian form .row{--bs-gutter-y:8px}' +
        geser + '{flex-wrap:nowrap!important;overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:10px}' +
        isi + '{width:78%!important;flex:0 0 78%!important;scroll-snap-align:start}' +
        'body .route-card{padding:16px!important}' +
        'body .route-cities{font-size:16px!important}' +
        'body .route-meta,body .route-buses li,body .route-more{font-size:13px!important}' +
        'body .route-buses li{flex-direction:row!important;justify-content:space-between}' +
        'body .step-card h5,body .feature-card h3,body .feature-card h4,body .feature-card h5{font-size:16px!important}' +
        'body .step-card p,body .feature-card p,body .feature-card span{font-size:13px!important}' +
        'section{padding-top:28px!important;padding-bottom:28px!important}' +
        '.footer-custom{padding:20px 0!important;font-size:12px}' +
        '.footer-custom .row{--bs-gutter-y:10px}' +
        '.footer-custom .row>div{width:50%}' +
        '#debug-icon{display:none!important}}';
    document.head.appendChild(css);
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