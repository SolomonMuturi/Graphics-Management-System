@extends('layouts.app')

@push('page-css')
@endpush

@push('breadcrumb')
    <h3 class="content-header-title">Expenses</h3>
    <div class="row breadcrumbs-top">
        <div class="breadcrumb-wrapper col-12">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="javascript:void(0)">Expense</a></li>
                <li class="breadcrumb-item active">All Expenses</li>
            </ol>
        </div>
    </div>
@endpush

@push('breadcrumb-button')
    <x-buttons.primary class="mb-2 mb-md-0" :text="'Add Expense'" :target="'#add-expense'" />
@endpush

@section('content')
    <section id="html5">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Expenses List</h4>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                <li><a data-action="collapse"><i class="ft-minus"></i></a></li>
                                <li><a data-action="reload"><i class="ft-rotate-cw"></i></a></li>
                                <li><a data-action="expand"><i class="ft-maximize"></i></a></li>
                                <li><a data-action="close"><i class="ft-x"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-content collapse show">
                        <div class="card-body card-dashboard">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered dataex-html5-export">
                                    <thead>
                                        <tr>
                                            <th>Customer</th>
                                            <th>Category</th>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th>Description</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($expenses->count())
                                            @php
                                                $grouped = $expenses->groupBy('customer_id');
                                                $grandTotal = 0;
                                            @endphp

                                            @foreach ($grouped as $customerId => $customerExpenses)
                                                @php
                                                    $customer = $customerExpenses->first()->customer;
                                                    $customerTotal = 0;
                                                @endphp

                                                <tr>
                                                    <td colspan="6" class="bg-primary text-white font-weight-bold">
                                                        {{ $customer?->fullname ?? 'Unknown Customer' }}
                                                    </td>
                                                </tr>

                                                @foreach ($customerExpenses as $expense)
                                                    @php
                                                        $customerTotal += $expense->price;
                                                        $grandTotal += $expense->price;
                                                    @endphp
                                                    <tr>
                                                        <td></td>
                                                        <td>{{ $expense->expenseCategory->name ?? 'N/A' }}</td>
                                                        <td>{{ $expense->purchase_date }}</td>
                                                        <td>{{ number_format($expense->price, 2) }}</td>
                                                        <td>{{ $expense->description }}</td>
                                                        <td>
                                                            <a href="javascript:void(0)" class="float-md-right"
                                                                data-toggle="dropdown" aria-expanded="false"><i
                                                                    class="material-icons">more_vert</i></a>
                                                            <div class="dropdown-menu">
                                                                <a href="javascript:void(0)"
                                                                    data-date="{{ $expense->purchase_date }}"
                                                                    data-description="{{ $expense->description }}"
                                                                    data-price="{{ $expense->price }}"
                                                                    data-category="{{ $expense->expenseCategory->id }}"
                                                                    data-id="{{ $expense->id }}" class="dropdown-item editbtn">
                                                                    <i class="la la-edit"></i>Edit
                                                                </a>
                                                                <div class="dropdown-divider"></div>
                                                                <a data-id="{{ $expense->id }}" href="javascript:void(0)"
                                                                    data-toggle="modal"
                                                                    class="dropdown-item deletebtn">
                                                                    <i class="la la-trash"></i>Delete
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach

                                                <tr>
                                                    <td colspan="3" class="text-right font-weight-bold">Subtotal for {{ $customer?->fullname ?? 'Customer' }}:</td>
                                                    <td class="font-weight-bold">{{ number_format($customerTotal, 2) }}</td>
                                                    <td colspan="2"></td>
                                                </tr>

                                            @endforeach

                                            <tr class="bg-success text-white">
                                                <td colspan="3" class="text-right font-weight-bold">Grand Total:</td>
                                                <td class="font-weight-bold">{{ number_format($grandTotal, 2) }}</td>
                                                <td colspan="2"></td>
                                            </tr>

                                            <x-modals.delete :route="'expense.destroy'" :title="'Expense'" />

                                            <!-- Edit Expense Modal -->
                                            <div class="modal wobble text-left" id="edit-expense" tabindex="-1" role="dialog"
                                                aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <label class="modal-title text-text-bold-600">Edit Expense</label>
                                                            <button type="button" class="close text-dark" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <form method="post" action="{{ route('expenses') }}">
                                                            @csrf
                                                            @method('PUT')
                                                            <div class="modal-body">
                                                                <input type="hidden" id="edit_id" name="id">

                                                                <div class="form-group">
                                                                    <select name="category"
                                                                        class="select2 form-control edit_category w-100">
                                                                        @foreach ($categories as $category)
                                                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label for="customer">Customer</label>
                                                                    <select name="customer_id" class="select2 form-control w-100">
                                                                        <option selected disabled>Select</option>
                                                                        @foreach ($customers as $customer)
                                                                            <option value="{{ $customer->id }}">{{ $customer->fullname }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label for="description">Description</label>
                                                                    <textarea rows="3" class="form-control edit_description w-100" name="description" placeholder="expense description"></textarea>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label for="purchase_date">Date</label>
                                                                    <input type="date" class="form-control edit_date w-100" name="purchase_date">
                                                                </div>

                                                                <div class="form-group">
                                                                    <label>Amount</label>
                                                                    <div class="input-group mt-0">
                                                                        <div class="input-group-prepend">
                                                                            <span class="input-group-text">Ksh</span>
                                                                        </div>
                                                                        <input type="number" class="form-control edit_price w-100" placeholder="enter expense price" name="price">
                                                                        <div class="input-group-append">
                                                                            <span class="input-group-text">.00</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="reset" class="btn btn-outline-secondary btn-lg" data-dismiss="modal">Close</button>
                                                                <button type="submit" class="btn btn-outline-primary btn-lg">Submit</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <tr>
                                                <td colspan="6" class="text-center">No expenses found.</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div> <!-- table-responsive -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Add Expense Modal -->
    <div class="modal wobble text-left" id="add-expense" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <label class="modal-title text-text-bold-600">Add Expense</label>
                    <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="post" action="{{ route('expenses') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <select name="category" class="select2 form-control w-100">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="customer">Customer</label>
                            <select name="customer_id" class="select2 form-control w-100">
                                <option selected disabled>Select</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->fullname }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea rows="3" class="form-control w-100" name="description" placeholder="expense description"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="purchase_date">Date</label>
                            <input type="date" class="form-control w-100" name="purchase_date">
                        </div>

                        <div class="form-group">
                            <label>Amount</label>
                            <div class="input-group mt-0">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Ksh</span>
                                </div>
                                <input type="number" class="form-control w-100" name="price" placeholder="enter expense price">
                                <div class="input-group-append">
                                    <span class="input-group-text">.00</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="reset" class="btn btn-outline-secondary btn-lg" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-outline-primary btn-lg">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('page-js')
    <script>
        $(document).ready(function() {
            $('.editbtn').on('click', function() {
                $('#edit-expense').modal('show');
                $('#edit_id').val($(this).data('id'));
                $('.edit_category').val($(this).data('category')).trigger('change');
                $('.edit_date').val($(this).data('date'));
                $('.edit_description').val($(this).data('description'));
                $('.edit_price').val($(this).data('price'));
            });
        });
    </script>
@endpush
