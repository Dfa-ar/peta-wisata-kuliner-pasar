<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Peta Pasar dan Kuliner</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />
    
    <style>
        body { overflow: hidden; } 
        
        /* 1. SIDEBAR STYLE */
        .sidebar {
            height: 100vh;
            width: 350px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: white;
            z-index: 1000;
            padding: 20px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            overflow-y: auto;
        }

        /* Style untuk Kartu Rekomendasi */
        .recommendation-card {
            transition: all 0.3s ease;
            cursor: pointer;
            border: 1px solid #eee;
        }
        .recommendation-card:hover {
            transform: translateY(-3px);
            background-color: #f8f9fa;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-color: #0d6efd;
        }

        /* 2. SEARCH BAR MELAYANG */
        .search-floating {
            position: fixed;
            top: 20px;
            left: calc(350px + (100% - 350px) / 2); 
            transform: translateX(-50%);
            z-index: 2000;
            width: 500px;
            max-width: 90%;
            background: white;
            border-radius: 50px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            padding: 5px 20px;
            display: flex;
            align-items: center;
        }

        .search-floating input {
            border: none;
            box-shadow: none;
            padding: 10px;
            font-size: 16px;
        }
        .search-floating input:focus {
            outline: none;
            box-shadow: none;
        }

        /* 3. MAP STYLE */
        #map {
            height: 100vh;
            margin-left: 350px; /* Geser peta ke kanan selebar sidebar */
            width: calc(100% - 350px); /* Sisa lebar layar */
            z-index: 1;
        }

        .info-card img { width: 100%; height: 140px; object-fit: cover; border-radius: 5px; }

        /* Style Panel Navigasi Leaflet */
        .leaflet-routing-container {
            position: absolute !important;
            top: 80px !important;  
            right: 10px !important; 
            width: 300px !important; 
            max-height: 400px !important; 
            overflow-y: auto !important; 
            z-index: 999 !important; 
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            font-family: sans-serif;
            font-size: 13px;
        }

        /* TOMBOL STOP NAVIGASI MELAYANG */
        #stopNavBtn {
            position: absolute;
            top: 90px; 
            right: 320px; 
            z-index: 1000;
            display: none; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
        }

        /* TOMBOL LOKASI SAYA (GPS) */
        .gps-button {
            position: absolute;
            bottom: 95px;
            right: 8px;
            z-index: 999;
            background: white;
            border: 2px solid #ccc;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            transition: all 0.3s;
        }
        .gps-button:hover { background: #f8f9fa; transform: scale(1.1); }
        .gps-active { color: #0d6efd; animation: pulse 2s infinite; }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(13, 110, 253, 0); }
            100% { box-shadow: 0 0 0 0 rgba(13, 110, 253, 0); }
        }

        /* RESPONSIVE DI HP */
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: 40vh; bottom: 0; top: auto; box-shadow: 0 -2px 10px rgba(0,0,0,0.1); z-index: 1500; }
            #map { margin-left: 0; height: 60vh; width: 100%; }
            .search-floating { left: 50%; width: 90%; top: 15px; }
            .leaflet-routing-container { top: auto !important; bottom: 42vh !important; right: 10px !important; width: 90% !important; }
            #stopNavBtn { top: auto; bottom: calc(42vh + 10px); right: 10px; }
            .gps-button { bottom: calc(40vh + 20px); right: 20px; }
        }
    </style>
</head>
<body>

<div class="search-floating">
    <i class="fas fa-search text-muted me-2"></i>
    <input type="text" id="searchInput" class="form-control" placeholder="Cari tempat wisata di sini...">
</div>

