@extends('layout')

@section('content')
<h2>All Orders</h2>
@foreach($orders as $order)
<div class="card mb-3">
    <div class="card-header">Order #{{ $order->id }}</div>
    <div class="card-body">
        <ul>
            @foreach($order->orderItems as $item)
            <li>{{ $item->product->name }} - Qty: {{ $item->quantity }} - Price: {{ $item->price }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endforeach
@endsection
