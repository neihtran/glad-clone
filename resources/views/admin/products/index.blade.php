@extends('layouts.app')

@section('title', 'Quản lý sản phẩm')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Danh sách sản phẩm</h1>
    <a href="{{ route('products.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">+ Thêm sản phẩm</a>

    <table class="w-full mt-4 border">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-2 border">ID</th>
                <th class="p-2 border">Tên</th>
                <th class="p-2 border">Danh mục</th>
                <th class="p-2 border">Giá</th>
                <th class="p-2 border">Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    <td class="border p-2">{{ $product->id }}</td>
                    <td class="border p-2">{{ $product->name }}</td>
                    <td class="border p-2">{{ $product->category->name ?? 'Không có' }}</td>
                    <td class="border p-2">{{ number_format($product->price) }}đ</td>
                    <td class="border p-2">
                        <a href="{{ route('products.edit', $product->id) }}" class="text-blue-600">Sửa</a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline-block">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600" onclick="return confirm('Xóa sản phẩm này?')">Xóa</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
