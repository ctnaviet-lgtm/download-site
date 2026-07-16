@extends('layouts.admin')
@section('title', 'Sửa download - Admin')
@section('content')
<h4 class="fw-bold mb-4"><i class="fas fa-edit text-primary"></i> Sửa: {{ $download->title }}</h4>

<div class="table-card p-4" style="max-width:700px;">
    @if($errors->any())
        <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('admin.downloads.update', $download->slug) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Danh mục *</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $download->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Nhà phát triển</label>
                <input type="text" name="developer" class="form-control" value="{{ old('developer', $download->developer) }}">
            </div>
        </div>
        <div class="row">
            <div class="col-md-8 mb-3">
                <label class="form-label fw-bold">Tiêu đề *</label>
                <input type="text" name="title" class="form-control" required value="{{ old('title', $download->title) }}">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-bold">Slug *</label>
                <input type="text" name="slug" class="form-control" required value="{{ old('slug', $download->slug) }}">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Mô tả</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description', $download->description) }}</textarea>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label fw-bold">Phiên bản</label>
                <input type="text" name="version" class="form-control" value="{{ old('version', $download->version) }}">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-bold">Dung lượng (bytes)</label>
                <input type="number" name="file_size" class="form-control" value="{{ old('file_size', $download->file_size) }}">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-bold">Link tải ngoài</label>
                <input type="url" name="download_link" class="form-control" value="{{ old('download_link', $download->download_link) }}">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">File hiện tại: {{ $download->file_name }}</label>
            <input type="file" name="file" class="form-control">
            <small class="text-muted">Để trống nếu không thay đổi file</small>
        </div>
        <div class="row mb-3">
            <div class="col-md-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" {{ old('is_featured', $download->is_featured) ? 'checked' : '' }}>
                    <label class="form-check-label fw-bold">Nổi bật</label>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $download->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label fw-bold">Kích hoạt</label>
                </div>
            </div>
        </div>
        <button class="btn btn-primary rounded-pill px-4"><i class="fas fa-save"></i> Cập nhật</button>
        <a href="{{ route('admin.downloads') }}" class="btn btn-secondary rounded-pill">Hủy</a>
    </form>
</div>
@endsection
