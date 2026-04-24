@extends('layouts.app')

@section('content')

<h3>Transaksi</h3>

<form action="/transaksi" method="POST">
    @csrf

    <div class="mb-3">
        <label>Customer</label>
        <select name="customer_id" class="form-control" required>
            <option value="">-- pilih customer --</option>
            @foreach($customers as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Pilih Produk</label>
        <select id="product-select" class="form-control">
            <option value="">-- pilih produk --</option>
            @foreach($products as $p)
            <option value="{{ $p->id }}"
                data-name="{{ $p->name }}"
                data-price="{{ $p->price }}"
                data-stock="{{ $p->stock }}">
                {{ $p->name }} (stok: {{ $p->stock }})
            </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Qty</label>
        <input type="number" id="qty" class="form-control" min="1">
    </div>

    <button type="button" class="btn btn-primary mb-3" onclick="addToCart()">
        Tambah ke Keranjang
    </button>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody id="cart-body"></tbody>
    </table>

    <h4 class="mb-3">
        Total: <span id="grand-total">0</span>
    </h4>

    <button type="submit" class="btn btn-success">
        Checkout
    </button>

</form>

@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>

<script>
    let cart = [];

    $(document).ready(function() {
        $('#product-select').select2();
    });

    function addToCart() {
        let selected = $('#product-select').find(':selected');

        let id = selected.val();
        let name = selected.data('name');
        let price = parseInt(selected.data('price'));
        let stock = parseInt(selected.data('stock'));
        let qty = parseInt($('#qty').val());

        if (!id || qty <= 0) {
            alert("Isi produk & qty");
            return;
        }

        if (qty > stock) {
            alert("Stok tidak cukup");
            return;
        }

        cart.push({
            id,
            name,
            price,
            qty
        });

        renderCart();
    }

    function renderCart() {
        let tbody = document.getElementById('cart-body');
        tbody.innerHTML = "";

        let total = 0;

        cart.forEach((item, index) => {

            let row = `
                <tr>
                    <td>
                        ${item.name}
                        <input type="hidden" name="products[${index}][id]" value="${item.id}">
                    </td>

                    <td>
                        ${item.qty}
                        <input type="hidden" name="products[${index}][qty]" value="${item.qty}">
                    </td>

                    <td>${item.price}</td>
                    <td>${item.price * item.qty}</td>

                    <td>
                        <button type="button" class="btn btn-danger btn-sm"
                            onclick="removeItem(${index})">
                            Hapus
                        </button>
                    </td>
                </tr>
            `;

            tbody.innerHTML += row;
            total += item.price * item.qty;
        });

        document.getElementById('grand-total').innerText = total;
    }

    function removeItem(index) {
        cart.splice(index, 1);
        renderCart();
    }
</script>

@endpush