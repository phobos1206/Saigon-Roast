@extends('layouts.admin')

@section('title', 'Thêm danh mục')

@section('content')
<h2 class="mb-4 fw-bold">Thêm danh mục</h2>
@include('admin.categories._form', ['action' => route('admin.categories.store'), 'method' => 'POST'])
@endsection
