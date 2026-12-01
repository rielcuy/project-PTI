<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Shoe;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ShoeController extends Controller
{
    private const MAX_PHOTOS = 5;

    public function index()
    {
        $shoes = Shoe::with(['category', 'photos'])->latest()->get();

        return view('shoes.index', compact('shoes'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('shoes.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $shoe = Shoe::create(Arr::except($data, ['photos', 'delete_photos']));
        $this->savePhotos($shoe, $request);

        return redirect()->route('shoes.index')->with('success', 'Data sepatu berhasil ditambahkan.');
    }

    public function edit(Shoe $shoe)
    {
        $shoe->load('photos');
        $categories = Category::orderBy('name')->get();

        return view('shoes.edit', compact('shoe', 'categories'));
    }

    public function update(Request $request, Shoe $shoe)
    {
        $data = $this->validated($request);

        // foto yang dicentang "hapus" (hanya milik sepatu ini)
        $toDelete = $shoe->photos()->whereIn('id', $data['delete_photos'] ?? [])->get();
        $newCount = count($request->file('photos', []));
        $remaining = $shoe->photos()->count() - $toDelete->count();

        if ($remaining + $newCount > self::MAX_PHOTOS) {
            throw ValidationException::withMessages([
                'photos' => 'Maksimal ' . self::MAX_PHOTOS . ' foto per sepatu (saat ini tersisa ' . $remaining . ' foto).',
            ]);
        }

        $shoe->update(Arr::except($data, ['photos', 'delete_photos']));

        Storage::disk('public')->delete($toDelete->pluck('path')->all());
        $shoe->photos()->whereIn('id', $toDelete->pluck('id'))->delete();

        $this->savePhotos($shoe, $request);

        return redirect()->route('shoes.index')->with('success', 'Data sepatu berhasil diperbarui.');
    }

    public function destroy(Shoe $shoe)
    {
        $paths = $shoe->photos()->pluck('path')->all();

        try {
            $shoe->delete(); // baris shoe_photos ikut terhapus (cascade di DB)
        } catch (QueryException $e) {
            return back()->with('error', 'Sepatu tidak bisa dihapus karena sudah dipakai di data order.');
        }

        // file fisik baru dihapus setelah delete di DB berhasil
        Storage::disk('public')->delete($paths);

        return redirect()->route('shoes.index')->with('success', 'Data sepatu berhasil dihapus.');
    }

    private function savePhotos(Shoe $shoe, Request $request): void
    {
        foreach ($request->file('photos', []) as $file) {
            $shoe->photos()->create([
                'path' => $file->store('shoes', 'public'),
            ]);
        }
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'category_id'     => ['required', 'exists:categories,id'],
            'name'            => ['required', 'string', 'max:255'],
            'brand'           => ['required', 'string', 'max:255'],
            'size'            => ['required', 'integer', 'min:1', 'max:60'],
            'price'           => ['required', 'numeric', 'min:0'],
            'stock'           => ['required', 'integer', 'min:0'],
            'description'     => ['nullable', 'string'],
            'photos'          => ['nullable', 'array', 'max:' . self::MAX_PHOTOS],
            'photos.*'        => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // 2 MB
            'delete_photos'   => ['nullable', 'array'],
            'delete_photos.*' => ['integer'],
        ]);
    }
}
