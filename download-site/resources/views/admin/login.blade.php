@extends('layouts.app')
@section('content')
<div class="container" style="max-width:400px;margin-top:80px;">
    <div class="card shadow">
        <div class="card-body p-4">
            <h4 class="text-center fw-bold mb-4"><i class="fas fa-lock text-primary"></i> Đăng nhập Admin</h4>
            @if($errors->any())
                <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required autofocus value="{{ old('email') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100 rounded-pill fw-bold">Đăng nhập</button>
            </form>
        </div>
    </div>
</div>
@endsection
