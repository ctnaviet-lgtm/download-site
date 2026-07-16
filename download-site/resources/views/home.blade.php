@extends('layouts.app')
@section('title', 'FreeDownload - Tải miễn phí Game, Ứng dụng, Phần mềm')
@section('content')

<!-- Hero Section -->
<div class="hero">
    <div class="container-lg">
        <div class="hero-content">
            <h1>🚀 Tải Miễn Phí<br>Game • Ứng Dụng • Phần Mềm</h1>
            <p>Kho tải xuống chất lượng cao, an toàn, nhanh chóng. Hàng ngàn file miễn phí đang chờ bạn!</p>
            <a href="/downloads" class="btn-hero">
                <i class="fas fa-download"></i> Khám phá ngay
            </a>
            <a href="/blog" class="btn-hero" style="background: rgba(255,255,255,0.2); color: #fff;">
                <i class="fas fa-newspaper"></i> Đọc Blog
            </a>

            <!-- Stats -->
            <div class="stats-section">
                <div class="stat-card">
                    <h3>{{ number_format($stats['total_files']) }}+</h3>
                    <p>Tập tin</p>
                </div>
                <div class="stat-card">
                    <h3>{{ number_format($stats['total_downloads']) }}+</h3>
                    <p>Lượt tải</p>
                </div>
                <div class="stat-card">
                    <h3>{{ number_format($stats['total_views']) }}+</h3>
                    <p>Lượt xem</p>
                </div>
                <div class="stat-card">
                    <h3>{{ $stats['total_categories'] }}+</h3>
                    <p>Danh mục</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Categories Section -->
<div class="categories-section">
    <div class="container-lg">
        <h2 class="section-title">📂 Danh Mục Phổ Biến</h2>
        <div class="category-grid">
            @foreach($categories as $category)
            <a href="{{ route('downloads.index', ['category' => $category->slug]) }}" class="category-card">
                <i class="fas fa-{{ $category->icon }}"></i>
                <h5>{{ $category->name }}</h5>
                <p>{{ $category->description }}</p>
            </a>
            @endforeach
        </div>
    </div>
</div>

<!-- Featured Downloads Section -->
<div class="downloads-section">
    <div class="container-lg">
        <h2 class="section-title">⭐ Downloads Nổi Bật</h2>
        <div class="downloads-grid">
            @foreach($featured as $download)
            <div class="download-card">
                <div class="download-card-img">
                    <i class="fas fa-{{ $download->category->icon }}"></i>
                    <div class="download-card-badge">
                        <i class="fas fa-fire"></i> Hot
                    </div>
                </div>
                <div class="download-card-body">
                    <h5 class="download-card-title">{{ $download->title }}</h5>
                    <div class="download-card-meta">
                        <span><i class="fas fa-download"></i> {{ number_format($download->downloads_count) }}</span>
                        <span><i class="fas fa-eye"></i> {{ number_format($download->views_count) }}</span>
                    </div>
                    <div class="download-card-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                        <span style="color: #666; margin-left: 5px;">4.5</span>
                    </div>
                    <p style="color: #666; font-size: 0.85rem; line-height: 1.5;">{{ Str::limit($download->description, 80) }}</p>
                    <div class="download-card-footer">
                        <a href="{{ route('downloads.show', $download->slug) }}" class="btn btn-outline-primary" style="border-radius: 10px;">
                            <i class="fas fa-info-circle"></i> Chi tiết
                        </a>
                        <a href="#" class="btn btn-primary" style="background: linear-gradient(135deg, var(--primary), var(--secondary)); border: none; border-radius: 10px;">
                            <i class="fas fa-download"></i> Tải ngay
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Latest Downloads Section -->
<div class="downloads-section" style="background: #fff;">
    <div class="container-lg">
        <h2 class="section-title">🆕 Mới Cập Nhật</h2>
        <div class="downloads-grid">
            @foreach($latest as $download)
            <div class="download-card">
                <div class="download-card-img">
                    <i class="fas fa-{{ $download->category->icon }}"></i>
                    <div class="download-card-badge" style="background: rgba(0, 184, 148, 0.8);">
                        <i class="fas fa-sparkles"></i> Mới
                    </div>
                </div>
                <div class="download-card-body">
                    <h5 class="download-card-title">{{ $download->title }}</h5>
                    <div class="download-card-meta">
                        <span><i class="fas fa-download"></i> {{ number_format($download->downloads_count) }}</span>
                        <span><i class="fas fa-eye"></i> {{ number_format($download->views_count) }}</span>
                    </div>
                    <div class="download-card-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                        <span style="color: #666; margin-left: 5px;">4.0</span>
                    </div>
                    <p style="color: #666; font-size: 0.85rem; line-height: 1.5;">{{ Str::limit($download->description, 80) }}</p>
                    <div class="download-card-footer">
                        <a href="{{ route('downloads.show', $download->slug) }}" class="btn btn-outline-primary" style="border-radius: 10px;">
                            <i class="fas fa-info-circle"></i> Chi tiết
                        </a>
                        <a href="#" class="btn btn-primary" style="background: linear-gradient(135deg, var(--primary), var(--secondary)); border: none; border-radius: 10px;">
                            <i class="fas fa-download"></i> Tải ngay
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-5">
            <a href="/downloads" class="btn btn-primary btn-lg" style="background: linear-gradient(135deg, var(--primary), var(--secondary)); border: none; border-radius: 50px; padding: 15px 50px; font-weight: 700;">
                <i class="fas fa-th"></i> Xem tất cả Downloads
            </a>
        </div>
    </div>
</div>

@endsection
