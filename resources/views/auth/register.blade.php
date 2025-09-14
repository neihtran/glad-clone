@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-10">
    <h2 class="text-2xl font-bold mb-4">Đăng ký</h2>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label>Tên</label>
            <input type="text" name="name" class="border w-full p-2" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="border w-full p-2" required>
        </div>
        <div class="mb-3">
            <label>Mật khẩu</label>
            <input type="password" name="password" class="border w-full p-2" required>
        </div>
        <div class="mb-3">
            <label>Xác nhận mật khẩu</label>
            <input type="password" name="password_confirmation" class="border w-full p-2" required>
        </div>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2">Đăng ký</button>
    </form>
</div>
@endsection
