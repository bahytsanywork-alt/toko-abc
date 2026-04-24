@extends('layouts.app')

@section('content')

<h2 class="mb-4">Edit Produk</h2>

<form action="/products/{{ $product->id }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="name"
            value="{{ old('name', $product->name) }}"
            class="form-control @error('name') is-invalid @enderror">

        @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="price"
            value="{{ old('price', $product->price) }}"
            class="form-control @error('price') is-invalid @enderror">

        @error('price')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stock"
            value="{{ old('stock', $product->stock) }}"
            class="form-control @error('stock') is-invalid @enderror">

        @error('stock')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description"
            class="form-control"
            rows="3">{{ old('description', $product->description) }}</textarea>
    </div>

    <button type="submit" class="btn btn-success">Update</button>
    <a href="/products" class="btn btn-secondary">Kembali</a>

</form>

@endsection