<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\categoryRequest;
use App\Models\categories;
use App\Models\products;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        $categories =categories::with(['products','imgall'])->get();
        return response()->json([
            'data' => $categories,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       try {
        $category = categories::create([
            'name' => $request->name,
            'stock'=>$request->stock,
            'slug' => $request->name,
            'description' => $request->description,
            'is_active' => $request->is_active,
        ]);
        $images=[];
         if ($request->hasFile('img1')) {
        $images[] = ['img_url' => $request->file('img1')->store('catagories_img','public')];
    }
    if ($request->hasFile('img2')) {
        $images[] = ['img_url' => $request->file('img2')->store('catagories_img','public')];
    }
    if (!empty($images)) {
        $category->imgall()->createMany($images);
    }
        return response()->json([
            'success' => true,
            'message' => 'Category created successfully.',
            'data' => $category,
        ], 201);
        } catch (Exception $error) {
            return response()->json([
                'massege'=>$error->getMessage(),
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
     public function show($productId)
    {
    $product = products::findOrFail($productId);

    $products = products::where('category_id', $product->category_id)
        ->where('id', '!=', $product->id)
        ->latest()
        ->take(4)
        ->get();

    return response()->json([
        'success' => true,
        'products' => $products,
    ]);
}

    

    /**
     * Update the specified resource in storage.
     */
        
       public function update(Request $request, categories $category)
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
            'stock' => ['nullable', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (isset($validated['name'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $category->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully.',
            'data' => $category->fresh(),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
     public function destroy(categories $category)
    {
        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully.',
        ]);
    }
}