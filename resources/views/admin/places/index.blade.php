@extends('layouts.admin')

@section('title', 'Kelola Data Tempat')

@section('content')
<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title">Daftar Tempat</h3>
        <div class="card-tools">
            <a href="{{ route('admin.places.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Data
            </a>
        </div>
    </div>
    
    <div class="card-body p-0">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th style="width: 10px">No</th>
                    <th>Nama Tempat</th>
                    <th>Kategori</th>
                    <th>Alamat</th>
                    <th style="width: 150px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($places as $index => $place)
                <tr>
                    <td>{{ $places->firstItem() + $index }}</td>
                    
                    <td class="fw-bold">{{ $place->name }}</td>
                    
                    <td>
                        <span class="badge bg-info">
                            {{ $place->category->name ?? 'Tanpa Kategori' }}
                        </span>
                    </td>

                    <td>{{ Str::limit($place->address, 40) }}</td>
                    
                    <td>
                        <div class="btn-group">
                            <a href="{{ route('admin.places.edit', $place->id) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('admin.places.destroy', $place->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data {{ $place->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        <i class="fas fa-folder-open fa-2x mb-2"></i><br>
                        Belum ada data tempat wisata.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="card-footer clearfix">
        {{ $places->links() }}
    </div>
</div>
@endsection