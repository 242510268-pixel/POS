@csrf

@if (!empty($produk->foto))
     <div class="mb-2">
        <label>Foto Saat Ini</label><br>
        <img src="{{ asset('storage/'. $produk->foto) }}"
             width="150"
             class="img-thumbnail">
     </div>
@endif

<div class="row">
    <div class="col">
        <div>
            <label>Gambar</label>
            <input type="file"
                 name="foto"
                 onchange="previewImage(this)"
                 class="from-control @error('foto') is-invalid @enderror">
@error('foto')
     <div class="invalid-feedback d-block">
        {{ $message }}
     </div>
@enderror
    </div>
</div>
<div class="col">
    <div class="mb-2">
        <label>Preview Foto</label><br>
        <img id="preview" class="img-thumbnail mt-2" style="display:none" width="150">
    </div>
</div>
</div>

<div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="name"
        class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $produk->nama ?? '') }}">
    @error('name')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email"
        class="form-control @error('email') is-invalid @enderror"
        value="{{ old('email', $user->email ?? '') }}">
    @error('email')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Password</label>
    <input type="password" name="password"
        class="form-control @error('password') is-invalid @enderror">
    @error('password')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Role</label>
    <select name="role_id" 
        class="form-select @error('role_id') is-invalid @enderror">
        <option value="">-- Pilih Role --</option>
         @foreach($roles as $role)
            <option value="{{ $role->id }}"
                @selected(old('role_id', $user->role_id ?? '') == $role->id)>
                {{ ucfirst($role->name) }}
            </option>
        @endforeach
    </select>

    @error('role_id')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<button class="btn btn-success">Simpan</button>
<a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>