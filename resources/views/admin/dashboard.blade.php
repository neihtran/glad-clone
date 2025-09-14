@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Trang quản trị</h1>

    <ul class="space-y-3">
        <li><a href="{{ route('categories.index') }}" class="text-blue-600">Quản lý danh mục</a></li>
        <li><a href="{{ route('products.index') }}" class="text-blue-600">Quản lý sản phẩm</a></li>
        <li><a href="{{ route('pages.index') }}" class="text-blue-600">Quản lý trang nội dung</a></li>
    </ul>
</div>
@endsection
