<?php

namespace App\Http\Controllers\Ad;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\AdReport;
use Illuminate\Http\Request;

class AdReportController extends Controller
{
    public function store(Request $request, Ad $ad)
    {
        abort_unless($ad->status === 'active', 404);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $report = AdReport::create([
            'ad_id' => $ad->id,
            'reported_by' => auth()->id(),
            'reason' => $validated['reason'],
            'description' => $validated['description'] ?? null,
            'status' => 'pending',
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Report submitted successfully.',
                'report_id' => $report->id,
            ], 201);
        }

        return back()->with('success', 'Report submitted successfully.');
    }
}
