<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GLAD.VN')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">

    <!-- Header -->
    <header class="bg-white shadow">
        <div class="container mx-auto flex justify-between items-center py-4">
            <a href="{{ route('home') }}" class="text-2xl font-bold">GLAD.VN</a>

            <nav class="flex gap-6">
                @foreach(\App\Models\Category::select('name','slug')->get() as $c)
                    <a href="{{ route('category.show',$c->slug) }}" class="hover:text-blue-600">
                        {{ $c->name }}
                    </a>
                @endforeach
            </nav>

            <div class="flex gap-4">
                <a href="{{ route('cart.index') }}">🛒 Giỏ hàng</a>
                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ url('/admin') }}">Quản trị</a>
                    @else
                        <a href="{{ url('/dashboard') }}">Tài khoản</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Đăng xuất</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Đăng nhập</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Nội dung -->
    <main class="container mx-auto py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-6 mt-10">
        <div class="container mx-auto text-center">
            <p>© {{ date('Y') }} GLAD.VN - All Rights Reserved</p>
        </div>
    </footer>
</body>
</html>
