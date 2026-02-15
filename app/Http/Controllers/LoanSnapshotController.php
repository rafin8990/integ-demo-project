<?php

namespace App\Http\Controllers;

use App\Models\LoanSnapshot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;
class LoanSnapshotController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {

            $loanSnapshots = LoanSnapshot::all();

            return response()->json([
                'success' => true,
                'message' => 'Data Retrieved Successfully',
                'data' => $loanSnapshots
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Could not fetch loan snapshots.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $data = $request->validate([
            'snapshot_date' => 'required|date',
            'loan_id' => 'required|string',
            'borrower_id' => 'required|string',

            'sector' => 'nullable|string',
            'borrower_type' => 'nullable|string',

            'sanctioned_amount' => 'nullable|numeric',
            'outstanding_principal' => 'nullable|numeric',
            'emi_amount' => 'nullable|numeric',

            'days_past_due' => 'nullable|integer',
            'max_dpd_12m' => 'nullable|integer',
            'num_missed_payments_6m' => 'nullable|integer',

            'repayment_ratio' => 'nullable|numeric',
            'utilization_ratio' => 'nullable|numeric',

            'restructuring_flag' => 'nullable|boolean',
            'writeoff_flag' => 'nullable|boolean',

            'default_class' => 'nullable|string',
        ]);

        $snapshot = LoanSnapshot::create($data);

        return response()->json([
            'message' => 'Loan snapshot saved successfully',
            'data' => $snapshot
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return response()->json(
            LoanSnapshot::findOrFail($id)
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LoanSnapshot $loanSnapshot)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LoanSnapshot $loanSnapshot)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LoanSnapshot $loanSnapshot)
    {
        //
    }
}
