@extends('layouts.admin')
@section('title', 'Thêm danh mục - Admin')
@section('content')
<h4 class="fw-bold mb-4"><i class="fas fa-plus text-primary"></i> Thêm danh mục mới</h4>

<div class="table-card p-4" style="max-width:600px;">
    @if($errors->any())
        <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-bold">Tên danh mục</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Slug</label>
            <input type="text" name="slug" class="form-control" required value="{{ old('slug') }}">
            <small class="text-muted">URL-friendly (vd: game, ung-dung)</small>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Mô tả</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Icon (Font Awesome)</label>
                <input type="text" name="icon" class="form-control" value="{{ old('icon', 'folder') }}">
                <small class="text-muted">gamepad, laptop, mobile-alt, globe...</small>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Thứ tự</label>
                <input type="number" name="order" class="form-control" value="{{ old('order', 0) }}">
            </div>
        </div>
        <button class="btn btn-primary rounded-pill px-4"><i class="fas fa-save"></i> Lưu</button>
        <a href="{{ route('admin.categories') }}" class="btn btn-secondary rounded-pill">Hủy</a>
    </form>
</div>
@endsection
