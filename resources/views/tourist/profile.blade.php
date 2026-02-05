<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - WebGIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; font-size: 30px;">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <h4>{{ $user->name }}</h4>
                    <p class="text-muted">{{ $user->email }}</p>
                    <hr>
                    <a href="{{ route('home') }}" class="btn btn-outline-primary w-100">⬅ Kembali ke Peta</a>
                    <form action="{{ route('logout') }}" method="POST" class="mt-2">
                        @csrf
                        <button class="btn btn-danger w-100">Logout</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0">❤️ Tempat Favorit Saya</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($favorites as $fav)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                @if($fav->place->image)
                                    <img src="{{ asset('storage/' . $fav->place->image) }}" class="rounded me-3" width="60" height="60" style="object-fit: cover;">
                                @else
                                    <div class="bg-secondary rounded me-3" style="width:60px; height:60px;"></div>
                                @endif
                                <div>
                                    <h6 class="mb-0">{{ $fav->place->name }}</h6>
                                    <small class="text-muted">{{ $fav->place->category->name }}</small>
                                </div>
                            </div>
                            <a href="http://maps.google.com/?q={{ $fav->place->latitude }},{{ $fav->place->longitude }}" target="_blank" class="btn btn-sm btn-success">Rute 🚀</a>
                        </div>
                        @empty
                        <div class="p-4 text-center text-muted">
                            Belum ada tempat favorit. Yuk jelajahi peta!
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>