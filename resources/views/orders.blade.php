@extends('layouts.app')

@push('page-css')
@endpush

@push('breadcrumb')
    <h3 class="content-header-title">Measurements</h3>
    <div class="row breadcrumbs-top">
        <div class="breadcrumb-wrapper col-12">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Measurement</a></li>
                <li class="breadcrumb-item active">All Customer Measurements</li>
            </ol>
        </div>
    </div>
@endpush

@push('breadcrumb-button')
    <x-buttons.primary :text="'Add Order'" :target="'#add-order'" />
@endpush

@section('content')

<style>
    /* Scroll container (no padding/margin) */
    .card-body.card-dashboard {
        max-height: 600px;
        overflow-y: auto;
        padding: 0;
        margin: 0;
    }

    /* Remove margin from table */
    .card-body.card-dashboard table {
        margin-bottom: 0;
    }

    /* Sticky table header */
    .table thead th {
        position: sticky;
        top: 0;
        background-color: #f8f9fa;
        z-index: 10;
        box-shadow: inset 0 -1px 0 rgba(0, 0, 0, 0.1);
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Orders List</h4>
            </div>
            <div class="card-content collapse show">
                <div class="card-body card-dashboard">
                    <table class="table table-striped table-bordered dataex-html5-export">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Description</th>
                                <th>Date Received</th>
                                <th>Amount Charged</th>
                                <th>Paid</th>
                                <th>Balance</th>
                                <th>Total Expense</th>
                                <th>Profit</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
@php
    use Illuminate\Support\Carbon;

    $groupedOrders = $orders->groupBy(function ($order) {
        return Carbon::parse($order->recieved_on)->startOfWeek()->format('Y-m-d');
    })->sortKeysDesc();

    $grandTotalCharged = $grandTotalPaid = $grandTotalExpenses = $grandTotalProfit = 0;
@endphp

@foreach ($groupedOrders as $weekStart => $weeklyOrders)
    @php
        $weekEnd = \Carbon\Carbon::parse($weekStart)->endOfWeek()->format('Y-m-d');
        $weekTotalCharged = $weekTotalPaid = $weekTotalExpenses = $weekTotalProfit = 0;
    @endphp

    <tr class="table-primary font-weight-bold">
        <td colspan="9">Week: {{ \Carbon\Carbon::parse($weekStart)->format('M d') }} - {{ \Carbon\Carbon::parse($weekEnd)->format('M d, Y') }}</td>
    </tr>

    @foreach ($weeklyOrders as $order)
        @continue(!$order || !is_object($order))

        @php
            $balance = $order->amount_charged - $order->amount_paid;
            $expenses = $order->customer->expense->sum('price') ?? 0;
            $profit = $order->amount_paid - $expenses;

            $weekTotalCharged += $order->amount_charged;
            $weekTotalPaid += $order->amount_paid;
            $weekTotalExpenses += $expenses;
            $weekTotalProfit += $profit;

            $grandTotalCharged += $order->amount_charged;
            $grandTotalPaid += $order->amount_paid;
            $grandTotalExpenses += $expenses;
            $grandTotalProfit += $profit;
        @endphp

        <tr data-toggle="collapse" data-target="#orderDetails-{{ $order->id }}" class="clickable">
            <td>{{ $order->customer->fullname ?? 'N/A' }}</td>
            <td>{{ $order->description }}</td>
            <td>{{ $order->recieved_on }}</td>
            <td>{{ number_format($order->amount_charged, 2) }}</td>
            <td>{{ number_format($order->amount_paid, 2) }}</td>
            <td>{{ number_format($balance, 2) }}</td>
            <td>{{ number_format($expenses, 2) }}</td>
            <td>{{ number_format($profit, 2) }}</td>
            <td>
                <a href="#" data-toggle="dropdown"><i class="material-icons">more_vert</i></a>
                <div class="dropdown-menu">
                    <a href="javascript:void(0)" class="dropdown-item editOrderBtn"
                        data-id="{{ $order->id }}"
                        data-customer="{{ $order->customer_id }}"
                        data-description="{{ $order->description }}"
                        data-recieved_on="{{ $order->recieved_on }}"
                        data-receiver="{{ $order->recieved_by }}"
                        data-amount_charged="{{ $order->amount_charged }}"
                        data-amount_paid="{{ $order->amount_paid }}"
                        data-collecting_on="{{ $order->collecting_on }}">
                        <i class="la la-edit"></i> Edit
                    </a>
                    <div class="dropdown-divider"></div>
                   <a href="javascript:void(0)" class="dropdown-item deletebtn" data-id="{{ $order->id }}">
                        <i class="la la-trash"></i> Delete
                    </a>


                </div>
            </td>
        </tr>

        <tr class="collapse" id="orderDetails-{{ $order->id }}">
            <td colspan="9">
                <div class="p-3 bg-light border rounded">
                    <h5 class="mb-2 font-weight-bold">Order Details:</h5>
                    <table class="table table-bordered table-sm">
                        <tbody>
                            <tr><th>Description:</th><td>{{ $order->description }}</td></tr>
                            <tr><th>Date Received:</th><td>{{ $order->recieved_on }}</td></tr>
                            <tr><th>Amount Charged:</th><td>{{ $order->amount_charged }}</td></tr>
                            <tr><th>Amount Paid:</th><td>{{ $order->amount_paid }}</td></tr>
                            <tr><th>Balance:</th><td>{{ $balance }}</td></tr>
                            <tr><th>Received By:</th><td>{{ $order->recieved_by ?? 'N/A' }}</td></tr>
                            <tr><th>Date To Collect:</th><td>{{ $order->collecting_on ?? 'N/A' }}</td></tr>
                            <tr><th>Expenses:</th>
                                <td>
                                    @if ($order->customer->expense->count())
                                        <a href="#" data-toggle="modal" data-target="#expensesModal"
                                           onclick="loadExpenses({{ $order->customer_id }})">View</a>
                                    @else
                                        No Expenses
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>
    @endforeach

    <tr class="table-secondary font-weight-bold">
        <td colspan="3">Weekly Total</td>
        <td>{{ number_format($weekTotalCharged, 2) }}</td>
        <td>{{ number_format($weekTotalPaid, 2) }}</td>
        <td>{{ number_format($weekTotalCharged - $weekTotalPaid, 2) }}</td>
        <td>{{ number_format($weekTotalExpenses, 2) }}</td>
        <td>{{ number_format($weekTotalProfit, 2) }}</td>
        <td></td>
    </tr>
@endforeach

<tr class="table-success font-weight-bold">
    <td colspan="3">Grand Total</td>
    <td>{{ number_format($grandTotalCharged, 2) }}</td>
    <td>{{ number_format($grandTotalPaid, 2) }}</td>
    <td>{{ number_format($grandTotalCharged - $grandTotalPaid, 2) }}</td>
    <td>{{ number_format($grandTotalExpenses, 2) }}</td>
    <td>{{ number_format($grandTotalProfit, 2) }}</td>
    <td></td>
</tr>
</tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</section>

    <!-- Modal to show expenses -->
    <div class="modal fade" id="expensesModal" tabindex="-1" aria-labelledby="expensesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="expensesModalLabel">Customer Expenses</h5>
                    <button type="button" class="btn btn-accent-1" data-dismiss="modal" aria-label="Close"> <i
                            class="ft ft-x"></i> </button>
                </div>
                <div class="modal-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Purchase Date</th>
                                <th>Price</th>
                            </tr>
                        </thead>
                        <tbody id="expensesList">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>



    <!-- add orders modal starts here -->
    <div class="modal fade text-left" id="add-order" tabindex="-1" role="dialog" aria-labelledby="AddCustomer"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <label class="modal-title text-text-bold-600" id="myModalLabel33">Add Order</label>
                    <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="post" action="{{ route('orders') }}">
                    @csrf
                    <div class="modal-body">
                        <label>Select Customer: </label>
                        <div class="form-group">
                            <select name="customer" title="select customer" class="select2 form-control">
                                <optgroup>
                                    @if (!empty($customers->count()))
                                        @foreach ($customers as $customer)
                                            <option value="{{ $customer->id }}">{{ $customer->fullname }}</option>
                                        @endforeach
                                    @endif
                                </optgroup>
                            </select>
                        </div>

                        <label>Description: </label>
                        <div class="form-group">
                            <textarea class="form-control" placeholder="enter description here" name="description"></textarea>
                        </div>

                        <label>Date Received: </label>
                        <div class="form-group">
                            <input type="date" name="recieved_on" class="form-control">
                        </div>

                        <label>Received By: </label>
                        <div class="form-group">
                            <input type="text" placeholder="Enter receiver name" name="receiver"
                                class="form-control">
                        </div>

                        <label>Amount: </label>
                        <div class="form-group">
                            <input type="text" placeholder="Enter amount charged" name="amount_charged"
                                class="form-control">
                        </div>

                        <label>Paid: </label>
                        <div class="form-group">
                            <input type="text" name="amount_paid" class="form-control"
                                placeholder="Enter amount paid">
                        </div>


                        <label>Date To Collect: </label>
                        <div class="form-group">
                            <input type="date" class="form-control" name="collecting_on">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="reset" class="btn btn-outline-secondary btn-lg" data-dismiss="modal"
                            value="close">
                        <button class="btn btn-outline-primary btn-lg" type="submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- add order modal ends here -->


    <!-- Edit Order Modal -->
<div class="modal fade text-left" id="edit-order" tabindex="-1">
    <div class="modal-dialog" role="document">
        <form method="POST" action="{{ route('order.update') }}">
            @csrf
            <input type="hidden" name="id" id="edit-order-id">
            <div class="modal-content">
                <div class="modal-header">
                    <label class="modal-title">Edit Order</label>
                    <button type="button" class="close text-dark" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <label>Select Customer:</label>
                    <select name="customer" id="edit-customer" class="select2 form-control">
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->fullname }}</option>
                        @endforeach
                    </select>

                    <label>Description:</label>
                    <textarea class="form-control" name="description" id="edit-description"></textarea>

                    <label>Date Received:</label>
                    <input type="date" name="recieved_on" id="edit-recieved_on" class="form-control">

                    <label>Received By:</label>
                    <input type="text" name="receiver" id="edit-receiver" class="form-control">

                    <label>Amount Charged:</label>
                    <input type="number" name="amount_charged" id="edit-amount_charged" class="form-control">

                    <label>Amount Paid:</label>
                    <input type="number" name="amount_paid" id="edit-amount_paid" class="form-control">

                    <label>Date To Collect:</label>
                    <input type="date" name="collecting_on" id="edit-collecting_on" class="form-control">
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
                    <button class="btn btn-outline-primary" type="submit">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>

            <form id="deleteOrderForm" method="POST" action="{{ route('order.destroy') }}" style="display: none;">
                @csrf
                @method('DELETE')
                <input type="hidden" name="id" id="delete-order-id">
            </form>

