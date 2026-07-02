<?php

namespace App\Http\Controllers\Api;

use App\Models\MatchResult;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MatchResultController
{
    /**
     * Get all match results with optional filtering.
     */
    public function index(Request $request)
    {
        $query = MatchResult::with(['schedule.event', 'schedule.venue', 'recorder']);
        
        // Filter by ML processing status
        if ($request->has('ml_status')) {
            if ($request->ml_status === 'pending') {
                $query->pendingMLProcessing();
            } elseif ($request->ml_status === 'processed') {
                $query->where('sent_to_ml_model', true);
            }
        }
        
        // Filter by date range
        if ($request->has('from_date') && $request->from_date) {
            $query->whereDate('recorded_at', '>=', $request->from_date);
        }
        if ($request->has('to_date') && $request->to_date) {
            $query->whereDate('recorded_at', '<=', $request->to_date);
        }
        
        $results = $query->latest('recorded_at')->paginate(15);
        
        return response()->json([
            'success' => true,
            'data' => $results,
        ]);
    }
    
    /**
     * Get a specific match result.
     */
    public function show(MatchResult $matchResult)
    {
        $matchResult->load(['schedule', 'event', 'venue', 'recorder']);
        
        return response()->json([
            'success' => true,
            'data' => $matchResult,
        ]);
    }
    
    /**
     * Store a match result (already handled by ScheduleController).
     * This is for direct API calls.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'schedule_id' => 'required|exists:schedules,id|unique:match_results',
            'team1_score' => 'required|integer|min:0',
            'team2_score' => 'required|integer|min:0',
            'send_to_ml' => 'nullable|boolean',
        ]);
        
        $schedule = Schedule::findOrFail($validated['schedule_id']);
        
        // Determine winning team
        $team1Score = $validated['team1_score'];
        $team2Score = $validated['team2_score'];
        
        if ($team1Score > $team2Score) {
            $winningTeam = 1;
            $resultStatus = 'won';
        } elseif ($team2Score > $team1Score) {
            $winningTeam = 2;
            $resultStatus = 'won';
        } else {
            $winningTeam = null;
            $resultStatus = 'draw';
        }
        
        $resultData = array_merge($validated, [
            'event_id' => $schedule->event_id,
            'venue_id' => $schedule->venue_id,
            'winning_team' => $winningTeam,
            'result_status' => $resultStatus,
            'recorded_by' => auth()->id(),
            'recorded_at' => now(),
            'sent_to_ml_model' => isset($validated['send_to_ml']) && $validated['send_to_ml'],
        ]);
        
        $matchResult = MatchResult::create($resultData);
        
        // Update schedule status
        $schedule->update(['status' => 'completed']);
        
        // Send to ML if requested
        if (isset($validated['send_to_ml']) && $validated['send_to_ml']) {
            $this->sendToMLBackend($matchResult);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Match result recorded successfully.',
            'data' => $matchResult->load('schedule', 'event', 'venue'),
        ], 201);
    }
    
    /**
     * Update a match result.
     */
    public function update(Request $request, MatchResult $matchResult)
    {
        $validated = $request->validate([
            'team1_score' => 'nullable|integer|min:0',
            'team2_score' => 'nullable|integer|min:0',
            'send_to_ml' => 'nullable|boolean',
        ]);
        
        // Recalculate winning team if scores are updated
        if (isset($validated['team1_score']) && isset($validated['team2_score'])) {
            $team1Score = $validated['team1_score'];
            $team2Score = $validated['team2_score'];
            
            if ($team1Score > $team2Score) {
                $validated['winning_team'] = 1;
                $validated['result_status'] = 'won';
            } elseif ($team2Score > $team1Score) {
                $validated['winning_team'] = 2;
                $validated['result_status'] = 'won';
            } else {
                $validated['winning_team'] = null;
                $validated['result_status'] = 'draw';
            }
        }
        
        if (isset($validated['send_to_ml']) && $validated['send_to_ml'] && !$matchResult->sent_to_ml_model) {
            $validated['sent_to_ml_model'] = true;
        }
        
        $matchResult->update($validated);
        
        // Send to ML if requested and not already processed
        if (isset($validated['send_to_ml']) && $validated['send_to_ml'] && !$matchResult->sent_to_ml_model) {
            $this->sendToMLBackend($matchResult);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Match result updated successfully.',
            'data' => $matchResult->load('schedule', 'event', 'venue'),
        ]);
    }
    
    /**
     * Delete a match result.
     */
    public function destroy(MatchResult $matchResult)
    {
        $schedule = $matchResult->schedule;
        $matchResult->delete();
        
        // Mark schedule as not completed
        if ($schedule) {
            $schedule->update(['status' => 'pending']);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Match result deleted successfully.',
        ]);
    }
    
    /**
     * Send pending match results to ML backend for training.
     */
    public function sendPendingToML()
    {
        $pendingResults = MatchResult::pendingMLProcessing()->get();
        
        if ($pendingResults->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'No pending match results to send to ML model.',
                'count' => 0,
            ]);
        }
        
        $successCount = 0;
        $failureCount = 0;
        
        foreach ($pendingResults as $result) {
            if ($this->sendToMLBackend($result)) {
                $successCount++;
            } else {
                $failureCount++;
            }
        }
        
        return response()->json([
            'success' => true,
            'message' => "Sent $successCount results to ML model. Failed: $failureCount.",
            'total' => $pendingResults->count(),
            'sent' => $successCount,
            'failed' => $failureCount,
        ]);
    }
    
    /**
     * Get ML training data export for dataset preparation.
     */
    public function getTrainingDataExport(Request $request)
    {
        $query = MatchResult::where('sent_to_ml_model', true)
            ->with('event', 'schedule.venue');
        
        if ($request->has('from_date')) {
            $query->whereDate('recorded_at', '>=', $request->from_date);
        }
        if ($request->has('to_date')) {
            $query->whereDate('recorded_at', '<=', $request->to_date);
        }
        
        $results = $query->get();
        
        $trainingData = $results->map(function($result) {
            return $result->toMLTrainingFormat();
        });
        
        return response()->json([
            'success' => true,
            'count' => $trainingData->count(),
            'data' => $trainingData,
        ]);
    }
    
    /**
     * Send a single match result to ML backend.
     */
    private function sendToMLBackend(MatchResult $matchResult): bool
    {
        try {
            $mlUrl = config('services.ml_backend_url', 'http://localhost:5000/api');
            
            $trainingData = $matchResult->toMLTrainingFormat();
            
            $response = Http::timeout(30)->post("{$mlUrl}/training/add-data", [
                'match_data' => $trainingData,
                'dataset_name' => 'match_results_' . now()->format('Y_m'),
            ]);
            
            if ($response->successful()) {
                $matchResult->update([
                    'sent_to_ml_model' => true,
                    'ml_processed_at' => now(),
                    'ml_feedback' => json_encode($response->json()),
                ]);
                return true;
            } else {
                Log::warning('ML backend returned error:', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return false;
            }
        } catch (\Exception $e) {
            Log::error('Failed to send match result to ML backend: ' . $e->getMessage());
            return false;
        }
    }
}
