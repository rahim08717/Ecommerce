<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    // 1. Display New Orders (Pending)
    public function index()
    {
        // Fetch orders where status is '0' (Pending)
        $orders = Order::where('status', '0')->orderBy('created_at', 'desc')->get();
        return view('admin.orders.index', compact('orders'));
    }

    // 2. View Order Details
    public function view($id)
    {
        $order = Order::where('id', $id)->first();
        return view('admin.orders.view', compact('order'));
    }

    // 3. Update Order Status
    public function updateorder(Request $request, $id)
    {
        $order = Order::find($id);
        $order->status = $request->input('order_status');
        $order->update();
        return redirect('orders')->with('status', "Order Status Updated Successfully");
    }

    // 4. Order History (Completed/Cancelled Orders)
    public function orderhistory()
    {
        // Fetch orders where status is NOT '0'
        $orders = Order::where('status', '!=', '0')->orderBy('created_at', 'desc')->get();
        return view('admin.orders.history', compact('orders'));
    }
}
