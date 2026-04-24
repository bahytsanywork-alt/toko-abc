@extends('layouts.app')

@section('content')

<h2 class="mb-4">Edit Customer</h2>

<form action="/customers/{{ $customer->id }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nama Customer</label>
        <input type="text" name="name"
            value="{{ old('name', $customer->name) }}"
            class="form-control @error('name') is-invalid @enderror">

        @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">No HP</label>
        <input type="text" name="phone"
            value="{{ old('phone', $customer->phone) }}"
            class="form-control @error('phone') is-invalid @enderror">

        @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="address"
            class="form-control @error('address') is-invalid @enderror"
            rows="3">{{ old('address', $customer->address) }}</textarea>

        @error('address')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-success">Update</button>
    <a href="/customers" class="btn btn-secondary">Kembali</a>

</form>

@endsection