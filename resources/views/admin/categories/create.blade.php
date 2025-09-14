@extends('layouts.app')

@section('title', 'Thêm sản phẩm')

@section('content')
<div class="p-6 max-w-lg mx-auto">
    <h1 class="text-2xl font-bold mb-4">Thêm sản phẩm</h1>

    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
        @csrf

        <!-- Tên sản phẩm -->
        <div class="mb-4">
            <label class="block">Tên sản phẩm</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   class="border w-full p-2" required>
        </div>

        <!-- Slug -->
        <div class="mb-4">
            <label class="block">Slug</label>
            <input type="text" name="slug" value="{{ old('slug') }}"
                   class="border w-full p-2" required>
        </div>

        <!-- Danh mục -->
        <div class="mb-4">
            <label class="block">Danh mục</label>
            <select name="category_id" class="border w-full p-2" required>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Giá -->
        <div class="mb-4">
            <label class="block">Giá</label>
            <input type="number" name="price" value="{{ old('price') }}"
                   class="border w-full p-2" required>
        </div>

        <!-- Giá khuyến mãi -->
        <div class="mb-4">
            <label class="block">Giá khuyến mãi</label>
            <input type="number" name="sale_price" value="{{ old('sale_price') }}"
                   class="border w-full p-2">
        </div>

        <!-- Ảnh sản phẩm -->
        <div class="mb-4">
            <label class="block">Ảnh sản phẩm</label>
            <input type="file" name="image" class="border w-full p-2">
            @error('image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Nút submit -->
        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">
            Lưu
        </button>
    </form>
</div>
@endsection
