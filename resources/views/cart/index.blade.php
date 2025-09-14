@extends('layouts.app')
@section('title','Giỏ hàng')
@section('content')
<h1 class="text-2xl font-semibold mb-4">Giỏ hàng</h1>

@if(empty($cart))
  <p>Giỏ hàng của bạn hiện đang trống.</p>
@else
  <form method="post" action="{{ route('cart.update') }}">
    @csrf
    <table class="w-full border">
      <thead><tr class="bg-gray-50">
        <th class="p-2 text-left">Sản phẩm</th>
        <th class="p-2">Giá</th>
        <th class="p-2">SL</th>
        <th class="p-2">Tạm tính</th>
        <th></th>
      </tr></thead>
      <tbody>
        @foreach($cart as $key=>$item)
        <tr class="border-t">
          <td class="p-2">{{ $item['name'] }} @if($item['variant_name']) ({{ $item['variant_name'] }}) @endif</td>
          <td class="p-2 text-center">{{ number_format($item['price']) }}₫</td>
          <td class="p-2 text-center">
            <input type="number" name="items[{{ $key }}]" value="{{ $item['qty'] }}" min="1" class="w-20 border p-1 text-center">
          </td>
          <td class="p-2 text-center">{{ number_format($item['line_total']) }}₫</td>
          <td class="p-2 text-center">
            <form method="post" action="{{ route('cart.remove') }}">
              @csrf
              <input type="hidden" name="key" value="{{ $key }}">
              <button class="text-red-600">Xóa</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
    <div class="mt-4 flex gap-3">
      <button class="bg-gray-800 text-white px-4 py-2">Cập nhật giỏ</button>
      <a href="{{ route('home') }}" class="px-4 py-2 border">Tiếp tục mua sắm</a>
    </div>
  </form>

  <div class="mt-6 p-4 border max-w-md ml-auto">
    <div class="flex justify-between mb-2">
      <span>Tạm tính</span><strong>{{ number_format($subtotal) }}₫</strong>
    </div>
    <form class="space-y-2 mt-3" method="post" action="{{ route('cart.checkout') }}">
      @csrf
      <input class="border p-2 w-full" name="fullname" placeholder="Họ và tên" required>
      <input class="border p-2 w-full" name="phone" placeholder="Số điện thoại" required>
      <input class="border p-2 w-full" name="email" placeholder="Email">
      <input class="border p-2 w-full" name="address" placeholder="Địa chỉ nhận hàng" required>
      <button class="bg-black text-white px-4 py-2 w-full">ĐẶT HÀNG</button>
    </form>
  </div>
@endif
@endsection
