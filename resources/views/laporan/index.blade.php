@extends('layouts.app')

@section('content')

<h2 class="mb-3">Laporan Penjualan</h2>

<form method="GET" class="mb-3">

    <input type="date" name="start_date">
    <input type="date" name="end_date">

    <button class="btn btn-primary btn-sm" type="submit">Filter</button>

    <button class="btn btn-secondary btn-sm" type="submit" name="filter" value="today">Hari Ini</button>
    <button class="btn btn-secondary btn-sm" type="submit" name="filter" value="week">Minggu Ini</button>
    <button class="btn btn-secondary btn-sm" type="submit" name="filter" value="month">Bulan Ini</button>

</form>

<div class="mb-4">

    <h5>Transaksi</h5>

    <div class="table-responsive">
        <table id="transactionTable" class="table table-bordered">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>
                @foreach($transactions as $t)
                <tr>
                    <td>{{ $t->transaction_date }}</td>
                    <td>{{ $t->customer->name }}</td>
                    <td>{{ $t->total_price }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

<h4>Produk Terlaris</h4>

<table class="table table-bordered mb-4">
    <thead>
        <tr>
            <th>Produk</th>
            <th>Total Terjual</th>
        </tr>
    </thead>

    <tbody>
        @foreach($topProducts as $p)
        <tr>
            <td>{{ $p->name }}</td>
            <td>{{ $p->total_qty }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<h4>Customer Teraktif</h4>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Customer</th>
            <th>Total Transaksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($topCustomers as $c)
        <tr>
            <td>{{ $c->name }}</td>
            <td>{{ $c->total_transaksi }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#transactionTable').DataTable({
            pageLength: 5
        });
    });
</script>
@endpush