<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    // 1. Show Product List
    public function index()
    {
        $products = Product::all();
        return view('admin.product.index', compact('products'));
    }

    // 2. Show Add Form (with Categories)
    public function add()
    {
        $category = Category::all(); // Get all categories for dropdown
        return view('admin.product.add', compact('category'));
    }

    // 3. Insert Product Logic
    public function insert(Request $request)
    {
        $product = new Product();

        // Image Upload
        if($request->hasFile('image'))
        {
            $file = $request->file('image');
            $ext = $file->getClientOriginalExtension();
            $filename = time().'.'.$ext;
            $file->move('assets/uploads/products/', $filename);
            $product->image = $filename;
        }

        $product->category_id = $request->input('category_id');
        $product->name = $request->input('name');
        $product->slug = $request->input('slug');
        $product->small_description = $request->input('small_description');
        $product->description = $request->input('description');
        $product->original_price = $request->input('original_price');
        $product->selling_price = $request->input('selling_price');
        $product->qty = $request->input('qty');
        $product->tax = $request->input('tax');
        $product->status = $request->input('status') == TRUE ? '1':'0';
        $product->trending = $request->input('trending') == TRUE ? '1':'0';
        $product->meta_title = $request->input('meta_title');
        $product->meta_keywords = $request->input('meta_keywords');
        $product->meta_description = $request->input('meta_description');

        $product->save();
        return redirect()->route('products.index')->with('status', "Product Added Successfully");
    }

    // 4. Show Edit Form
    public function edit($id)
    {
        $product = Product::find($id);
        $category = Category::all(); // Need categories for dropdown
        return view('admin.product.edit', compact('product', 'category'));
    }

    // 5. Update Product Logic
    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if($request->hasFile('image'))
        {
            $path = 'assets/uploads/products/'.$product->image;
            if(File::exists($path))
            {
                File::delete($path);
            }
            $file = $request->file('image');
            $ext = $file->getClientOriginalExtension();
            $filename = time().'.'.$ext;
            $file->move('assets/uploads/products/', $filename);
            $product->image = $filename;
        }

        $product->category_id = $request->input('category_id');
        $product->name = $request->input('name');
        $product->slug = $request->input('slug');
        $product->small_description = $request->input('small_description');
        $product->description = $request->input('description');
        $product->original_price = $request->input('original_price');
        $product->selling_price = $request->input('selling_price');
        $product->qty = $request->input('qty');
        $product->tax = $request->input('tax');
        $product->status = $request->input('status') == TRUE ? '1':'0';
        $product->trending = $request->input('trending') == TRUE ? '1':'0';
        $product->meta_title = $request->input('meta_title');
        $product->meta_keywords = $request->input('meta_keywords');
        $product->meta_description = $request->input('meta_description');

        $product->update();
        return redirect()->route('products.index')->with('status', "Product Updated Successfully");
    }

    // 6. Delete Product
    public function destroy($id)
    {
        $product = Product::find($id);
        if($product->image)
        {
            $path = 'assets/uploads/products/'.$product->image;
            if(File::exists($path))
            {
                File::delete($path);
            }
        }
        $product->delete();
        return redirect()->route('products.index')->with('status', "Product Deleted Successfully");
    }
}
