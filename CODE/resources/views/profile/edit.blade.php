@extends('layouts.app')

@section('title', 'Hồ sơ cá nhân - Saigon Roast')

@section('content')
<div class="container py-5" style="max-width: 640px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 fw-bold mb-0">Thông tin tài khoản thành viên</h2>
        <span class="badge bg-success">Ưu đãi thành viên {{ config('shop.member_discount_percent', 10) }}%</span>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Email (không thể thay đổi)</label>
                    <input type="email" class="form-control bg-light" value="{{ $user->email }}" disabled>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label for="name" class="form-label">Họ và tên</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-5">
                        <label for="phone" class="form-label">Số điện thoại</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control @error('phone') is-invalid @enderror" required>
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Địa chỉ giao hàng mặc định</label>
                    <input id="address" type="text" name="address" value="{{ old('address', $user->address) }}" class="form-control @error('address') is-invalid @enderror" required>
                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="city" class="form-label">Tỉnh / Thành phố</label>
                    <input id="city" type="text" name="city" value="{{ old('city', $user->city) }}" class="form-control @error('city') is-invalid @enderror" required>
                    @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <hr class="my-4">
                <h6 class="fw-bold mb-3">Đổi mật khẩu (bỏ trống nếu giữ nguyên)</h6>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="password" class="form-label">Mật khẩu mới</label>
                        <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label">Xác nhận mật khẩu mới</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control">
                    </div>
                </div>

                <button type="submit" class="btn btn-dark">Lưu thay đổi</button>
            </form>
        </div>
    </div>
</div>
@endsection

