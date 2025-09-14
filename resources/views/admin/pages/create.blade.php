@extends('layouts.app')

@section('title', 'Thêm trang nội dung')

@section('content')
    <div class="p-6 max-w-lg mx-auto">
        <h1 class="text-2xl font-bold mb-4">Thêm trang mới</h1>

        <form method="POST" action="{{ route('pages.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block">Tiêu đề</label>
                <input type="text" name="title" class="border w-full p-2" required>
            </div>
            <div class="mb-4">
                <label class="block">Slug</label>
                <input type="text" name="slug" class="border w-full p-2" required>
            </div>
            <div class="mb-4">
                <label class="block">Nội dung</label>
                <textarea name="content" class="border w-full p-2" rows="6"></textarea>
            </div>
            <button type="submit" class="bg-green-500 text-white px-4 py-2">Lưu</button>
        </form>
    </div>
@endsection
