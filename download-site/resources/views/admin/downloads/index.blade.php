@extends('layouts.admin')
@section('title', 'Downloads - Admin')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="fas fa-box text-primary"></i> Downloads</h4>
    <a href="{{ route('admin.downloads.create') }}" class="btn btn-primary rounded-pill"><i class="fas fa-plus"></i> Thêm mới</a>
</div>

<div class="table-card p-4">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Tiêu đề</th>
                <th>Danh mục</th>
                <th>Phiên bản</th>
                <th>Dung lượng</th>
                <th>Tải</th>
                <th>Nổi bật</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @foreach($downloads as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td class="fw-bold">{{ $item->title }}</td>
                <td><span class="badge bg-primary">{{ $item->category->name }}</span></td>
                <td>{{ $item->version ?? 'N/A' }}</td>
                <td>{{ $item->getHumanSize() }}</td>
                <td>{{ number_format($item->downloads_count) }}</td>
                <td>@if($item->is_featured)<span class="badge bg-warning text-dark"><i class="fas fa-star"></i></span>@else-@endif</td>
                <td>@if($item->is_active)<span class="badge bg-success">Active</span>@else<span class="badge bg-secondary">Off</span>@endif</td>
                <td>
                    <a href="{{ route('admin.downloads.edit', $item->slug) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                    <a href="{{ route('downloads.show', $item->slug) }}" class="btn btn-sm btn-outline-secondary" target="_blank"><i class="fas fa-eye"></i></a>
                    <form method="POST" action="{{ route('admin.downloads.delete', $item->slug) }}" class="d-inline" onsubmit="return confirm('Xóa file này?')">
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
