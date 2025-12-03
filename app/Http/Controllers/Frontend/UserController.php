<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf; // PDF Facade Import

class UserController extends Controller
{
    // 1. Show Order Details (Success Page)
    public function viewOrder($id)
    {
        $order = Order::where('id', $id)->where('user_id', Auth::id())->first();

        if($order){
            return view('frontend.orders.order-success', compact('order'));
        }
        return redirect()->back()->with('status', 'No Order Found');
    }

    // 2. Download Invoice PDF
    public function downloadInvoice($id)
    {
        $order = Order::with('orderItems')->where('id', $id)->where('user_id', Auth::id())->first();

        if($order){
            $data = ['order' => $order];

            // Generate PDF from Blade View
            $pdf = Pdf::loadView('frontend.invoice.generate-invoice', $data);
            return $pdf->download('invoice-'.$order->id.'.pdf');
        }
        return redirect()->back()->with('status', 'No Order Found');
    }
}
