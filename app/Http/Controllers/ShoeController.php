<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Shoe;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ShoeController extends Controller
{
    public function index()
    {
        $shoes = Shoe::with('category')->latest()->get();

        return view('shoes.index', compact('shoes'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('shoes.create', compact('categories'));
    }

    public function store(Request $request)
    {
        Shoe::create($this->validated($request));

        return redirect()->route('shoes.index')->with('success', 'Data sepatu berhasil ditambahkan.');
    }

    public function edit(Shoe $shoe)
    {
        $categories = Category::orderBy('name')->get();

        return view('shoes.edit', compact('shoe', 'categories'));
    }

    public function update(Request $request, Shoe $shoe)
    {
        $shoe->update($this->validated($request));

        return redirect()->route('shoes.index')->with('success', 'Data sepatu berhasil diperbarui.');
    }

    public function destroy(Shoe $shoe)
    {
        try {
            $shoe->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Sepatu tidak bisa dihapus karena sudah dipakai di data order.');
        }

        return redirect()->route('shoes.index')->with('success', 'Data sepatu berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name'        => ['required', 'string', 'max:255'],
            'brand'       => ['required', 'string', 'max:255'],
            'size'        => ['required', 'integer', 'min:1', 'max:60'],
            'price'       => ['required', 'numeric', 'min:0'],
            'stock'       => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);
    }
}