<div class="sidebar d-flex flex-column">
    
    <div class="mb-4 text-center">
        <h4 class="fw-bold text-primary"><i class="fas fa-map-marked-alt"></i> Peta Pasar dan Kuliner </h4>
    </div>

    <div class="card bg-light border-0 mb-3">
        <div class="card-body p-3 d-flex align-items-center justify-content-between">
            @auth
                <div class="d-flex align-items-center">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div>
                        <small class="d-block fw-bold text-dark">{{ Auth::user()->name }}</small>
                        <a href="{{ route('profile.index') }}" class="text-decoration-none fw-bold text-primary" style="font-size: 13px;">Lihat Profil</a>
                    </div>
                </div>
            @else
                <div class="w-100 text-center">
                    <p class="mb-2 small">Simpan tempat favoritmu!</p>
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm w-100 rounded-pill">Login / Daftar</a>
                </div>
            @endauth
        </div>
    </div>

    <hr class="text-muted my-2">

    <div class="mb-3">
        <label class="form-label fw-bold small text-muted text-uppercase">Filter Kategori</label>
        <select id="categoryFilter" class="form-select rounded-pill">
            <option value="">🗺️ Pilih Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>

    @auth
    <div class="mb-3">
        <div class="form-check form-switch p-2 ps-5 bg-light rounded-3 border">
            <input class="form-check-input ms-0 me-2" type="checkbox" id="favFilter" style="float: left;">
            <label class="form-check-label fw-bold small" for="favFilter">❤️ Hanya Favorit Saya</label>
        </div>
    </div>
    @endauth

    <hr class="text-muted my-2">

    <div class="mb-4 flex-grow-1 overflow-auto">
        <label class="form-label fw-bold small text-muted text-uppercase mb-2">✨ Rekomendasi</label>
        
        <div class="d-flex flex-column gap-2">
            @foreach($recommendations as $rec)
                <div class="card recommendation-card p-2" 
                     onclick="flyToLocation({{ $rec->latitude }}, {{ $rec->longitude }}, {{ $rec->id }})">
                    
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            @if($rec->image)
                                <img src="{{ asset('storage/' . $rec->image) }}" class="rounded" width="60" height="60" style="object-fit: cover;">
                            @else
                                <div class="bg-secondary rounded d-flex align-items-center justify-content-center text-white" style="width:60px; height:60px; font-size: 10px;">No IMG</div>
                            @endif
                        </div>
                        
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold text-dark" style="font-size: 14px;">{{ Str::limit($rec->name, 20) }}</h6>
                            <span class="badge bg-info text-white" style="font-size: 10px;">{{ $rec->category->name }}</span>
                        </div>
                        
                        <div class="text-primary">
                            <i class="fas fa-location-arrow"></i>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    @auth
    <div class="mt-auto">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-danger w-100 rounded-pill btn-sm">Logout</button>
        </form>
    </div>
    @endauth

</div>

<div id="map"></div>

<button id="stopNavBtn" onclick="clearRoute()" class="btn btn-danger rounded-pill fw-bold">
    <i class="fas fa-times-circle me-1"></i> Stop Navigasi
</button>

<button onclick="getMyLocation()" class="gps-button" title="Lokasi Saya">
    <i class="fas fa-crosshairs fa-lg text-secondary" id="gps-icon"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>

