<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use App\Models\Customer;
use Illuminate\Http\Request;

class OrdersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $title = "Orders";
        $orders = Orders::with('customer.expense.expenseCategory')->get();

        $customers = Customer::with('expense')->get();
        return view('orders', compact('title', 'customers', 'orders'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'customer' => 'required',
            'description' => 'max:200',
            'recieved_on' => 'required',
            'receiver' => 'string|max:100',
            'amount_charged' => 'required',
            'amount_paid' => 'required',
            'collecting_on' => 'required',
        ]);
        Orders::create([
            'customer_id' => $request->customer,
            'description' => $request->description,
            'recieved_on' => $request->recieved_on,
            'recieved_by' => $request->receiver,
            'amount_charged' => $request->amount_charged,
            'amount_paid' => $request->amount_paid,
            'collecting_on' => $request->collecting_on,
        ]);
        $notification = array(
            'message' => "Customer order has been added",
            'alert-type' => "success"
        );
        return back()->with($notification);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   public function update(Request $request)
{
    $this->validate($request, [
        'id' => 'nullable|exists:orders,id', // Not required now
        'customer' => 'required',
        'description' => 'nullable|string|max:200',
        'recieved_on' => 'required|date',
        'receiver' => 'nullable|string|max:100',
        'amount_charged' => 'required|numeric',
        'amount_paid' => 'required|numeric',
        'collecting_on' => 'required|date',
    ]);

    if ($request->filled('id')) {
        // Update existing order
        $order = Orders::find($request->id);
        $order->update([
            'customer_id' => $request->customer,
            'description' => $request->description,
            'recieved_on' => $request->recieved_on,
            'recieved_by' => $request->receiver,
            'amount_charged' => $request->amount_charged,
            'amount_paid' => $request->amount_paid,
            'collecting_on' => $request->collecting_on,
        ]);

        $message = 'Customer order updated successfully!';
    } else {
        // Create new order
        Orders::create([
            'customer_id' => $request->customer,
            'description' => $request->description,
            'recieved_on' => $request->recieved_on,
            'recieved_by' => $request->receiver,
            'amount_charged' => $request->amount_charged,
            'amount_paid' => $request->amount_paid,
            'collecting_on' => $request->collecting_on,
        ]);

        $message = 'New customer order created successfully!';
    }

    return back()->with([
        'message' => $message,
        'alert-type' => 'success',
    ]);
}



    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
     public function destroy(Request $request)
    {
        $order = Orders::findOrFail($request->id); // ✅ Now uses the correct class
        $order->delete();
    
        return redirect()->back()->with('success', 'Order deleted successfully.');
    }
}
