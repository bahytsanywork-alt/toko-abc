@extends('layouts.app')

@section('content')

<h2 class="mb-3">Data Produk</h2>

<a href="/products/create" class="btn btn-primary mb-3">Tambah Produk</a>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<table id="productTable" class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($products as $p)
        <tr>
            <td>{{ $p->name }}</td>
            <td>{{ $p->price }}</td>
            <td>{{ $p->stock }}</td>
            <td>
                <a href="/products/{{ $p->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

                <form action="/products/{{ $p->id }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#productTable').DataTable({
            pageLength: 5
        });
    });
</script>
@endpush