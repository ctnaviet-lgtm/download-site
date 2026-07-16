@extends('layouts.app')
@section('title', 'Tải về - FreeDownload')

@section('content')
<div class="container mt-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3">
            <div class="card p-3 mb-3">
                <h6 class="fw-bold mb-3"><i class="fas fa-list"></i> Danh mục</h6>
                <div class="cat-list">
                    <a href="{{ route('downloads.index') }}" class="{{ !request('category') ? 'active' : '' }}">
                        Tất cả <span class="count">{{ \App\Models\Download::where('is_active',true)->count() }}</span>
                    </a>
                    @foreach($categories as $cat)
                    <a href="{{ route('downloads.category', $cat->slug) }}" class="{{ request('category') == $cat->slug ? 'active' : '' }}">
                        <i class="fas fa-{{ $cat->icon ?? 'folder' }}"></i> {{ $cat->name }}
                        <span class="count">{{ $cat->downloads_count }}</span>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Downloads -->
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="section-title mb-0">
                    <i class="fas fa-box"></i>
                    {{ isset($category) ? $category->name : 'Tất cả phần mềm' }}
                </h4>
                <form action="{{ route('downloads.index') }}" method="GET" class="d-flex">
                    <input type="text" name="search" class="form-control form-control-sm rounded-pill" placeholder="Tìm kiếm..." value="{{ request('search') }}" style="width: 220px;">
                </form>
            </div>

            @if($downloads->count())
            <div class="row g-3">
                @foreach($downloads as $item)
                <div class="col-6 col-lg-4">
                    <div class="card h-100">
                        @if($item->thumbnail)
                            <img src="{{ asset('storage/' . $item->thumbnail) }}" class="card-img-top" alt="{{ $item->title }}">
                        @else
                            <div class="card-img-top"><i class="fas fa-{{ $item->category->icon ?? 'box' }}"></i></div>
                        @endif
                        <div class="card-body p-3">
                            <span class="badge badge-cat mb-2">{{ $item->category->name }}</span>
                            <h6 class="card-title mb-1">{{ $item->title }}</h6>
                            <small class="text-muted">
                                @if($item->version)v{{ $item->version }} · @endif
                                {{ $item->getHumanSize() }} ·
                                <i class="fas fa-download"></i> {{ number_format($item->downloads_count) }}
                            </small>
                            <div class="mt-2">
                                <a href="{{ route('downloads.show', $item->slug) }}" class="btn btn-download btn-sm w-100">
                                    <i class="fas fa-download"></i> Tải về
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $downloads->withQueryString()->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h5>Không tìm thấy kết quả</h5>
                <p class="text-muted">Thử tìm kiếm từ khóa khác</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