<script>
    // 1. Inisialisasi Map
    var map = L.map('map', { zoomControl: false }).setView([-6.9175, 107.6191], 13);
    L.control.zoom({ position: 'bottomright' }).addTo(map);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);

    var allPlaces = @json($places);
    var myFavorites = @json($myFavorites); 
    var markersLayer = L.layerGroup().addTo(map);
    var isLoggedIn = {{ auth()->check() ? 'true' : 'false' }};
    
    // --- VARIABEL ROUTING ---
    var routingControl = null;
    var userMarker = null; // Untuk lokasi saya

    // FUNGSI 0: TOMBOL LOKASI SAYA (GPS)
    function getMyLocation() {
        if (!navigator.geolocation) {
            alert("Browser tidak mendukung Geolocation");
            return;
        }
        
        var btnIcon = document.getElementById('gps-icon');
        btnIcon.classList.add('fa-spin'); // Efek putar

        navigator.geolocation.getCurrentPosition(function(position) {
            btnIcon.classList.remove('fa-spin');
            btnIcon.classList.remove('text-secondary');
            btnIcon.parentElement.classList.add('gps-active'); // Efek berdenyut

            var lat = position.coords.latitude;
            var lng = position.coords.longitude;

            if (userMarker) map.removeLayer(userMarker);
            
            // Icon user custom
            var userIcon = L.divIcon({
                className: 'bg-transparent',
                html: '<div style="background-color: #0d6efd; width: 15px; height: 15px; border-radius: 50%; border: 2px solid white; box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.4);"></div>',
                iconSize: [20, 20]
            });

            userMarker = L.marker([lat, lng], {icon: userIcon}).addTo(map)
                .bindPopup("Lokasi Anda").openPopup();

            map.flyTo([lat, lng], 16);

        }, function(err) {
            btnIcon.classList.remove('fa-spin');
            alert("Gagal mengambil lokasi: " + err.message);
        });
    }

    // FUNGSI 1: MEMULAI NAVIGASI (Rute)
    window.showRoute = function(destLat, destLng) {
        if (!navigator.geolocation) {
            alert("Browser tidak support Geolocation");
            return;
        }

        alert("Mencari rute dari lokasi Anda...");

        navigator.geolocation.getCurrentPosition(function(position) {
            var userLat = position.coords.latitude;
            var userLng = position.coords.longitude;

            // Hapus rute lama jika ada
            if (routingControl) {
                map.removeControl(routingControl);
            }

            // GAMBAR RUTE BARU
            routingControl = L.Routing.control({
                waypoints: [
                    L.latLng(userLat, userLng),
                    L.latLng(destLat, destLng)
                ],
                routeWhileDragging: false,
                lineOptions: { styles: [{color: '#0d6efd', opacity: 0.8, weight: 6}] },
                createMarker: function() { return null; },
                addWaypoints: false,
                draggableWaypoints: false,
                fitSelectedRoutes: true,
                showAlternatives: false,
                containerClassName: 'leaflet-routing-container'
            }).addTo(map);

            // MUNCULKAN TOMBOL STOP
            document.getElementById('stopNavBtn').style.display = 'block';
            
        }, function(err) {
            alert("Gagal ambil lokasi: " + err.message);
        });
    };

    // FUNGSI 2: STOP NAVIGASI
    window.clearRoute = function() {
        if (routingControl) {
            map.removeControl(routingControl);
            routingControl = null;
        }
        document.getElementById('stopNavBtn').style.display = 'none';
        
        // Bersihkan URL params
        const url = new URL(window.location);
        url.searchParams.delete('nav');
        url.searchParams.delete('lat');
        url.searchParams.delete('lng');
        window.history.pushState({}, '', url);
    };

