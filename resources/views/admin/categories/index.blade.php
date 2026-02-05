@extends('layouts.admin')

@section('title', 'Kelola Kategori')

@section('content')
<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title">Daftar Kategori</h3>
        <div class="card-tools">
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Kategori
            </a>
        </div>
    </div>
    
    <div class="card-body p-0">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th style="width: 10px">No</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah Tempat</th> <th style="width: 150px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $index => $category)
                <tr>
                    <td>{{ $categories->firstItem() + $index }}</td>
                    
                    <td class="fw-bold">
                        <i class="fas fa-folder text-warning me-2"></i> 
                        {{ $category->name }}
                    </td>

                    <td>
                        <span class="badge bg-secondary">
                            {{ $category->places->count() ?? 0 }} Tempat
                        </span>
                    </td>
                    
                    <td>
                        <div class="btn-group">
                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kategori {{ $category->name }}?')">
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
                    <td colspan="4" class="text-center text-muted py-4">
                        <i class="fas fa-folder-open fa-2x mb-2"></i><br>
                        Belum ada data kategori.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="card-footer clearfix">
        {{ $categories->links() }}
    </div>
</div>
@endsection