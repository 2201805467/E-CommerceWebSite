<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyShop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .form-input {
            width: 100%;
            padding: 0.5rem;
            border-radius: 0.375rem;
            border: 1px solid #d1d5da;
            transition: all 0.2s ease-in-out;
        }
        .form-input:focus {
            outline: 2px solid transparent;
            outline-offset: 2px;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.5);
        }
    </style>
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal">
    <!-- Navbar -->
    <nav class="bg-gray-900 text-white p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <a class="text-xl font-bold" href="{{ route('products.index') }}">MyShop</a>
            <div class="flex items-center space-x-4">
                @auth
                    <a class="hover:text-gray-300 transition duration-200" href="{{ route('products.dashboard') }}">Dashboard</a>
                    <!-- New Wishlist Link -->
                    <a class="hover:text-gray-300 transition duration-200" href="{{ route('products.wishlist') }}">Wishlist</a>
                    <a class="hover:text-gray-300 transition duration-200" href="{{ route('products.create') }}">Add Product</a>
                    <span class="text-gray-400 hidden md:block">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="hover:text-gray-300 transition duration-200">Logout</button>
                    </form>
                @else
                    <a class="hover:text-gray-300 transition duration-200" href="{{ route('login') }}">Login</a>
                    <a class="hover:text-gray-300 transition duration-200" href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container mx-auto mt-6">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white text-center py-3 mt-4">
        <p>&copy; {{ date('Y') }} TahaShop. All rights reserved.</p>
    </footer>
</body>
</html>
