@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0" style="max-width: 800px; margin: 0 auto;">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Tambah Event Baru</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-bold">Lokasi Tempat Wisata/Kuliner</label>
                    <select name="place_id" class="form-select" required>
                        <option value="">-- Pilih Tempat --</option>
                        @foreach($places as $place)
                            <option value="{{ $place->id }}">{{ $place->name }} ({{ $place->category->name }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Judul Promo/Event</label>
                    <input type="text" name="title" class="form-control" placeholder="Contoh: Diskon Kemerdekaan 50%" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Mulai</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Selesai</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Deskripsi Singkat</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Jelaskan detail promonya..."></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Poster / Banner (Opsional)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Simpan Event</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection