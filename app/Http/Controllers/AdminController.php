<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use App\Models\Promotion;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    // --- CATEGORIES ---
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon_url' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
        ]);

        $imageUrl = $request->icon_url;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('products-Images'), $filename);
            $imageUrl = 'products-Images/' . $filename;
        }

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'icon_url' => $imageUrl,
        ]);

        return back()->with('success', 'Category added successfully!');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon_url' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'icon_url' => $request->icon_url,
        ];

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($category->icon_url && File::exists(public_path($category->icon_url))) {
                File::delete(public_path($category->icon_url));
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('products-Images'), $filename);
            $data['icon_url'] = 'products-Images/' . $filename;
        }

        $category->update($data);

        return back()->with('success', 'Category updated successfully!');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->icon_url && File::exists(public_path($category->icon_url))) {
            File::delete(public_path($category->icon_url));
        }
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully!');
    }

    // --- PRODUCTS ---
    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric',
            'sale_price' => 'nullable|numeric',
            'description' => 'required|string',
            'image_url' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $imageUrl = $request->image_url;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('products-Images'), $filename);
            $imageUrl = 'products-Images/' . $filename;
        }

        Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category_id' => $request->category_id,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'description' => $request->description,
            'image_url' => $imageUrl,
            'is_active' => true,
            'is_best_seller' => $request->has('is_best_seller'),
            'is_new' => $request->has('is_new'),
        ]);

        return back()->with('success', 'Product added successfully!');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric',
            'sale_price' => 'nullable|numeric',
            'description' => 'required|string',
            'image_url' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $data = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category_id' => $request->category_id,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'description' => $request->description,
            'image_url' => $request->image_url,
            'is_best_seller' => $request->has('is_best_seller'),
            'is_new' => $request->has('is_new'),
        ];

        if ($request->hasFile('image')) {
            // Delete old image if it was a local file
            if ($product->image_url && !str_starts_with($product->image_url, 'http') && File::exists(public_path($product->image_url))) {
                File::delete(public_path($product->image_url));
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('products-Images'), $filename);
            $data['image_url'] = 'products-Images/' . $filename;
        }

        $product->update($data);

        return back()->with('success', 'Product updated successfully!');
    }

    public function destroyProduct(Product $product)
    {
        if ($product->image_url && !str_starts_with($product->image_url, 'http') && File::exists(public_path($product->image_url))) {
            File::delete(public_path($product->image_url));
        }
        $product->delete();
        return back()->with('success', 'Product deleted successfully!');
    }

    // --- TAGS ---
    public function storeTag(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:tags,name']);
        Tag::create(['name' => $request->name, 'slug' => Str::slug($request->name)]);
        return back()->with('success', 'Tag created!');
    }

    public function updateTag(Request $request, Tag $tag)
    {
        $request->validate(['name' => 'required|string|max:255|unique:tags,name,' . $tag->id]);
        $tag->update(['name' => $request->name, 'slug' => Str::slug($request->name)]);
        return back()->with('success', 'Tag updated!');
    }

    public function destroyTag(Tag $tag)
    {
        $tag->delete();
        return back()->with('success', 'Tag deleted!');
    }

    // --- PROMOTIONS ---
    public function storePromotion(Request $request)
    {
        $request->validate([
            'label' => 'required|string',
            'title' => 'required|string',
            'description' => 'nullable|string',
            'url' => 'nullable|string',
        ]);

        Promotion::create($request->all());
        return back()->with('success', 'Promotion created!');
    }

    public function updatePromotion(Request $request, Promotion $promotion)
    {
        $request->validate([
            'label' => 'required|string',
            'title' => 'required|string',
            'description' => 'nullable|string',
            'url' => 'nullable|string',
        ]);

        $promotion->update($request->all());
        return back()->with('success', 'Promotion updated!');
    }

    public function destroyPromotion(Promotion $promotion)
    {
        $promotion->delete();
        return back()->with('success', 'Promotion deleted!');
    }

    // --- SLIDERS ---
    public function storeSlider(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'tag' => 'nullable|string|max:255',
            'link_url' => 'nullable|string|max:255',
            'image_url' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'order' => 'nullable|integer',
        ]);

        $imagePath = $request->image_url;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('products-Images'), $filename);
            $imagePath = 'products-Images/' . $filename;
        }

        Slider::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'tag' => $request->tag,
            'link_url' => $request->link_url,
            'image_path' => $imagePath,
            'order' => $request->order ?? 0,
            'is_active' => true,
        ]);

        return back()->with('success', 'Slider added successfully!');
    }

    public function updateSlider(Request $request, Slider $slider)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'tag' => 'nullable|string|max:255',
            'link_url' => 'nullable|string|max:255',
            'image_url' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'order' => 'nullable|integer',
        ]);

        $data = [
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'tag' => $request->tag,
            'link_url' => $request->link_url,
            'image_path' => $request->image_url,
            'order' => $request->order ?? 0,
            'is_active' => $request->has('is_active'),
        ];

        if ($request->hasFile('image')) {
            // Delete old image if it was a local file
            if ($slider->image_path && !str_starts_with($slider->image_path, 'http') && File::exists(public_path($slider->image_path))) {
                File::delete(public_path($slider->image_path));
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('products-Images'), $filename);
            $data['image_path'] = 'products-Images/' . $filename;
        }

        $slider->update($data);

        return back()->with('success', 'Slider updated successfully!');
    }

    public function destroySlider(Slider $slider)
    {
        if ($slider->image_path && !str_starts_with($slider->image_path, 'http') && File::exists(public_path($slider->image_path))) {
            File::delete(public_path($slider->image_path));
        }
        $slider->delete();
        return back()->with('success', 'Slider deleted successfully!');
    }

    public function getImages()
    {
        $files = glob(public_path('products-Images/*.*'));
        $images = array_map(function ($file) {
            return 'products-Images/' . basename($file);
        }, $files);

        return response()->json($images);
    }
}
