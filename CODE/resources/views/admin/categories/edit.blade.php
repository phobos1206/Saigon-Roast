@extends('layouts.admin')

@section('title', 'Sửa danh mục')

@section('content')
<h2 class="mb-4 fw-bold">Sửa danh mục</h2>
@include('admin.categories._form', ['action' => route('admin.categories.update', $category), 'method' => 'PUT'])
@endsection
