@extends('layouts.admin')

@section('title', 'Sửa mã giảm giá')

@section('content')
<h2 class="mb-4 fw-bold">Sửa mã giảm giá</h2>
@include('admin.coupons._form', ['action' => route('admin.coupons.update', $coupon), 'method' => 'PUT'])
@endsection
