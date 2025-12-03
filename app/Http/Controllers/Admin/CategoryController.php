<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\File; // To handle file delete/upload

class CategoryController extends Controller
{
    // Show all categories
    public function index()
    {
        $category = Category::all();
        return view('admin.category.index', compact('category'));
    }

    // Show add category form
    public function add()
    {
        return view('admin.category.add');
    }

    // Insert new category
    public function insert(Request $request)
    {
        $category = new Category();

        // Image upload logic
        if($request->hasFile('image'))
        {
            $file = $request->file('image');
            $ext = $file->getClientOriginalExtension();
            $filename = time().'.'.$ext;
            $file->move('assets/uploads/category/', $filename);
            $category->image = $filename;
        }

        $category->name = $request->input('name');
        $category->slug = $request->input('slug');
        $category->description = $request->input('description');
        $category->status = $request->input('status') == TRUE ? '1':'0';
        $category->popular = $request->input('popular') == TRUE ? '1':'0';
        $category->meta_title = $request->input('meta_title');
        $category->meta_keywords = $request->input('meta_keywords');
        $category->meta_desc = $request->input('meta_desc');

        $category->save();
        return redirect()->route('categories.index')->with('status', "Category Added Successfully");
    }

    // Show edit form with existing data
    public function edit($id)
    {
        $category = Category::find($id);
        return view('admin.category.edit', compact('category'));
    }

    // Update category logic
    public function update(Request $request, $id)
    {
        $category = Category::find($id);

        // Check if user is uploading a new image
        if($request->hasFile('image'))
        {
            // Delete old image if exists
            $path = 'assets/uploads/category/'.$category->image;
            if(File::exists($path))
            {
                File::delete($path);
            }

            // Upload new image
            $file = $request->file('image');
            $ext = $file->getClientOriginalExtension();
            $filename = time().'.'.$ext;
            $file->move('assets/uploads/category/', $filename);
            $category->image = $filename;
        }

        $category->name = $request->input('name');
        $category->slug = $request->input('slug');
        $category->description = $request->input('description');
        $category->status = $request->input('status') == TRUE ? '1':'0';
        $category->popular = $request->input('popular') == TRUE ? '1':'0';
        $category->meta_title = $request->input('meta_title');
        $category->meta_keywords = $request->input('meta_keywords');
        $category->meta_desc = $request->input('meta_desc');

        $category->update();
        return redirect()->route('categories.index')->with('status', "Category Updated Successfully");
    }

    // Delete category
    public function destroy($id)
    {
        $category = Category::find($id);

        // Delete image from folder first
        if($category->image)
        {
            $path = 'assets/uploads/category/'.$category->image;
            if(File::exists($path))
            {
                File::delete($path);
            }
        }

        $category->delete();
        return redirect()->route('categories.index')->with('status', "Category Deleted Successfully");
    }
}
