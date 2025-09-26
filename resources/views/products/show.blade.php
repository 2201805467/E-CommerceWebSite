@extends('layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden md:flex">
        <div class="md:flex-shrink-0 md:w-1/2 p-4">
            @if($product->images->isNotEmpty())
                <div class="relative w-full h-96 mb-4">
                    <img id="main-image" class="w-full h-full object-cover rounded-lg shadow-md" src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->title }}">
                </div>

                <div class="flex space-x-2 overflow-x-auto p-2">
                    @foreach($product->images as $image)
                        <img 
                            class="h-20 w-20 object-cover rounded-lg shadow-sm cursor-pointer border-2 border-transparent hover:border-blue-500 transition-colors duration-200"
                            src="{{ asset('storage/' . $image->image_path) }}" 
                            alt="{{ $product->title }} thumbnail"
                            onclick="document.getElementById('main-image').src = this.src;"
                        >
                    @endforeach
                </div>
            @else
                <div class="h-96 w-full bg-gray-200 flex items-center justify-center rounded-lg shadow-md">
                    <span class="text-gray-500 text-lg">No Image</span>
                </div>
            @endif
        </div>
        
        <div class="p-8 md:w-1/2">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $product->title }}</h1>
            <p class="text-xl font-semibold text-blue-600 mb-4">${{ number_format($product->price, 2) }}</p>
            
            <p class="text-gray-600 text-sm mb-4">
                <span class="font-semibold">Category:</span> {{ $product->category->name }}
            </p>
            
            <p class="text-gray-700 mb-6">
                {{ $product->description }}
            </p>

            <p class="text-gray-600 text-sm mb-2">
                <span class="font-semibold">Status:</span> 
                <span class="inline-block px-2 py-1 leading-none rounded-full text-xs font-bold uppercase 
                    @if($product->status == 'available') bg-green-200 text-green-800
                    @elseif($product->status == 'sold') bg-red-200 text-red-800
                    @else bg-yellow-200 text-yellow-800 @endif">
                    {{ $product->status }}
                </span>
            </p>
            <p class="text-gray-600 text-sm">
                <span class="font-semibold">Stock:</span> {{ $product->stock }}
            </p>
            
            <div class="mt-8 flex flex-col sm:flex-row gap-4 items-center">
                @if(auth()->check() && $product->user_id == auth()->id())
                    <a href="{{ route('products.edit', $product->id) }}" class="flex-grow text-center bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-4 rounded-lg focus:outline-none focus:shadow-outline transition duration-200">
                        Edit Product
                    </a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');" class="flex-grow">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-4 rounded-lg focus:outline-none focus:shadow-outline transition duration-200">
                            Delete
                        </button>
                    </form>
                @else
                    <button class="flex-grow bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg focus:outline-none focus:shadow-outline transition duration-200">
                        Buy Now
                    </button>

                    @auth
                    <form action="{{ route('products.wishlist.toggle', $product) }}" method="POST" class="inline-block">
                        @csrf
                        <button type="submit" class="p-3 rounded-full shadow transition-colors duration-200 
                            @if($isSaved) 
                                bg-red-500 text-white hover:bg-red-600 
                            @else 
                                bg-gray-200 text-gray-500 hover:bg-gray-300 
                            @endif"
                            title="{{ $isSaved ? 'Remove from Wishlist' : 'Save for Later' }}">
                            
                            <svg class="w-6 h-6" fill="{{ $isSaved ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-.318-.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </button>
                    </form>
                    @endauth
                @endif
            </div>
        </div>
    </div>
</div>
@endsection