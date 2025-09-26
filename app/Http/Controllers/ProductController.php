<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::with('user', 'category', 'images');
        $categories = Category::all();
        $search = $request->input('search');

        if ($request->has('category_id') && $request->category_id !== null) {
            $query->where('category_id', $request->category_id);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->get();
        
        // Initialize featured products as an empty collection
        $featuredProducts = collect();
        
        // ONLY fetch featured products if the user is NOT actively searching
        if (empty($search)) {
            $featuredQuery = Product::with('images')->latest()->take(4);

            if ($request->has('category_id') && $request->category_id !== null) {
                $featuredQuery->where('category_id', $request->category_id);
            }

            $featuredProducts = $featuredQuery->get();
        }

        return view('products.index', compact('products', 'categories', 'featuredProducts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'stock' => 'integer|min:1',
            'status' => 'required|in:available,sold,pending',
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['user_id'] = auth()->id();

        $product = Product::create($validated);
        
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePath = $image->store('products', 'public');
                $product->images()->create([
                    'image_path' => $imagePath,
                ]);
            }
        }

        return redirect()->route('products.index')->with('success', 'Product added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        // Check if the authenticated user has this product in their wishlist
        $isSaved = false;
        if (auth()->check()) {
            $isSaved = auth()->user()->wishlist()->where('product_id', $product->id)->exists();
        }

        return view('products.show', compact('product', 'isSaved'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        if ($product->user_id !== auth()->id()) {
            return redirect()->route('products.show', $product)->with('error', 'You are not authorized to edit this product.');
        }

        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        if ($product->user_id !== auth()->id()) {
            return redirect()->route('products.show', $product)->with('error', 'You are not authorized to update this product.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'stock' => 'integer|min:1',
            'status' => 'required|in:available,sold,pending',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product->update($validated);

        if ($request->hasFile('images')) {
            // Delete old images
            foreach ($product->images as $image) {
                Storage::disk('public')->delete($image->image_path);
                $image->delete();
            }

            // Upload new images
            foreach ($request->file('images') as $image) {
                $imagePath = $image->store('products', 'public');
                $product->images()->create(['image_path' => $imagePath]);
            }
        }

        return redirect()->route('products.show', $product)->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if ($product->user_id !== auth()->id()) {
            return redirect()->route('products.show', $product)->with('error', 'You are not authorized to delete this product.');
        }

        // Delete associated images from storage
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
    }

    /**
     * Display a dashboard of products for the authenticated user.
     */
    public function dashboard(Request $request)
    {
        $query = Product::where('user_id', auth()->id())->with('user', 'category', 'images');
        $categories = Category::all();

        if ($request->has('category_id') && $request->category_id !== null) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->get();

        return view('products.dashboard', compact('products', 'categories'));
    }

    /**
     * Toggle a product on or off the user's wishlist.
     */
    public function toggleWishlist(Product $product)
    {
        // Assuming the User model has a many-to-many relationship named 'wishlist'
        // that operates on a pivot table (e.g., 'wishlists' table).
        auth()->user()->wishlist()->toggle($product->id);

        $isSaved = auth()->user()->wishlist()->where('product_id', $product->id)->exists();

        $message = $isSaved ? 'Product added to your wishlist!' : 'Product removed from your wishlist.';
        
        return redirect()->back()->with('success', $message);
    }

    /**
     * Display the user's wishlist of saved products.
     */
    public function wishlist(Request $request)
    {
        // Assuming the User model has a 'wishlist' relationship that returns Product models.
        $products = auth()->user()->wishlist()->with('images')->get();

        return view('products.wishlist', compact('products'));
    }
}