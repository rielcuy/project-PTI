@csrf
    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="name" value="{{ old('name', $customer->name ?? '') }}"
               placeholder="Nama lengkap"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email', $customer->email ?? '') }}"
               placeholder="nama@email.com"
               class="form-control @error('email') is-invalid @enderror" required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">No. Telepon</label>
        <input type="text" name="phone" value="{{ old('phone', $customer->phone ?? '') }}"
               placeholder="08xxxxxxxxxx"
               class="form-control @error('phone') is-invalid @enderror" required>
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="address" rows="3" placeholder="Alamat lengkap"
                  class="form-control @error('address') is-invalid @enderror">{{ old('address', $customer->address ?? '') }}</textarea>
        @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-dark">Simpan</button>
    <a href="{{ route('customers.index') }}" class="btn btn-secondary">Batal</a>
</div>
