@extends('layouts.app')
@section('title', $download->title . ' - FreeDownload')

@section('content')
<div class="container mt-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="{{ route('downloads.index') }}">Downloads</a></li>
            <li class="breadcrumb-item"><a href="{{ route('downloads.category', $download->category->slug) }}">{{ $download->category->name }}</a></li>
            <li class="breadcrumb-item active">{{ $download->title }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Main -->
        <div class="col-md-8">
            <div class="detail-info mb-4">
                <div class="d-flex align-items-start">
                    @if($download->thumbnail)
                        <img src="{{ asset('storage/' . $download->thumbnail) }}" style="width:100px;height:100px;object-fit:cover;border-radius:16px;" class="me-3">
                    @else
                        <div style="width:100px;height:100px;border-radius:16px;background:linear-gradient(135deg,var(--primary),#A29BFE);display:flex;align-items:center;justify-content:center;" class="me-3">
                            <i class="fas fa-{{ $download->category->icon ?? 'box' }}" style="font-size:2.5rem;color:#fff;"></i>
                        </div>
                    @endif
                    <div>
                        <span class="badge badge-cat mb-2">{{ $download->category->name }}</span>
                        <h3 class="fw-bold mb-1">{{ $download->title }}</h3>
                        @if($download->developer)
                            <small class="text-muted">Nhà phát triển: {{ $download->developer }}</small>
                        @endif
                    </div>
                </div>

                <hr>

                <div class="row text-center">
                    <div class="col">
                        <small class="text-muted d-block">Phiên bản</small>
                        <strong>{{ $download->version ?? 'N/A' }}</strong>
                    </div>
                    <div class="col">
                        <small class="text-muted d-block">Dung lượng</small>
                        <strong>{{ $download->getHumanSize() }}</strong>
                    </div>
                    <div class="col">
                        <small class="text-muted d-block">Lượt tải</small>
                        <strong>{{ number_format($download->downloads_count) }}</strong>
                    </div>
                    <div class="col">
                        <small class="text-muted d-block">Lượt xem</small>
                        <strong>{{ number_format($download->views_count) }}</strong>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="detail-info mb-4">
                <h5 class="fw-bold"><i class="fas fa-info-circle text-primary"></i> Mô tả</h5>
                <div class="mt-3">{!! nl2br(e($download->description)) !!}</div>
            </div>

            <!-- Download Button -->
            <div class="detail-info mb-4 text-center">
                <a href="{{ route('downloads.file', $download->slug) }}" class="btn btn-download btn-lg px-5">
                    <i class="fas fa-download"></i> Tải về miễn phí
                </a>
                <p class="text-muted mt-2 mb-0" style="font-size:0.85rem;">
                    {{ $download->getHumanSize() }} · {{ number_format($download->downloads_count) }} lượt tải
                </p>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Info -->
            <div class="detail-info mb-4">
                <h6 class="fw-bold mb-3">Thông tin</h6>
                <dl>
                    <dt>Phiên bản</dt>
                    <dd>{{ $download->version ?? 'N/A' }}</dd>
                    <dt>Dung lượng</dt>
                    <dd>{{ $download->getHumanSize() }}</dd>
                    <dt>Yêu cầu</dt>
                    <dd>Windows 10/11, macOS, Linux</dd>
                    <dt>Cập nhật</dt>
                    <dd>{{ $download->updated_at->format('d/m/Y') }}</dd>
                </dl>
            </div>

            <!-- Related -->
            @if($related->count())
            <div class="detail-info">
                <h6 class="fw-bold mb-3">Liên quan</h6>
                @foreach($related as $rel)
                <a href="{{ route('downloads.show', $rel->slug) }}" class="d-flex align-items-center text-decoration-none mb-3">
                    <div style="width:50px;height:50px;border-radius:10px;background:linear-gradient(135deg,#eee,#ddd);display:flex;align-items:center;justify-content:center;" class="me-2 flex-shrink-0">
                        <i class="fas fa-{{ $rel->category->icon ?? 'box' }}" style="color:var(--primary);"></i>
                    </div>
                    <div>
                        <small class="fw-bold text-dark">{{ $rel->title }}</small><br>
                        <small class="text-muted">{{ $rel->category->name }} · {{ number_format($rel->downloads_count) }} tải</small>
                    </div>
                </a>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
