@extends('layouts.app')

@section('title', 'Thêm sản phẩm')

@section('content')
<div class="p-6 max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Thêm sản phẩm mới</h1>

    <form method="POST" action="{{ route('products.store') }}">
        @csrf
        <div class="mb-4">
            <label class="block">Tên sản phẩm</label>
            <input type="text" name="name" class="border w-full p-2" required>
        </div>

        <div class="mb-4">
            <label class="block">Slug</label>
            <input type="text" name="slug" class="border w-full p-2" required>
        </div>

        <div class="mb-4">
            <label class="block">Danh mục</label>
            <select name="category_id" class="border w-full p-2" required>
                @foreach(\App\Models\Category::all() as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block">Giá</label>
            <input type="number" name="price" class="border w-full p-2" required>
        </div>

        <div class="mb-4">
            <label class="block">Giá khuyến mãi (nếu có)</label>
            <input type="number" name="sale_price" class="border w-full p-2">
        </div>

        <div class="mb-4">
            <label class="block">Ảnh (URL)</label>
            <input type="text" name="image" class="border w-full p-2">
        </div>

        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Lưu</button>
    </form>
</div>
@endsection
