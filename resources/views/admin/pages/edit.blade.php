@extends('layouts.app')

@section('title', 'Chỉnh sửa trang nội dung')

@section('content')
    <div class="p-6 max-w-lg mx-auto">
        <h1 class="text-2xl font-bold mb-4">Sửa trang: {{ $page->title }}</h1>

        <form method="POST" action="{{ route('pages.update', $page->id) }}">
            @csrf @method('PUT')
            <div class="mb-4">
                <label class="block">Tiêu đề</label>
                <input type="text" name="title" value="{{ $page->title }}" class="border w-full p-2" required>
            </div>
            <div class="mb-4">
                <label class="block">Slug</label>
                <input type="text" name="slug" value="{{ $page->slug }}" class="border w-full p-2" required>
            </div>
            <div class="mb-4">
                <label class="block">Nội dung</label>
                <textarea name="content" class="border w-full p-2" rows="6">{{ $page->content }}</textarea>
            </div>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2">Cập nhật</button>
        </form>
    </div>
@endsection
