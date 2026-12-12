@extends('layouts.admin')

@section('title', 'Sửa sản phẩm')

@section('content')
<h2 class="mb-4 fw-bold">Sửa sản phẩm</h2>
@include('admin.products._form', ['action' => route('admin.products.update', $product), 'method' => 'PUT'])
@endsection
