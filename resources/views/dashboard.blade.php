@extends('layouts.app')

@section('content')

<h2 class="mb-4">Dashboard POS</h2>

<div class="row mb-4">

    <div class="col-md-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h6>Produk</h6>
                <h3>{{ $totalProduct }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h6>Customer</h6>
                <h3>{{ $totalCustomer }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h6>Transaksi</h6>
                <h3>{{ $totalTransaction }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h6>Pendapatan</h6>
                <h3>
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </h3>
            </div>
        </div>
    </div>

</div>

<div class="row">

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header">🔥 Produk Terlaris</div>
            <div class="card-body">

                @foreach($topProducts as $p)
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span>{{ $p->name }}</span>
                    <strong>{{ $p->total }}</strong>
                </div>
                @endforeach

            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header">💰 Transaksi Terakhir</div>
            <div class="card-body">

                @foreach($latestTransactions as $t)
                <div class="border-bottom py-2">
                    <div class="d-flex justify-content-between">
                        <span>{{ $t->customer->name }}</span>
                        <small>{{ $t->created_at }}</small>
                    </div>
                    <strong>
                        Rp {{ number_format($t->total_price, 0, ',', '.') }}
                    </strong>
                </div>
                @endforeach

            </div>
        </div>
    </div>

</div>

<div class="card mt-4 shadow-sm">
    <div class="card-header">📊 Grafik Produk Terjual</div>
    <div class="card-body">
        <canvas id="productChart"></canvas>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const labels = {
            !!json_encode($topProducts - > pluck('name')) !!
        };
        const data = {
            !!json_encode($topProducts - > pluck('total')) !!
        };

        new Chart(document.getElementById('productChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Terjual',
                    data: data,
                    backgroundColor: '#0d6efd'
                }]
            }
        });

    });
</script>
@endpush