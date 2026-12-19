@extends('layouts.admin')

@section('title', 'Thêm sản phẩm')

@section('content')
<h2 class="mb-4 fw-bold">Thêm sản phẩm</h2>
@include('admin.products._form', ['action' => route('admin.products.store'), 'method' => 'POST'])
@endsection
