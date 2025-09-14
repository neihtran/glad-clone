@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
    <!-- Danh mục -->
    <h2 class="text-3xl font-bold text-center mb-10">Danh mục sản phẩm</h2>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-10 px-6">
        @foreach($categories as $c)
            <a href="{{ route('category.show',$c->slug) }}" class="group block text-center">
                <!-- Ảnh tròn -->
                <div class="w-48 h-48 rounded-full overflow-hidden mx-auto shadow-md group-hover:shadow-lg transition duration-300">
                    <img src="{{ $c->image ?? 'https://picsum.photos/400' }}"
                         alt="{{ $c->name }}"
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                </div>
                <!-- Tên danh mục -->
                <div class="mt-4">
                    <span class="px-6 py-2 bg-white rounded-full shadow text-gray-900 font-semibold text-sm group-hover:bg-black group-hover:text-white transition duration-300">
                        {{ strtoupper($c->name) }}
                    </span>
                </div>
            </a>
        @endforeach
    </div>
@endsection
