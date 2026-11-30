<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Shoe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// Controller sisi PELANGGAN (publik, tanpa login)
class ShopController extends Controller
{
    // Katalog sepatu
    public function index(Request $request)
    {
        $shoes = Shoe::with('category')
            ->when($request->category, fn ($q, $c) => $q->where('category_id', $c))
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
        $shoe->load('category');

        return view('shop.order', compact('shoe'));
    }

    // Simpan pesanan
    public function store(Request $request, Shoe $shoe)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255'],
            'phone'    => ['required', 'string', 'max:30'],
            'address'  => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $order = DB::transaction(function () use ($data, $shoe) {
            $shoe = Shoe::lockForUpdate()->findOrFail($shoe->id);

            if ($shoe->stock < $data['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok tidak cukup (sisa {$shoe->stock}).",
                ]);
            }

            // Customer lama (email sama) tidak ditimpa datanya
            $customer = Customer::firstOrCreate(
                ['email' => $data['email']],
                ['name' => $data['name'], 'phone' => $data['phone'], 'address' => $data['address']]
            );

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

        return redirect()->route('shop.index')
            ->with('success', "Pesanan {$order->number} berhasil dibuat. Simpan nomor ini, lalu cek statusnya di menu Lacak Pesanan.");
    }

    // Lacak pesanan: wajib cocok email DAN telepon
    public function track(Request $request)
    {
        $orders = null;

        if ($request->filled('email') || $request->filled('phone')) {
            $request->validate([
                'email' => ['required', 'email'],
                'phone' => ['required', 'string'],
            ]);

            $customer = Customer::where('email', $request->email)
                ->where('phone', $request->phone)
                ->first();

            $orders = $customer
                ? Order::with('shoe')->where('customer_id', $customer->id)->latest()->get()
                : collect();
        }

        return view('shop.track', compact('orders'));
    }
}
