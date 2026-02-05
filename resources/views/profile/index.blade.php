@extends('layouts.app') 

@section('content')
<div class="container py-5">
    <div class="row">
        
        <div class="col-lg-4 mb-4">
            <div class="card shadow border-0 rounded-3">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-sm" style="width: 100px; height: 100px; font-size: 3rem;">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                    
                    <h3 class="fw-bold mb-1">{{ $user->name }}</h3>
                    <p class="text-muted mb-4">{{ $user->email }}</p>
                    
                    <div class="d-flex justify-content-center text-start mb-4">
                        <div class="px-3 border-end">
                            <small class="text-muted d-block">Bergabung</small>
                            <span class="fw-bold">{{ $user->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="px-3">
                            <small class="text-muted d-block">Total Ulasan</small>
                            <span class="fw-bold">{{ $reviews->count() }}</span>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="btn btn-danger w-100 rounded-pill py-2">
                                <i class="fas fa-sign-out-alt me-2"></i> Keluar / Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

<div class="col-lg-8">
    
    <ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill px-4" id="pills-reviews-tab" data-bs-toggle="pill" data-bs-target="#pills-reviews" type="button" role="tab">
                <i class="fas fa-history me-2"></i> Riwayat Ulasan
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill px-4" id="pills-favorites-tab" data-bs-toggle="pill" data-bs-target="#pills-favorites" type="button" role="tab">
                <i class="fas fa-heart me-2"></i> Tempat Favorit ({{ $favorites->count() }})
            </button>
        </li>
    </ul>

    <div class="tab-content" id="pills-tabContent">
        
        <div class="tab-pane fade show active" id="pills-reviews" role="tabpanel">
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @forelse($reviews as $review)
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h5 class="fw-bold mb-1">
                                <a href="{{ route('place.show', $review->place->id) }}" class="text-decoration-none text-dark">
                                    {{ $review->place->name }}
                                </a>
                            </h5>
                            <small class="text-muted">{{ $review->created_at->format('d M Y') }}</small>
                        </div>
                        <div class="text-warning mb-2">
                            @for($i=1; $i<=5; $i++)
                                <i class="fas fa-star {{ $i <= $review->rating ? '' : 'text-muted opacity-25' }}"></i>
                            @endfor
                        </div>
                        <p class="text-muted fst-italic mb-2">"{{ $review->comment }}"</p>
                        
                        <div class="text-end">
                            <form action="{{ route('review.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger border-0">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5 text-muted">
                    <i class="far fa-comment-dots fa-3x mb-3 opacity-50"></i>
                    <p>Belum ada ulasan.</p>
                </div>
            @endforelse
        </div>

        <div class="tab-pane fade" id="pills-favorites" role="tabpanel">
            <div class="row">
                @forelse($favorites as $place)
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div style="height: 150px; overflow: hidden;">
                                <img src="{{ $place->image ? asset('storage/' . $place->image) : 'https://via.placeholder.com/300x150' }}" 
                                     class="card-img-top" style="object-fit: cover; height: 100%;" alt="{{ $place->name }}">
                            </div>
                            
                            <div class="card-body">
                                <h6 class="fw-bold text-truncate">{{ $place->name }}</h6>
                                <p class="small text-muted mb-2">
                                    <i class="fas fa-map-marker-alt text-danger me-1"></i> {{ Str::limit($place->address, 30) }}
                                </p>
                                <span class="badge bg-info text-white mb-3">{{ $place->category->name ?? 'Umum' }}</span>
                                
                                <div class="d-grid">
                                    <a href="{{ route('place.show', $place->id) }}" class="btn btn-outline-primary btn-sm rounded-pill">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5 text-muted">
                        <i class="far fa-heart fa-3x mb-3 opacity-50"></i>
                        <p>Belum ada tempat favorit tersimpan.</p>
                        <a href="{{ route('home') }}" class="btn btn-primary btn-sm rounded-pill">Cari di Peta</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
    
    .hover-primary:hover {
        color: #0d6efd !important; 
        text-decoration: underline !important;
    }
</style>
@endsection