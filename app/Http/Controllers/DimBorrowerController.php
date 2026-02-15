<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\DimBorrower;
use Illuminate\Http\Request;

class DimBorrowerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          try {

            $loanSnapshots = DimBorrower::all();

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
        //
    }

    /**
     * Display the specified resource.
     */
       public function show($id)
    {
        return response()->json(
            DimBorrower::findOrFail($id)
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DimBorrower $dimBorrower)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DimBorrower $dimBorrower)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DimBorrower $dimBorrower)
    {
        //
    }
}
