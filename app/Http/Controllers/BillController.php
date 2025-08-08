<?php

namespace App\Http\Controllers;

use App\Models\Bill; 
use Illuminate\Http\Request;

class BillController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bills = Bill::latest()->paginate(10);
        return view('bills.index', compact($bills));
    }   

    /**
     * Show the form for creating a ne          w resource.
     */
    public function create()
    {
        return view('bills.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'bill_number' => 'required|unique:bills|max:255', 
            'bill_date' => 'required|date',
            'customer_name' => 'required|max:255',
            'customer_email' => 'nullable|email|max:255', 
            'total_amount' => 'required|numeric|min:0', 
            'items_description' => 'nullable|string', 
            'status' => 'required|in:pending,paid,cancelled', 
        ]);

        Bill::create($request->all());

        return redirect()->route('bills.index')
                         ->with('success', 'Bill created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Bill $bill) 
    {
        return view('bills.show', compact('bill'));
    }

    // /**
    //  * Show the form for editing the specified resource.
    //  */
    public function edit(Bill $bill) 
    {
        return view('bills.edit', compact('bill'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Bill $bill) // Route model binding
    {
        $request->validate([
            'bill_number' => 'required|max:255|unique:bills,bill_number,' . $bill->id, 
            'bill_date' => 'required|date',
            'customer_name' => 'required|max:255',
            'customer_email' => 'nullable|email|max:255',
            'total_amount' => 'required|numeric|min:0',
            'items_description' => 'nullable|string',
            'status' => 'required|in:pending,paid,cancelled',
        ]);

        $bill->update($request->all());

        return redirect()->route('bills.index')
                         ->with('success', 'Bill updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bill $bill) 
    {
        $bill->delete();
        
        return redirect()->route('bills.index')
                         ->with('success', 'Bill deleted successfully!');
    }
}