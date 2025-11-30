<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customers;
use App\Models\Orders;
use App\Models\Products;

class ShopController extends Controller
{
    public function customers()
    {
        $customers = Customers::all();
        return view('shop.customers', compact('customers'));
    }

    public function orders()
    {
        $orders = Orders::with('customer')->get();
        return view('shop.orders', compact('orders'));
    }

    public function products()
    {
        $products = Products::all();
        return view('shop.products', compact('products'));
    }
}