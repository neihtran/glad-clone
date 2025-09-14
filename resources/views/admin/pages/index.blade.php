@extends('layouts.app')

@section('title', 'Quản lý trang nội dung')

@section('content')
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Danh sách trang</h1>
        <a href="{{ route('pages.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">+ Thêm trang</a>

        <table class="w-full mt-4 border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2 border">ID</th>
                    <th class="p-2 border">Tiêu đề</th>
                    <th class="p-2 border">Slug</th>
                    <th class="p-2 border">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pages as $page)
                    <tr>
                        <td class="border p-2">{{ $page->id }}</td>
                        <td class="border p-2">{{ $page->title }}</td>
                        <td class="border p-2">{{ $page->slug }}</td>
                        <td class="border p-2">
                            <a href="{{ route('pages.edit', $page->id) }}" class="text-blue-600">Sửa</a>
                            <form action="{{ route('pages.destroy', $page->id) }}" method="POST" class="inline-block">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600" onclick="return confirm('Xóa trang này?')">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
