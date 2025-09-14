@extends('layouts.app')
@section('title',$category->name)
@section('content')
  <h1 class="text-2xl font-semibold mb-4">{{ $category->name }}</h1>
  <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
    @foreach($products as $p)
      <a href="{{ route('product.show',$p->slug) }}" class="border p-3 hover:shadow">
        <img class="w-full aspect-square object-cover" src="{{ $p->images->first()->path ?? 'https://picsum.photos/600' }}">
        <div class="mt-2 font-medium">{{ $p->name }}</div>
        <div class="mt-1">
          @if($p->sale_price)
            <span class="font-semibold">{{ number_format($p->sale_price) }}₫</span>
            <span class="line-through text-gray-500 text-sm">{{ number_format($p->price) }}₫</span>
          @else
            <span class="font-semibold">{{ number_format($p->price) }}₫</span>
          @endif
        </div>
      </a>
    @endforeach
  </div>
  <div class="mt-6">{{ $products->links() }}</div>
@endsection
