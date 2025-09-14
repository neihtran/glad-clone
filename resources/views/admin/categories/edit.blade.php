@extends('layouts.app')

@section('title', 'Sửa sản phẩm')

@section('content')
<div class="p-6 max-w-lg mx-auto">
    <h1 class="text-2xl font-bold mb-4">Sửa sản phẩm</h1>

    <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Tên sản phẩm -->
        <div class="mb-4">
            <label class="block">Tên sản phẩm</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}"
                   class="border w-full p-2" required>
        </div>

        <!-- Slug -->
        <div class="mb-4">
            <label class="block">Slug</label>
            <input type="text" name="slug" value="{{ old('slug', $product->slug) }}"
                   class="border w-full p-2" required>
        </div>

        <!-- Danh mục -->
        <div class="mb-4">
            <label class="block">Danh mục</label>
            <select name="category_id" class="border w-full p-2" required>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}"
                        {{ $product->category_id == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Giá -->
        <div class="mb-4">
            <label class="block">Giá</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}"
                   class="border w-full p-2" required>
        </div>

        <!-- Giá khuyến mãi -->
        <div class="mb-4">
            <label class="block">Giá khuyến mãi</label>
            <input type="number" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}"
                   class="border w-full p-2">
        </div>

        <!-- Hiển thị ảnh cũ -->
        @if($product->image)
            <div class="mb-4">
                <label class="block">Ảnh hiện tại:</label>
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-32 mb-3">
            </div>
        @endif

        <!-- Upload ảnh mới -->
        <div class="mb-4">
            <label class="block">Chọn ảnh mới</label>
            <input type="file" name="image" class="border w-full p-2">
        </div>

        <!-- Nút submit -->
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
            Cập nhật
        </button>
    </form>
</div>
@endsection
