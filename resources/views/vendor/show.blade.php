@extends('layouts.app')

@section('content')
<section>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Order Details</h4>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li><strong>Customer:</strong> {{ $order->customer->fullname }}</li>
                    <li><strong>Description:</strong> {{ $order->description }}</li>
                    <li><strong>Date Received:</strong> {{ $order->recieved_on }}</li>
                    <li><strong>Amount Charged:</strong> {{ $order->amount_charged }}</li>
                    <li><strong>Amount Paid:</strong> {{ $order->amount_paid }}</li>
                    <li><strong>Balance:</strong> {{ $order->amount_charged - $order->amount_paid }}</li>
                </ul>
                <a href="{{ route('orders.index') }}" class="btn btn-primary">Back to Orders</a>
            </div>
        </div>
    </div>
</section>
@endsection
