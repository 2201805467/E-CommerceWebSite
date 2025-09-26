@extends('layout')

@section('content')
<!-- Category Widgets and Search Section -->
<div class="text-center mb-6">
    <h1 class="text-4xl font-bold text-gray-900 mb-4">Products For Sale</h1>
    
    <!-- Search Form -->
    <div class="max-w-xl mx-auto mb-4">
        <form action="{{ route('products.index') }}" method="GET" class="flex items-center space-x-2">
            <input type="text" name="search" placeholder="Search products..." 
                    value="{{ request('search') }}"
                    class="form-input flex-grow px-4 py-2 rounded-lg border-2 border-gray-300 focus:outline-none focus:border-blue-500 transition-colors duration-200">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-200">
                Search
            </button>
        </form>
    </div>

    <!-- Category Filter -->
    <div class="flex justify-center flex-wrap gap-2">
        <a href="{{ route('products.index', ['search' => request('search')]) }}" class="bg-gray-200 text-gray-700 py-2 px-4 rounded-full font-semibold transition-colors duration-200 hover:bg-gray-300">All</a>
        @foreach($categories as $category)
            <a href="{{ route('products.index', ['category_id' => $category->id, 'search' => request('search')]) }}" class="bg-gray-200 text-gray-700 py-2 px-4 rounded-full font-semibold transition-colors duration-200 hover:bg-gray-300">
                {{ $category->name }}
            </a>
        @endforeach
    </div>
</div>

<!-- Featured Products Section: Only displayed when not searching -->
@if($featuredProducts->isNotEmpty())
<div class="mb-8">
    <h2 class="text-3xl font-bold text-gray-900 mb-4">Featured Products</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
        @forelse($featuredProducts as $product)
            <a href="{{ route('products.show', $product->id) }}" class="block">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-300 transform hover:scale-105 border-2 border-blue-500">
                    @if($product->images->isNotEmpty())
                        <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                            class="w-full h-48 object-cover" 
                            alt="{{ $product->title }}">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500">
                            <span class="text-center">No Image</span>
                        </div>
                    @endif
                    
                    <div class="p-4 flex flex-col h-full">
                        <h2 class="text-xl font-bold text-gray-800">{{ $product->title }}</h2>
                        <p class="mt-1 text-lg font-semibold text-blue-600">${{ number_format($product->price, 2) }}</p>
                        <p class="mt-2 text-gray-600 text-sm line-clamp-2 flex-grow">{{ $product->description }}</p>
                        <div class="mt-4">
                            <span class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg focus:outline-none focus:shadow-outline transition duration-200">View Details &rarr;</span>
                        </div>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full text-center py-6 text-gray-500">
                {{-- This message won't be displayed thanks to the outer @if --}}
            </div>
        @endforelse
    </div>
</div>

<hr class="my-8 border-gray-300">
@endif

<!-- All Products Grid -->
<h2 class="text-3xl font-bold text-gray-900 mb-4">
    @if(request('search'))
        Search Results
    @else
        All Products
    @endif
</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @forelse($products as $product)
        <a href="{{ route('products.show', $product->id) }}" class="block">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-300 transform hover:scale-105">
                @if($product->images->isNotEmpty())
                    <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                            class="w-full h-48 object-cover" 
                            alt="{{ $product->title }}">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500">
                        <span class="text-center">No Image</span>
                    </div>
                @endif
                
                <div class="p-4 flex flex-col h-full">
                    <h2 class="text-xl font-bold text-gray-800">{{ $product->title }}</h2>
                    <p class="mt-1 text-lg font-semibold text-blue-600">${{ number_format($product->price, 2) }}</p>
                    <p class="mt-2 text-gray-600 text-sm line-clamp-2 flex-grow">{{ $product->description }}</p>
                    <div class="mt-4">
                        <span class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg focus:outline-none focus:shadow-outline transition duration-200">View Details &rarr;</span>
                    </div>
                </div>
            </div>
        </a>
    @empty
        <div class="col-span-full text-center py-12 text-gray-500 text-lg">
            <p>No products found based on your search or filter criteria.</p>
        </div>
    @endforelse
</div>
@endsection
