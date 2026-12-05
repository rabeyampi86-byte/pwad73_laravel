<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        return view('backend.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cats = Category::all();
        return view('backend.products.create', compact('cats'));
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $product = new Product();
    $request->validate([
        'name' => 'required|max:50|min:5',
        'category' => 'required',
        'details' => 'required|max:300|min:5',
        'price' => 'required|numeric|gt:0',
        'quantity' => 'required|integer|gt:0',
        'photo' => 'image|mimes:jpg,png|max:2048'
    ]);

    if($request->file('photo') ==""){
        $photoName = 'nophoto.jpg';
    } else {
        $photoName = 'PR' . time().'.'.$request->photo->extension();
        //Upload photo
        $request->file('photo')->move(public_path('backend/product_featured_photos'), $photoName);
    }

        
        //Data insert
        $product->name = $request->name;
        $product->description = $request->details;
        $product->price = $request->price;
        $product->quantity = $request->quantity;
        $product->category_id = $request->category;
        $product->featured_photo = 'backend/product_featured_photos/' . $photoName;
        //dd($request->file('photo'));
    $product->save();
    return redirect('/products')->with('success', 'New product added successfully');
}



    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('backend.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
{
    return view('backend.products.edit', compact('product'));
}

    /**
     * Update the specified resource in storage.
     */
   
public function update(Request $request, Product $product)
{
    $request->validate([
        'name' => 'required|max:50|min:5',
        'details' => 'required|max:300|min:5',
        'price' => 'required|numeric|gt:0',
        'quantity' => 'required|integer|gt:0',
        'photo' => 'nullable|image|mimes:jpg,png|max:2048'
    ]);

    $data = [
        'name' => $request->name,
        'description' => $request->details,
        'price' => $request->price,
        'quantity' => $request->quantity,
    ];

    if ($request->hasFile('photo')) {

        // Delete old photo
        if ($product->featured_photo &&
            file_exists(public_path($product->featured_photo))) {
            unlink(public_path($product->featured_photo));
        }

        // Upload new photo
        $photoName = 'PR' . time() . '.' .
                     $request->file('photo')->extension();

        $request->file('photo')->move(
            public_path('backend/product_featured_photos'),
            $photoName
        );

        $data['featured_photo'] =
            'backend/product_featured_photos/' . $photoName;
    }

    $product->update($data);

    return redirect('/products')
        ->with('success', 'Product update successfully');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //dd($product);
        $product->delete();
        return redirect('/products')->with('success', 'Product delete successfully');
    }
}
