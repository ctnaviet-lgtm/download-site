@extends('layouts.admin')
@section('title', 'Dashboard - Admin')
@section('content')
<h4 class="fw-bold mb-4"><i class="fas fa-tachometer-alt text-primary"></i> Dashboard</h4>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="text-primary mb-0">{{ number_format($stats['total_files']) }}</h3>
                    <p>Tổng file</p>
                </div>
                <div class="icon bg-primary bg-opacity-10 text-primary"><i class="fas fa-box"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="text-success mb-0">{{ number_format($stats['total_downloads']) }}</h3>
                    <p>Lượt tải</p>
                </div>
                <div class="icon bg-success bg-opacity-10 text-success"><i class="fas fa-download"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="text-info mb-0">{{ number_format($stats['total_views']) }}</h3>
                    <p>Lượt xem</p>
                </div>
                <div class="icon bg-info bg-opacity-10 text-info"><i class="fas fa-eye"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="text-warning mb-0">{{ $stats['total_categories'] }}</h3>
                    <p>Danh mục</p>
                </div>
                <div class="icon bg-warning bg-opacity-10 text-warning"><i class="fas fa-folder"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Recent -->
<div class="table-card p-4">
    <h5 class="fw-bold mb-3"><i class="fas fa-clock text-primary"></i> File mới nhất</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Tiêu đề</th>
                    <th>Danh mục</th>
                    <th>Phiên bản</th>
                    <th>Lượt tải</th>
                    <th>Lượt xem</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recent as $item)
                <tr>
                    <td class="fw-bold">{{ $item->title }}</td>
                    <td><span class="badge bg-primary">{{ $item->category->name }}</span></td>
                    <td>{{ $item->version ?? 'N/A' }}</td>
                    <td>{{ number_format($item->downloads_count) }}</td>
                    <td>{{ number_format($item->views_count) }}</td>
                    <td>
                        <a href="{{ route('admin.downloads.edit', $item->slug) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                        <a href="{{ route('downloads.show', $item->slug) }}" class="btn btn-sm btn-outline-secondary" target="_blank"><i class="fas fa-eye"></i></a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
