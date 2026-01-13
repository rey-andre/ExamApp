<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ExamSession;
use App\Models\ProctoringLog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProctoringController extends Controller
{
    /**
     * Log a proctoring incident.
     */
    public function logIncident(Request $request, ExamSession $session)
    {
        // Verify ownership
        if ($session->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$session->isOngoing()) {
            return response()->json(['error' => 'Sesi sudah berakhir'], 400);
        }

        $validated = $request->validate([
            'incident_type' => ['required', 'in:no_face,multiple_faces'],
            'snapshot' => ['nullable', 'string'], // Base64 image
        ]);

        $snapshotPath = null;

        // Save snapshot if provided
        if (!empty($validated['snapshot'])) {
            $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $validated['snapshot']));
            $fileName = 'proctoring/' . $session->id . '_' . time() . '.jpg';
            \Storage::disk('public')->put($fileName, $imageData);
            $snapshotPath = $fileName;
        }

        ProctoringLog::create([
            'exam_session_id' => $session->id,
            'incident_type' => $validated['incident_type'],
            'detected_at' => Carbon::now(),
            'snapshot_path' => $snapshotPath,
        ]);

        // Count consecutive no_face incidents
        $recentNoFaceCount = ProctoringLog::where('exam_session_id', $session->id)
            ->where('incident_type', 'no_face')
            ->where('detected_at', '>=', Carbon::now()->subSeconds(10))
            ->count();

        return response()->json([
            'success' => true,
            'warning_count' => $recentNoFaceCount,
            'should_disqualify' => $recentNoFaceCount >= 5,
        ]);
    }
}
