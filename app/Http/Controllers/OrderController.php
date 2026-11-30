<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Shoe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// Controller sisi ADMIN
class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['customer', 'shoe'])
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->get();

        $statuses = Order::STATUSES;

        return view('orders.index', compact('orders', 'statuses'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $shoes     = Shoe::orderBy('name')->get();
        $statuses  = Order::STATUSES;

        return view('orders.create', compact('customers', 'shoes', 'statuses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'shoe_id'     => ['required', 'exists:shoes,id'],
            'quantity'    => ['required', 'integer', 'min:1'],
            'status'      => ['required', 'in:' . implode(',', Order::STATUSES)],
            'order_date'  => ['required', 'date'],
        ]);

        DB::transaction(function () use ($data) {
            $shoe = Shoe::lockForUpdate()->findOrFail($data['shoe_id']);

            if ($shoe->stock < $data['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$shoe->name} tidak cukup (sisa {$shoe->stock}).",
                ]);
            }

            $shoe->decrement('stock', $data['quantity']);

            Order::create($data + [
                'user_id'     => auth()->id(),
                'total_price' => $shoe->price * $data['quantity'],
            ]);
        });

        return redirect()->route('orders.index')->with('success', 'Order berhasil ditambahkan.');
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'shoe.category', 'user']);

        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $order->load(['customer', 'shoe']);
        $statuses = Order::STATUSES;

        return view('orders.edit', compact('order', 'statuses'));
    }

    // Admin hanya mengubah status & tanggal. Customer/sepatu/jumlah dikunci
    // supaya stok dan total harga tidak jadi tidak sinkron.
    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status'     => ['required', 'in:' . implode(',', Order::STATUSES)],
            'order_date' => ['required', 'date'],
        ]);

        $order->update($data + ['user_id' => auth()->id() ?? $order->user_id]);

        return redirect()->route('orders.index')->with('success', 'Order berhasil diperbarui.');
    }

    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            // kembalikan stok
            Shoe::whereKey($order->shoe_id)->increment('stock', $order->quantity);
            $order->delete();
        });

        return redirect()->route('orders.index')->with('success', 'Order dihapus dan stok dikembalikan.');
    }
}
