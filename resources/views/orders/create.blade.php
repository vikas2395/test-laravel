@extends('layout')

@section('content')
<h2>Place Order</h2>
<form action="{{ route('orders.store') }}" method="POST">
    @csrf
    <div id="order-section">
        <div class="row g-2 order-item">
            <div class="col-md-4">
                <select name="products[0][product_id]" class="form-select product-select" required>
                    <option value="">-- Select Product --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-qty="{{ $product->quantity }}">
                            {{ $product->name }} (Stock: {{ $product->quantity }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="products[0][quantity]" class="form-control" placeholder="Qty" required>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-success add-row">+</button>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary mt-3">Place Order</button>
</form>

<script>
$(document).ready(function() {
    let index = 1;

    $(document).on('click', '.add-row', function() {
        let row = `
        <div class="row g-2 order-item mt-2">
            <div class="col-md-4">
                <select name="products[${index}][product_id]" class="form-select product-select" required>
                    <option value="">-- Select Product --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-qty="{{ $product->quantity }}">
                            {{ $product->name }} (Stock: {{ $product->quantity }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="products[${index}][quantity]" class="form-control" placeholder="Qty" required>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-row">-</button>
            </div>
        </div>`;
        $('#order-section').append(row);
        index++;
    });

    $(document).on('click', '.remove-row', function() {
        $(this).closest('.order-item').remove();
    });
});
</script>
@endsection
