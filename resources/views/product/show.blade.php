@extends('layouts.app')
@section('title',$product->name)
@section('content')
<div class="grid md:grid-cols-2 gap-8">
  <div>
    <img class="w-full aspect-square object-cover border" src="{{ $product->images->first()->path ?? 'https://picsum.photos/800' }}">
    <div class="grid grid-cols-4 gap-2 mt-2">
      @foreach($product->images as $img)
        <img class="w-full aspect-square object-cover border" src="{{ $img->path }}">
      @endforeach
    </div>
  </div>
  <div>
    <h1 class="text-2xl font-semibold">{{ $product->name }}</h1>
    <div class="mt-2">
      @if($product->sale_price)
        <span class="text-2xl font-bold">{{ number_format($product->sale_price) }}₫</span>
        <span class="line-through text-gray-500 ml-2">{{ number_format($product->price) }}₫</span>
      @else
        <span class="text-2xl font-bold">{{ number_format($product->price) }}₫</span>
      @endif
    </div>
    <div class="mt-3 text-sm text-gray-700">{!! nl2br(e($product->short_desc)) !!}</div>

    @if($product->variants->count())
      <form class="mt-4" method="post" action="{{ route('cart.add') }}">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <label class="block mb-1 font-medium">Tùy chọn</label>
        <select name="variant_id" class="border p-2">
          @foreach($product->variants as $v)
            <option value="{{ $v->id }}">{{ $v->name }}</option>
          @endforeach
        </select>
        <div class="mt-3 flex items-center gap-2">
          <input class="border p-2 w-20" type="number" min="1" name="qty" value="1">
          <button class="bg-black text-white px-6 py-2">Thêm vào giỏ</button>
        </div>
      </form>
    @else
      <form class="mt-4" method="post" action="{{ route('cart.add') }}">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <input type="hidden" name="qty" value="1">
        <button class="bg-black text-white px-6 py-2">Thêm vào giỏ</button>
      </form>
    @endif
  </div>
</div>

<h2 class="text-xl font-semibold mt-10 mb-4">Sản phẩm liên quan</h2>
<div class="grid grid-cols-2 md:grid-cols-4 gap-6">
  @foreach($related as $p)
    <a href="{{ route('product.show',$p->slug) }}" class="border p-3 hover:shadow">
      <img class="w-full aspect-square object-cover" src="{{ $p->images->first()->path ?? 'https://picsum.photos/600' }}">
      <div class="mt-2">{{ $p->name }}</div>
    </a>
  @endforeach
</div>
@endsection