@endsection


@push('page-js')
<script>
    function loadExpenses(customerId) {
        var expenses = @json($orders);
        var expensesList = '';
        expenses.forEach(function(order) {
            if (order.customer_id === customerId && order.customer.expense) {
                order.customer.expense.forEach(function(expense) {
                    expensesList += `
                        <tr>
                            <td>${expense.expense_category?.name ?? ''}</td>
                            <td>${expense.description}</td>
                            <td>${expense.purchase_date}</td>
                            <td>${expense.price}</td>
                        </tr>
                    `;
                });
            }
        });
        document.getElementById('expensesList').innerHTML = expensesList;
    }

    $(document).on('click', '.editOrderBtn', function () {
        $('#edit-order-id').val($(this).data('id'));
        $('#edit-customer').val($(this).data('customer')).trigger('change');
        $('#edit-description').val($(this).data('description'));
        $('#edit-recieved_on').val($(this).data('recieved_on'));
        $('#edit-receiver').val($(this).data('receiver'));
        $('#edit-amount_charged').val($(this).data('amount_charged'));
        $('#edit-amount_paid').val($(this).data('amount_paid'));
        $('#edit-collecting_on').val($(this).data('collecting_on'));
        $('#edit-order').modal('show');
    });

   $(document).on('click', '.deletebtn', function () {
        const orderId = $(this).data('id');

        if (!orderId) {
            alert('No order ID provided.');
            return;
        }

        if (confirm('Are you sure you want to delete this order?')) {
            $('#delete-order-id').val(orderId);
            $('#deleteOrderForm').submit();
        }
    });
</script>
@endpush
