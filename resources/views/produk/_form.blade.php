@csrf

{{-- FOTO LAMA --}}
@if (!empty($produk->foto))
    <div class="mb-3">
        <label>Foto Saat Ini</label><br>
        <img src="{{ asset('storage/' . $produk->foto) }}"
             width="150"
             class="img-thumbnail">
    </div>
@endif

{{-- UPLOAD FOTO --}}
<div class="row mb-3">

    <div class="col-md-6">
        <label>Gambar</label>
        <input type="file"
               name="foto"
               onchange="previewImage(this)"
               class="form-control @error('foto') is-invalid @enderror">

        @error('foto')
            <div class="invalid-feedback d-block">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="col-md-6">
        <label>Preview Foto</label><br>
        <img id="preview"
             class="img-thumbnail mt-2"
             style="display:none"
             width="150">
    </div>

</div>

{{-- NAMA --}}
<div class="mb-3">
    <label>Nama Produk</label>
    <input type="text"
           name="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $produk->nama ?? '') }}">

    @error('name')
        <div class="invalid-feedback d-block">
            {{ $message }}
        </div>
    @enderror
</div>

{{-- HARGA BELI --}}
<div class="mb-3">
    <label>Harga Beli</label>
    <input type="number"
           name="purchase_price"
           class="form-control @error('purchase_price') is-invalid @enderror"
           value="{{ old('purchase_price', $produk->harga_beli ?? '') }}">

    @error('purchase_price')
        <div class="invalid-feedback d-block">
            {{ $message }}
        </div>
    @enderror
</div>

{{-- HARGA JUAL --}}
<div class="mb-3">
    <label>Harga Jual</label>
    <input type="number"
           name="selling_price"
           class="form-control @error('selling_price') is-invalid @enderror"
           value="{{ old('selling_price', $produk->harga_jual ?? '') }}">

    @error('selling_price')
        <div class="invalid-feedback d-block">
            {{ $message }}
        </div>
    @enderror
</div>

{{-- STOCK --}}
<div class="mb-3">
    <label>Stock</label>
    <input type="number"
           name="stock"
           class="form-control @error('stock') is-invalid @enderror"
           value="{{ old('stock', $produk->stock ?? '') }}">

    @error('stock')
        <div class="invalid-feedback d-block">
            {{ $message }}
        </div>
    @enderror
</div>

{{-- TOMBOL --}}
<div class="d-flex gap-2 mt-3">
    <button type="submit" class="btn btn-success">
        Simpan
    </button>

    <a href="{{ route('admin.produk.index') }}"
       class="btn btn-secondary">
        Kembali
    </a>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('preview');
    const file = input.files[0];

    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    }
}
</script>