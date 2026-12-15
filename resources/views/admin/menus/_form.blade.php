<div class="row g-4">
    <div class="col-lg-7">
        <div class="mb-3">
            <label for="nama_menu" class="form-label fw-semibold">Nama menu <span class="text-danger">*</span></label>
            <input id="nama_menu" name="nama_menu" type="text" value="{{ old('nama_menu', $menu->nama_menu ?? '') }}" class="form-control @error('nama_menu') is-invalid @enderror" maxlength="150" required>
            @error('nama_menu')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(old('kategori', $menu->kategori ?? '') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
                @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="harga" class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                <input id="harga" name="harga" type="number" value="{{ old('harga', $menu->harga ?? '') }}" class="form-control @error('harga') is-invalid @enderror" min="0" step="0.01" required>
                @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mt-3">
            <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="5" class="form-control @error('deskripsi') is-invalid @enderror" maxlength="2000" placeholder="Jelaskan bahan atau keistimewaan menu...">{{ old('deskripsi', $menu->deskripsi ?? '') }}</textarea>
            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="col-lg-5">
        <label for="gambar" class="form-label fw-semibold">Gambar menu</label>
        <input id="gambar" name="gambar" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="form-control @error('gambar') is-invalid @enderror" data-image-input>
        <div class="form-text">JPG, JPEG, atau PNG. Maksimal 2 MB. Gambar bersifat opsional.</div>
        @error('gambar')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        @if (!empty($menu))
            <img class="preview-image" src="{{ $menu->photoUrl() }}" alt="Gambar {{ $menu->nama_menu }}" data-image-preview>
        @else
            <img class="preview-image d-none" src="" alt="Pratinjau gambar" data-image-preview>
        @endif
    </div>
</div>

<div class="d-flex flex-wrap justify-content-end gap-2 mt-4 pt-3 border-top">
    <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary">Batal</a>
    <button type="submit" class="btn btn-dark">{{ $submitLabel }}</button>
</div>
