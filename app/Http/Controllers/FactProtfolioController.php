<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Models\FactProtfolio;

class FactProtfolioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {

            $loanSnapshots = FactProtfolio::all();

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
            FactProtfolio::findOrFail($id)
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FactProtfolio $factProtfolio)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FactProtfolio $factProtfolio)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FactProtfolio $factProtfolio)
    {
        //
    }
}
