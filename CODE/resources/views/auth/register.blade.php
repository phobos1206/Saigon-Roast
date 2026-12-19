@extends('layouts.app')

@section('title', 'Đăng ký Thành viên - Saigon Roast')

@section('content')
<div class="container py-5" style="max-width: 540px;">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h2 class="h4 fw-bold mb-1 text-center">Tạo tài khoản Thành viên</h2>
            <p class="text-muted small text-center mb-4">
                Nhận ngay ưu đãi thành viên <strong>{{ config('shop.member_discount_percent', 10) }}%</strong> và theo dõi lịch sử đơn hàng.
            </p>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Họ và tên</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-5">
                        <label for="phone" class="form-label">Số điện thoại</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="0901234567" class="form-control @error('phone') is-invalid @enderror" required>
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Địa chỉ giao hàng</label>
                    <input id="address" type="text" name="address" value="{{ old('address') }}" class="form-control @error('address') is-invalid @enderror" required>
                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="city" class="form-label">Tỉnh / Thành phố</label>
                    <input id="city" type="text" name="city" value="{{ old('city', 'Ho Chi Minh City') }}" class="form-control @error('city') is-invalid @enderror" required>
                    @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="password" class="form-label">Mật khẩu (tối thiểu 6 ký tự)</label>
                        <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label">Xác nhận mật khẩu</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-dark w-100">Đăng ký tài khoản</button>
            </form>

            <hr class="my-4">
            <p class="text-center small mb-0">
                Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a>
            </p>
        </div>
    </div>
</div>
@endsection
