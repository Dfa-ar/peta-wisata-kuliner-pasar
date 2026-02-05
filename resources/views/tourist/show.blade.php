<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $place->name }} - WebGIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Peta
        </a>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <div class="row">
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm border-0 overflow-hidden">
                @if($place->image)
                    <img src="{{ asset('storage/' . $place->image) }}" class="img-fluid w-100" style="height: 350px; object-fit: cover;" alt="{{ $place->name }}">
                @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 350px;">
                        <i class="fas fa-image fa-3x"></i>
                    </div>
                @endif
            </div>

            <div class="d-grid gap-2 mt-3">
                <a href="{{ route('home') }}?lat={{ $place->latitude }}&lng={{ $place->longitude }}&nav=true" 
                    class="btn btn-success btn-lg">
                    <i class="fas fa-location-arrow me-2"></i> Mulai Navigasi (In-App)
                </a>

                <a href="https://www.google.com/maps/dir/?api=1&destination={{ $place->latitude }},{{ $place->longitude }}" 
                    target="_blank" class="btn btn-outline-secondary btn-sm">
                    <i class="fab fa-google me-1"></i> Buka di Google Maps
                </a>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card shadow-sm border-0 p-4 h-100">
                <h1 class="fw-bold text-dark">{{ $place->name }}</h1>
                
                <div class="mb-3">
                    <span class="badge bg-primary fs-6 me-2">{{ $place->category->name }}</span>
                    <span class="text-warning">
                        <i class="fas fa-star"></i> 
                        <span class="text-muted small">({{ number_format($place->average_rating, 1) }} / 5)</span>
                    </span>
                </div>

                <h5 class="mt-4 fw-bold text-secondary"><i class="fas fa-map-marker-alt me-2"></i> Alamat</h5>
                <p class="text-muted">{{ $place->address ?? 'Alamat tidak tersedia lengkap.' }}</p>

                <h5 class="mt-4 fw-bold text-secondary"><i class="fas fa-align-left me-2"></i> Deskripsi</h5>
                <p class="text-dark" style="line-height: 1.8;">
                    {{ $place->description ?? 'Tidak ada deskripsi tambahan untuk tempat ini.' }}
                </p>

                @if($place->activeEvents->count() > 0)
                <div class="mt-4 mb-2">
                    <h5 class="fw-bold text-danger border-bottom pb-2 mb-3">
                        <i class="fas fa-fire me-2"></i> Promo & Event Spesial
                    </h5>
                    
                    <div class="row">
                        @foreach($place->activeEvents as $event)
                        <div class="col-12 mb-3">
                            <div class="card border-warning bg-white shadow-sm h-100">
                                <div class="card-body d-flex align-items-start">
                                    <div class="text-center me-3 px-3 py-2 bg-light border rounded shadow-sm text-danger">
                                        <span class="d-block h4 fw-bold mb-0">{{ $event->start_date->format('d') }}</span>
                                        <span class="d-block small text-uppercase fw-bold">{{ $event->start_date->format('M') }}</span>
                                    </div>
                                    
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold text-dark mb-1">{{ $event->title }}</h6>
                                        <p class="small text-muted mb-2">
                                            <i class="far fa-clock me-1"></i> 
                                            Berlaku s/d {{ $event->end_date->format('d M Y') }}
                                        </p>
                                        <p class="small text-dark mb-0">{{ $event->description }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                <hr class="my-4">

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="fw-bold mb-0"><i class="fas fa-comments me-2"></i> Ulasan Pengunjung</h5>
                    <span class="badge bg-warning text-dark fs-6">
                        ★ {{ number_format($place->average_rating, 1) }} / 5.0
                    </span>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                @auth
                    <div class="card bg-light border-0 p-3 mb-4">
                        <h6 class="fw-bold mb-2">Tulis Pengalamanmu</h6>
                        <form action="{{ route('review.store', $place->id) }}" method="POST">
                            @csrf
                            <div class="mb-2">
                                <label class="small text-muted">Beri Bintang:</label>
                                <div class="rating-css">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="rating" value="5" id="r5"><label for="r5">⭐⭐⭐⭐⭐</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="rating" value="4" id="r4" checked><label for="r4">⭐⭐⭐⭐</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="rating" value="3" id="r3"><label for="r3">⭐⭐⭐</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="rating" value="2" id="r2"><label for="r2">⭐⭐</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="rating" value="1" id="r1"><label for="r1">⭐</label>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-2">
                                <textarea name="comment" class="form-control" rows="3" placeholder="Ceritakan pengalaman Anda di sini..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm px-4">Kirim Ulasan</button>
                        </form>
                    </div>
                @else
                    <div class="alert alert-info text-center">
                        <small>Silakan <a href="{{ route('login') }}" class="fw-bold">Login</a> untuk menulis ulasan.</small>
                    </div>
                @endauth

                <div class="review-list">
                    @forelse($place->reviews as $review)
                        <div class="d-flex mt-3 border-bottom pb-3">
                            <div class="flex-shrink-0">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                                    {{ substr($review->user->name, 0, 1) }}
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 fw-bold">{{ $review->user->name }}</h6>
                                    <small class="text-muted" style="font-size: 11px;">{{ $review->created_at->diffForHumans() }}</small>
                                </div>
                                <div class="text-warning mb-1" style="letter-spacing: -2px;">
                                    @for($i=1; $i<=5; $i++)
                                        <i class="fas fa-star {{ $i <= $review->rating ? '' : 'text-muted opacity-25' }}"></i>
                                    @endfor
                                </div>
                                <p class="small text-dark mb-0">{{ $review->comment }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-muted my-4">Belum ada ulasan. Jadilah yang pertama!</p>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</div>

</body>
</html>