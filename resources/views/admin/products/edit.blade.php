@extends('layouts.app')

@section('title', 'Sửa sản phẩm')

@section('content')
<div class="p-6 max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Sửa sản phẩm</h1>

    <form method="POST" action="{{ route('products.update', $product->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block">Tên sản phẩm</label>
            <input type="text" name="name" value="{{ $product->name }}" class="border w-full p-2" required>
        </div>

        <div class="mb-4">
            <label class="block">Slug</label>
            <input type="text" name="slug" value="{{ $product->slug }}" class="border w-full p-2" required>
        </div>

        <div class="mb-4">
            <label class="block">Danh mục</label>
            <select name="category_id" class="border w-full p-2" required>
                @foreach(\App\Models\Category::all() as $category)
                    <option value="{{ $category->id }}"
                        {{ $product->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block">Giá</label>
            <input type="number" name="price" value="{{ $product->price }}" class="border w-full p-2" required>
        </div>

        <div class="mb-4">
            <label class="block">Giá khuyến mãi (nếu có)</label>
            <input type="number" name="sale_price" value="{{ $product->sale_price }}" class="border w-full p-2">
        </div>

        <div class="mb-4">
            <label class="block">Ảnh (URL)</label>
            <input type="text" name="image" value="{{ $product->image }}" class="border w-full p-2">
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Cập nhật</button>
    </form>
</div>
@endsection
