@csrf
    <div class="mb-3">
        <label class="form-label">Nama Sepatu</label>
        <input type="text" name="name" value="{{ old('name', $shoe->name ?? '') }}"
               placeholder="Contoh: Air Max 90"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Brand</label>
        <input type="text" name="brand" value="{{ old('brand', $shoe->brand ?? '') }}"
               placeholder="Contoh: Nike"
               class="form-control @error('brand') is-invalid @enderror" required>
        @error('brand')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $shoe->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Ukuran</label>
        <input type="number" name="size" value="{{ old('size', $shoe->size ?? '') }}"
               placeholder="Contoh: 42"
               class="form-control @error('size') is-invalid @enderror" required>
        @error('size')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="price" step="0.01" value="{{ old('price', $shoe->price ?? '') }}"
               placeholder="Contoh: 850000"
               class="form-control @error('price') is-invalid @enderror" required>
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stock" value="{{ old('stock', $shoe->stock ?? '') }}"
               placeholder="Contoh: 10"
               class="form-control @error('stock') is-invalid @enderror" required>
        @error('stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" rows="3" placeholder="Deskripsi singkat sepatu"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $shoe->description ?? '') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-dark">Simpan</button>
    <a href="{{ route('shoes.index') }}" class="btn btn-secondary">Batal</a>
</div>
