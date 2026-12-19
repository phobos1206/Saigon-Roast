@extends('layouts.admin')

@section('title', 'Thêm mã giảm giá')

@section('content')
<h2 class="mb-4 fw-bold">Thêm mã giảm giá</h2>
@include('admin.coupons._form', ['action' => route('admin.coupons.store'), 'method' => 'POST'])
@endsection
