@extends('layouts.app')

@section('content')

<h2 class="mb-4">Tambah Customer</h2>

<form action="/customers" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Customer</label>
        <input type="text" name="name"
            value="{{ old('name') }}"
            class="form-control @error('name') is-invalid @enderror">

        @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">No HP</label>
        <input type="text" name="phone"
            value="{{ old('phone') }}"
            class="form-control @error('phone') is-invalid @enderror">

        @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="address"
            class="form-control @error('address') is-invalid @enderror"
            rows="3">{{ old('address') }}</textarea>

        @error('address')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="/customers" class="btn btn-secondary">Kembali</a>

</form>

@endsection