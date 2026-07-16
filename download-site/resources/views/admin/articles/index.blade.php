@extends('layouts.admin')
@section('title', 'Bài viết - Admin')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="fas fa-newspaper text-primary"></i> Bài viết</h4>
    <a href="{{ route('admin.articles.create') }}" class="btn btn-primary rounded-pill"><i class="fas fa-plus"></i> Thêm mới</a>
</div>

<div class="table-card p-4">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Tiêu đề</th>
                <th>Tác giả</th>
                <th>Lượt xem</th>
                <th>Trạng thái</th>
                <th>Ngày tạo</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @forelse($articles as $article)
            <tr>
                <td>{{ $article->id }}</td>
                <td class="fw-bold">{{ $article->title }}</td>
                <td>{{ $article->author ?? 'Admin' }}</td>
                <td>{{ number_format($article->views_count) }}</td>
                <td>
                    @if($article->is_published)
                        <span class="badge bg-success">Đăng</span>
                    @else
                        <span class="badge bg-secondary">Nháp</span>
                    @endif
                </td>
                <td>{{ $article->created_at->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('admin.articles.edit', $article->slug) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                    <form method="POST" action="{{ route('admin.articles.delete', $article->slug) }}" class="d-inline" onsubmit="return confirm('Xóa bài viết này?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted py-4">Chưa có bài viết nào</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
