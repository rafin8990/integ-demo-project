<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FactLoanSnapshot;

class AnalyticsController extends Controller
{
     public function borrowerDefaultPercentage(Request $request)
    {
        $segmentColumn = $request->segment_column;
        $segmentValue  = $request->segment_value;
        $snapshotDate  = $request->snapshot_date;

    
        $allowed = [
            'borrower_type',
            'country',
            'internal_rating'
        ];

        if (!in_array($segmentColumn, $allowed)) {
            return response()->json([
                'error' => 'Invalid segment column'
            ], 400);
        }


        $query = FactLoanSnapshot::query();

        if ($snapshotDate) {
            $query->where('snapshot_date', $snapshotDate);
        }


        $query->whereHas('loan.borrower', function ($q) use ($segmentColumn, $segmentValue) {
            $q->where($segmentColumn, $segmentValue);
        });


        $borrowerIds = $query->distinct()
            ->pluck('borrower_id');

        $totalBorrowers = $borrowerIds->count();


        $defaultedBorrowers = FactLoanSnapshot::whereIn('borrower_id', $borrowerIds)
            ->where('default_class', 'Must Default')
            ->distinct()
            ->count('borrower_id');

        $percentage = $totalBorrowers > 0
            ? round(($defaultedBorrowers / $totalBorrowers) * 100, 2)
            : 0;

        return response()->json([
            'segment_column' => $segmentColumn,
            'segment_value'  => $segmentValue,
            'snapshot_date'  => $snapshotDate,
            'total_borrowers' => $totalBorrowers,
            'defaulted_borrowers' => $defaultedBorrowers,
            'default_percentage' => $percentage
        ]);
    }
    
    
}
