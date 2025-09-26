@extends('layout')

@section('content')
<div class="text-center my-4">
    <h1 class="text-4xl font-bold text-gray-900 mb-6 text-center">Your Products</h1>
    <div class="flex justify-center mb-8">
        <a href="{{ route('products.create') }}" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-full shadow-lg transition duration-300">
            Add New Product
        </a>
    </div>
</div>

<div class="flex flex-wrap justify-center gap-4 mb-8">
    <a href="{{ route('products.dashboard') }}" class="bg-white text-gray-700 py-3 px-6 rounded-full shadow-md font-bold text-sm hover:bg-gray-100">
        All
    </a>
    @foreach($categories as $category)
        <a href="{{ route('products.dashboard', ['category_id' => $category->id]) }}" class="bg-white text-gray-700 py-3 px-6 rounded-full shadow-md font-bold text-sm hover:bg-gray-100">
            {{ $category->name }}
        </a>
    @endforeach
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @forelse($products as $product)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-300 transform hover:scale-105">
            @if($product->images->isNotEmpty())
                <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->title }}" class="w-full h-48 object-cover">
            @else
                <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500">
                    No Image
                </div>
            @endif
            <div class="p-4">
                <h2 class="text-xl font-bold text-gray-800">{{ $product->title }}</h2>
                <p class="mt-1 text-lg font-semibold text-blue-600">${{ number_format($product->price, 2) }}</p>
                <p class="mt-2 text-gray-600 text-sm line-clamp-2">{{ $product->description ?? 'No description provided.' }}</p>
                <div class="mt-4 flex items-center justify-between">
                    <a href="{{ route('products.show', $product->id) }}" class="text-sm text-blue-500 hover:text-blue-700 font-semibold transition duration-200">View Details &rarr;</a>
                    <span class="text-xs text-gray-500 bg-gray-200 rounded-full px-2 py-1">{{ $product->category->name }}</span>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-12 text-gray-500 text-lg">
            <p>You haven't posted any products yet. <a href="{{ route('products.create') }}" class="text-blue-500 hover:text-blue-700 font-bold">Add your first product now!</a></p>
        </div>
    @endforelse
</div>
@endsection
