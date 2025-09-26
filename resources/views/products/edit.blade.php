@extends('layout')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden md:max-w-2xl mt-8">
    <div class="md:flex-shrink-0 p-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-6 text-center">Edit Product</h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-4" role="alert">
                <strong class="font-bold">Oops!</strong>
                <span class="block sm:inline">There were some problems with your input.</span>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                    <input type="text" name="title" id="title" class="mt-1 form-input w-full px-3 py-2 border rounded-lg" value="{{ old('title', $product->title) }}" required>
                </div>

                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700">Price</label>
                    <input type="number" name="price" id="price" class="mt-1 form-input w-full px-3 py-2 border rounded-lg" step="0.01" value="{{ old('price', $product->price) }}" required>
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700">Category</label>
                    <select name="category_id" id="category_id" class="mt-1 form-input w-full px-3 py-2 border rounded-lg" required>
                        <option value="">Select a category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="stock" class="block text-sm font-medium text-gray-700">Stock</label>
                    <input type="number" name="stock" id="stock" class="mt-1 form-input w-full px-3 py-2 border rounded-lg" value="{{ old('stock', $product->stock) }}" required>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                    <select name="status" id="status" class="mt-1 form-input w-full px-3 py-2 border rounded-lg">
                        <option value="available" {{ old('status', $product->status) == 'available' ? 'selected' : '' }}>Available</option>
                        <option value="sold" {{ old('status', $product->status) == 'sold' ? 'selected' : '' }}>Sold</option>
                        <option value="pending" {{ old('status', $product->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>

                <div>
                    <label for="images" class="block text-sm font-medium text-gray-700">Product Images</label>
                    <input type="file" name="images[]" id="images" class="mt-1 form-input w-full px-3 py-2 border rounded-lg" multiple>
                    @if($product->images->isNotEmpty())
                        <p class="text-sm text-gray-500 mt-2">Current images:</p>
                        <div class="flex flex-wrap gap-2 mt-2">
                            @foreach($product->images as $image)
                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->title }}" class="h-20 w-auto rounded-lg shadow-sm">
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-6">
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" id="description" rows="3" class="mt-1 form-input w-full px-3 py-2 border rounded-lg">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="mt-6 flex justify-between">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg focus:outline-none focus:shadow-outline transition duration-200">
                    Update Product
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
