@extends('layouts.admin')
@section('title', 'Danh mục - Admin')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="fas fa-folder text-primary"></i> Danh mục</h4>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary rounded-pill"><i class="fas fa-plus"></i> Thêm mới</a>
</div>

<div class="table-card p-4">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Tên</th>
                <th>Slug</th>
                <th>Icon</th>
                <th>Số file</th>
                <th>Thứ tự</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $cat)
            <tr>
                <td>{{ $cat->id }}</td>
                <td class="fw-bold">{{ $cat->name }}</td>
                <td><code>{{ $cat->slug }}</code></td>
                <td><i class="fas fa-{{ $cat->icon ?? 'folder' }}"></i></td>
                <td><span class="badge bg-primary">{{ $cat->downloads_count }}</span></td>
                <td>{{ $cat->order }}</td>
                <td>
                    <a href="{{ route('admin.categories.edit', $cat->slug) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                    <form method="POST" action="{{ route('admin.categories.delete', $cat->slug) }}" class="d-inline" onsubmit="return confirm('Xóa danh mục này?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
