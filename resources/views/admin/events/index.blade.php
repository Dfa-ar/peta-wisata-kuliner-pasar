@extends('layouts.admin') 

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">Manajemen Promo & Event</h2>
        <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Event Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Judul Event</th>
                            <th>Lokasi (Tempat)</th>
                            <th>Periode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $index => $event)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-bold">{{ $event->title }}</div>
                                @if($event->image)
                                    <small class="text-primary"><i class="fas fa-image"></i> Ada Poster</small>
                                @endif
                            </td>
                            <td>{{ $event->place->name }}</td>
                            <td>
                                <small class="d-block">Mulai: {{ $event->start_date->format('d M Y') }}</small>
                                <small class="d-block">Selesai: {{ $event->end_date->format('d M Y') }}</small>
                            </td>
                            <td>
                                @if($event->is_active)
                                    <span class="badge bg-success">Sedang Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Berakhir / Belum Mulai</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.events.edit', $event->id) }}" class="btn btn-sm btn-warning text-white">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus event ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data event.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection