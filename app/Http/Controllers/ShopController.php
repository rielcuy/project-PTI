<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Shoe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// Controller sisi PELANGGAN. Katalog publik; memesan & riwayat wajib login (guard "customer")
class ShopController extends Controller
{
    // Katalog sepatu (publik)
    public function index(Request $request)
    {
        $shoes = Shoe::with(['category', 'photos'])
            ->when($request->category, fn($q, $c) => $q->where('category_id', $c))
            ->when($request->q, function ($q, $keyword) {
                $q->where(function ($w) use ($keyword) {
                    $w->where('name', 'like', "%{$keyword}%")->orWhere('brand', 'like', "%{$keyword}%");
                });
            })
            ->orderBy('name')
            ->get();

        $categories = Category::orderBy('name')->get();

        return view('shop.index', compact('shoes', 'categories'));
    }

    // Form pesan
    public function create(Shoe $shoe)
    {
        $shoe->load(['category', 'photos']);
        $customer = Auth::guard('customer')->user();

        return view('shop.order', compact('shoe', 'customer'));
    }

    // Simpan pesanan atas nama customer yang login
    public function store(Request $request, Shoe $shoe)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $customer = Auth::guard('customer')->user();

        $order = DB::transaction(function () use ($data, $shoe, $customer) {
            $shoe = Shoe::lockForUpdate()->findOrFail($shoe->id);

            if ($shoe->stock < $data['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok tidak cukup (sisa {$shoe->stock}).",
                ]);
            }

            $shoe->decrement('stock', $data['quantity']);

            return Order::create([
                'user_id'     => null,
                'customer_id' => $customer->id,
                'shoe_id'     => $shoe->id,
                'quantity'    => $data['quantity'],
                'total_price' => $shoe->price * $data['quantity'],
                'status'      => 'pending',
                'order_date'  => today(),
            ]);
        });

        return redirect()->route('shop.orders')
            ->with('success', "Pesanan {$order->number} berhasil dibuat.");
    }

    // Riwayat pesanan milik customer yang login
    public function myOrders()
    {
        $orders = Order::with('shoe')
            ->where('customer_id', Auth::guard('customer')->id())
            ->latest()
            ->get();

        return view('shop.orders', compact('orders'));
    }
}
