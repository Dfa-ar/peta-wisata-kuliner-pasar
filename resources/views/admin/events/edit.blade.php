@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0" style="max-width: 800px; margin: 0 auto;">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Edit Event</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-bold">Lokasi Tempat</label>
                    <select name="place_id" class="form-select" required>
                        @foreach($places as $place)
                            <option value="{{ $place->id }}" {{ $event->place_id == $place->id ? 'selected' : '' }}>
                                {{ $place->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Judul Promo/Event</label>
                    <input type="text" name="title" class="form-control" value="{{ $event->title }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Mulai</label>
                        <input type="date" name="start_date" class="form-control" value="{{ $event->start_date->format('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Selesai</label>
                        <input type="date" name="end_date" class="form-control" value="{{ $event->end_date->format('Y-m-d') }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3">{{ $event->description }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Ganti Poster (Biarkan kosong jika tidak diganti)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    @if($event->image)
                        <div class="mt-2">
                            <small class="text-muted">Poster saat ini:</small><br>
                            <img src="{{ asset('storage/' . $event->image) }}" width="100" class="rounded mt-1">
                        </div>
                    @endif
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Update Event</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection