@extends('layouts.app')

@section('content')

<h2 class="mb-3">Data Customer</h2>

<a href="/customers/create" class="btn btn-primary mb-3">Tambah Customer</a>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<table id="customerTable" class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th>
            <th>No HP</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($customers as $c)
        <tr>
            <td>{{ $c->name }}</td>
            <td>{{ $c->phone ?? '-' }}</td>
            <td>
                <a href="/customers/{{ $c->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

                <form action="/customers/{{ $c->id }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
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
        $('#customerTable').DataTable({
            pageLength: 5
        });
    });
</script>
@endpush