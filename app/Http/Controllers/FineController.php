<?php

namespace App\Http\Controllers;

use App\Models\Fine;
use App\Models\Student;
use App\Models\Borrow; // Import Borrow model
use Illuminate\Http\Request;

class FineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fines = Fine::with(['borrow.student', 'borrow.book'])->latest()->get();
        return view('fines.index', compact('fines'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'amount' => 'required|numeric|min:0',
            'borrow_id' => 'nullable|exists:borrows,id', // Optional link to specific borrow
        ]);

        // If borrow_id is not provided, we might need a way to link it to a generic "fine"
        // But our schema requires a borrow_id.
        // So for now, we must select a borrow record (e.g., a lost book or late return).
        
        // However, to simplify "Manual Fine", maybe we just pick the latest borrow or require user to select?
        // Let's assume for now we are creating a fine for a specific Borrow transaction.
        
        Fine::create([
            'borrow_id' => $request->borrow_id,
            'amount' => $request->amount,
            'paid_status' => false,
        ]);

        return back()->with('success', 'Fine created successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Fine $fine)
    {
        // Toggle paid status
        $fine->update([
            'paid_status' => !$fine->paid_status
        ]);

        return back()->with('success', 'Fine status updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Fine $fine)
    {
        $fine->delete();
        return back()->with('success', 'Fine deleted.');
    }
}
