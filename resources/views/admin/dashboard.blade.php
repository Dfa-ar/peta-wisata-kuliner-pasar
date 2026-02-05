@extends('layouts.admin')

@section('title', 'Dashboard Ringkasan')

@section('content')
<div class="row">
    
    <div class="col-lg-4 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ \App\Models\Place::count() }}</h3>
                <p>Total Tempat Pasar dan Kuliner</p>
            </div>
            <div class="icon">
                <i class="fas fa-map-marked-alt"></i>
            </div>
            <a href="{{ route('admin.places.index') }}" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-4 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ \App\Models\Category::count() }}</h3>
                <p>Kategori Tersedia</p>
            </div>
            <div class="icon">
                <i class="fas fa-tags"></i>
            </div>
            <a href="{{ route('admin.categories.index') }}" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-4 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ \App\Models\User::count() }}</h3>
                <p>Pengguna Terdaftar</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <a href="#" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

</div>

<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Selamat Datang, Admin!</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                </div>
            </div>
            <div class="card-body">
                <p>Ini adalah halaman administrasi untuk mengelola data WebGIS Pasar dan Kuliner.</p>
                <p>Silakan gunakan menu di sebelah kiri untuk mulai mengelola data Tempat dan Kategori.</p>
            </div>
        </div>
    </div>
</div>
@endsection