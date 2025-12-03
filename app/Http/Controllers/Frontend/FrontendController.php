<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;

class FrontendController extends Controller
{
    // 1. Home Page Logic
    public function index()
    {
        // 15 trending products nilam
        $featured_products = Product::where('trending', '1')->take(15)->get();

        // 15 popular categories nilam
        $trending_category = Category::where('popular', '1')->take(15)->get();

        return view('frontend.index', compact('featured_products', 'trending_category'));
    }

    // 2. All Categories Page Logic
    public function category()
    {
        // Shudhu active (status=0) category gulo nilam
        $category = Category::where('status', '0')->get();
        return view('frontend.category', compact('category'));
    }


    // 3. Show products of a specific category
    public function viewcategory($slug)
    {
        // Check if category exists using slug
        if(Category::where('slug', $slug)->exists())
        {
            $category = Category::where('slug', $slug)->first();
            // Fetch products related to this category
            $products = Product::where('category_id', $category->id)->where('status', '0')->get();

            return view('frontend.products.index', compact('category', 'products'));
        }
        else{
            return redirect('/')->with('status', "Slug does not exists");
        }
    }

    // 4. Show Product Details
    public function productview($cate_slug, $prod_slug)
    {
        // Check if category exists
        if(Category::where('slug', $cate_slug)->exists())
        {
            if(Product::where('slug', $prod_slug)->exists())
            {
                $products = Product::where('slug', $prod_slug)->first();
                return view('frontend.products.view', compact('products'));
            }
            else{
                return redirect('/')->with('status', "The link was broken");
            }
        }
        else{
            return redirect('/')->with('status', "No such category found");
        }
    }

    // 1. Show Tracking Search Page
    public function searchOrder()
    {
        return view('frontend.orders.search');
    }

    // 2. Handle Search Logic
    public function trackOrder(Request $request)
    {
        $search_input = $request->input('tracking_no'); // User input (Phone or Invoice)

        // Search by Tracking No OR Phone Number
        $order = Order::where('tracking_no', $search_input)
                        ->orWhere('phone', $search_input)
                        ->first();

        if($order)
        {
            return view('frontend.orders.view', compact('order'));
        }
        else
        {
            return redirect()->back()->with('status', "No order found with this Tracking No or Phone Number");
        }
    }
}
