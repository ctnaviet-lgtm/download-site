@extends('layouts.admin')
@section('title', 'Thêm bài viết - Admin')
@section('content')
<h4 class="fw-bold mb-4"><i class="fas fa-plus text-primary"></i> Thêm bài viết mới</h4>

<div class="table-card p-4" style="max-width:700px;">
    @if($errors->any())
        <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-md-8 mb-3">
                <label class="form-label fw-bold">Tiêu đề *</label>
                <input type="text" name="title" class="form-control" required value="{{ old('title') }}">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-bold">Slug *</label>
                <input type="text" name="slug" class="form-control" required value="{{ old('slug') }}">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Tác giả</label>
            <input type="text" name="author" class="form-control" value="{{ old('author', 'Admin') }}">
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Mô tả ngắn</label>
            <textarea name="excerpt" class="form-control" rows="3">{{ old('excerpt') }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Nội dung</label>
            <textarea name="content" class="form-control" rows="10">{{ old('content') }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Ảnh đại diện</label>
            <input type="file" name="thumbnail" class="form-control">
        </div>
        <div class="mb-3">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_published" value="1" checked>
                <label class="form-check-label fw-bold">Đăng bài</label>
            </div>
        </div>
        <button class="btn btn-primary rounded-pill px-4"><i class="fas fa-save"></i> Lưu</button>
        <a href="{{ route('admin.articles') }}" class="btn btn-secondary rounded-pill">Hủy</a>
    </form>
</div>
@endsection
