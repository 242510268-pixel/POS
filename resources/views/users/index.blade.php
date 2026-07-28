@extends('layouts.app')

@section('title', 'Users')

@section('content')

@include('layouts.navbar')

<h1>Halaman Users</h1>

<a href="{{ route('admin.users.create') }}" class="btn btn-primary mb-3">
    Create
</a>

<form action="{{ route('admin.users.index') }}" method="GET" class="mb-3">
    <div class="input-group">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            class="form-control"
            placeholder="Search nama user"
        >

        <button class="btn btn-outline-secondary" type="submit">
            Search
        </button>
    </div>
</form>

<table class="table">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">User</th>
            <th scope="col">Foto</th>
            <th scope="col">Nama</th>
            <th scope="col">Harga Beli</th>
            <th scope="col">Harga Jual</th>
            <th scope="col">Stok</th>
            <th scope="col">Aksi</th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <th scope="row">1</th>
            <td>bintang</td>
            <td>indomie_goreng.jpg</td>
            <td>indomie goreng</td>
            <td>Rp. 3.000</td>
            <td>Rp. 3.500</td>
            <td>20</td>

            <td>
                <a href="{{ route('admin.users.edit', 1) }}" class="btn btn-warning">
                    Edit
                </a>

                ||

                <form
                    action="{{ route('admin.users.destroy', 1) }}"
                    method="POST"
                    class="d-inline"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="btn btn-danger"
                        onclick="return confirm('Apakah anda yakin akan menghapus user ini?')"
                    >
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
    </tbody>
</table>

@endsection