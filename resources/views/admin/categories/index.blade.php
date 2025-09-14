@extends('layouts.app')

@section('title', 'Quản lý danh mục')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Danh mục sản phẩm</h1>
    <a href="{{ route('categories.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">+ Thêm danh mục</a>

    <table class="w-full mt-4 border">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-2 border">ID</th>
                <th class="p-2 border">Tên</th>
                <th class="p-2 border">Slug</th>
                <th class="p-2 border">Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
                <tr>
                    <td class="border p-2">{{ $category->id }}</td>
                    <td class="border p-2">{{ $category->name }}</td>
                    <td class="border p-2">{{ $category->slug }}</td>
                    <td class="border p-2">
                        <a href="{{ route('categories.edit', $category->id) }}" class="text-blue-600">Sửa</a>
                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline-block">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600" onclick="return confirm('Xóa danh mục này?')">Xóa</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

