@extends('layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-extrabold text-gray-900 mb-8 border-b-4 border-blue-500 pb-2">
        My Saved Products (Wishlist)
    </h1>

    @if ($products->isEmpty())
        <div class="text-center py-16 bg-white rounded-xl shadow-lg">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.84 4.16a5.5 5.5 0 00-7.78 0L12 5.12l-1.06-.96a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.04l7.68-7.68 1.06-1.06a5.5 5.5 0 000-7.78z" />
            </svg>
            <h3 class="mt-2 text-xl font-medium text-gray-900">Your Wishlist is Empty</h3>
            <p class="mt-1 text-md text-gray-500">
                You haven't saved any products yet. Browse the marketplace to find items you love!
            </p>
            <div class="mt-6">
                <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                    Go to Marketplace
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach ($products as $product)
                <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 overflow-hidden flex flex-col">
                    <!-- Image -->
                    <a href="{{ route('products.show', $product->id) }}" class="block h-48 overflow-hidden">
                        @if($product->images->isNotEmpty())
                            <img class="w-full h-full object-cover transform hover:scale-105 transition duration-500" 
                                src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                alt="{{ $product->title }}">
                        @else
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-500">No Image</span>
                            </div>
                        @endif
                    </a>

                    <!-- Details -->
                    <div class="p-5 flex-grow flex flex-col justify-between">
                        <div>
                            <span class="inline-block px-3 py-1 text-xs font-semibold leading-none rounded-full 
                                @if($product->status == 'available') bg-green-100 text-green-800
                                @elseif($product->status == 'sold') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800 @endif mb-2">
                                {{ ucfirst($product->status) }}
                            </span>
                            <h2 class="text-xl font-bold text-gray-900 truncate mb-1">
                                <a href="{{ route('products.show', $product->id) }}" class="hover:text-blue-600 transition duration-200">
                                    {{ $product->title }}
                                </a>
                            </h2>
                            <p class="text-2xl font-extrabold text-blue-600 mb-3">${{ number_format($product->price, 2) }}</p>
                        </div>
                        
                        <!-- Action Button -->
                        <div class="mt-4 flex justify-between items-center">
                            <a href="{{ route('products.show', $product->id) }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm transition duration-200">
                                View Details &rarr;
                            </a>
                            
                            <!-- Remove from Wishlist Form -->
                            <form action="{{ route('products.wishlist.toggle', $product) }}" method="POST">
                                @csrf
                                <button type="submit" class="p-2 rounded-full text-red-500 bg-red-100 hover:bg-red-200 transition duration-200" title="Remove from Wishlist">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