// --- RENDER MARKER ---
function renderMarkers(places) {
        markersLayer.clearLayers();

        places.forEach(function(place) {
            if(place.latitude && place.longitude) {
                // 1. Setup Gambar
                var imageUrl = place.image ? '/storage/' + place.image : 'https://via.placeholder.com/300x150';
                
                var isFav = myFavorites.includes(place.id);
                var btnClass = isFav ? 'btn-danger text-white' : 'btn-outline-danger';
                var btnContent = isFav 
                    ? '<i class="fas fa-heart"></i> Disukai' 
                    : '<i class="far fa-heart"></i> Suka';

                // 3. Setup Badge Event 
                var eventBadge = '';
                if (place.active_events && place.active_events.length > 0) {
                    var eventTitle = place.active_events[0].title;
                    eventBadge = `
                        <div class="alert alert-warning p-1 mb-2 text-center text-dark border-warning" style="font-size: 0.75rem; line-height: 1.2;">
                            <i class="fas fa-fire text-danger"></i> <strong>Promo:</strong><br>${eventTitle}
                        </div>`;
                }

                // 4. Susun HTML Popup
                var popupContent = `
                    <div class="info-card" style="width: 230px;">
                        <img src="${imageUrl}" alt="${place.name}" class="rounded-top" style="height: 120px; object-fit: cover; width: 100%;">
                        
                        <div class="p-2">
                            <h6 class="fw-bold mb-1">${place.name}</h6>
                            ${eventBadge}
                            
                            <div class="mb-2">
                                <span class="badge bg-primary">${place.category.name}</span>
                            </div>
                            
                            <p class="small text-muted mb-2" style="font-size: 0.8rem;">
                                <i class="fas fa-map-marker-alt"></i> ${place.address ? place.address.substring(0, 40) + '...' : 'Alamat tdk tersedia'}
                            </p>
                            
                            <div class="d-grid gap-2">
                                <a href="/place/${place.id}" class="btn btn-sm btn-primary rounded-pill text-white fw-bold">
                                    <i class="fas fa-search me-1"></i> Lihat Detail
                                </a>
                                
                                <div class="d-flex gap-1">
                                    <button onclick="showRoute(${place.latitude}, ${place.longitude})" 
                                            class="btn btn-sm btn-success flex-grow-1 rounded-pill text-white fw-bold">
                                            <i class="fas fa-rocket me-1"></i> Rute
                                    </button>
                                    
                                    <button onclick="toggleFavorite(${place.id}, this)" 
                                            class="btn btn-sm ${btnClass} flex-grow-1 rounded-pill fw-bold">
                                        ${btnContent}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                var marker = L.marker([place.latitude, place.longitude]);
                marker.placeId = place.id; 
                marker.bindPopup(popupContent).addTo(markersLayer);
            }
        });
    }

    // --- FUNGSI ANIMASI TERBANG (FLY TO) ---
    window.flyToLocation = function(lat, lng, id) {
        map.flyTo([lat, lng], 17, { duration: 1.5 });
        setTimeout(() => {
            markersLayer.eachLayer(function(layer) {
                if (layer.placeId === id) {
                    layer.openPopup();
                }
            });
        }, 1500);
    };

    // --- FUNGSI FAVORITE ---
        window.toggleFavorite = function(placeId, btnElement) {
        if (!isLoggedIn) {
            alert("Silakan login dulu untuk menyimpan favorit!");
            window.location.href = "{{ route('login') }}";
            return;
        }

        var originalContent = btnElement.innerHTML;
        btnElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        btnElement.disabled = true;

        fetch('/favorite/toggle/' + placeId, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            btnElement.disabled = false;
            if (data.status === 'added') {
                btnElement.className = 'btn btn-sm btn-danger flex-grow-1 rounded-pill fw-bold text-white';
                btnElement.innerHTML = '<i class="fas fa-heart"></i> Disukai';
                myFavorites.push(placeId);
            } else {
                btnElement.className = 'btn btn-sm btn-outline-danger flex-grow-1 rounded-pill fw-bold';
                btnElement.innerHTML = '<i class="far fa-heart"></i> Suka';
                myFavorites = myFavorites.filter(id => id !== placeId);
            }
            
            if(document.getElementById('favFilter') && document.getElementById('favFilter').checked) {
                filterMap();
            }
        })
        .catch(err => {
            btnElement.disabled = false;
            btnElement.innerHTML = originalContent; // Kembalikan jika error
            alert("Terjadi kesalahan.");
        });
    };

    // --- FILTER LOGIC ---
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const favFilter = document.getElementById('favFilter');

    function filterMap() {
        const keyword = searchInput.value.toLowerCase();
        const categoryId = categoryFilter.value;
        const onlyFav = favFilter ? favFilter.checked : false;

        const filteredPlaces = allPlaces.filter(place => {
            const matchName = place.name.toLowerCase().includes(keyword);
            const matchCategory = categoryId === "" || place.category_id == categoryId;
            const matchFav = onlyFav ? myFavorites.includes(place.id) : true;
            return matchName && matchCategory && matchFav;
        });
        renderMarkers(filteredPlaces);
    }

    searchInput.addEventListener('input', filterMap);
    categoryFilter.addEventListener('change', filterMap);
    if(favFilter) favFilter.addEventListener('change', filterMap);

    // Initial Render
    renderMarkers(allPlaces);
    
    // --- AUTO NAVIGASI DARI DETAIL ---
    document.addEventListener("DOMContentLoaded", function() {
        const urlParams = new URLSearchParams(window.location.search);
        const latParam = urlParams.get('lat');
        const lngParam = urlParams.get('lng');
        const navParam = urlParams.get('nav');

        if (navParam === 'true' && latParam && lngParam) {
            setTimeout(() => {
                showRoute(parseFloat(latParam), parseFloat(lngParam));
            }, 1000);
        }
    });
</script>
</body>
</html>