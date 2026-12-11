<?php
namespace App\Http\Controllers;

use App\Models\UserAnalytic;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    // Pengganti api/track_interaction.php
    // Pengganti api/track_page_visit.php
    public function trackPageVisit(Request $request)
    {
        $analytic = UserAnalytic::firstOrCreate(['user_id' => auth()->id()]);
        $analytic->forceFill(['last_accessed_at' => now()])->save();
        $analytic->increment('page_visits');
        return response()->json(['success' => true]);
    }

    // Pengganti api/update_learning_time.php
    public function updateLearningTime(Request $request)
    {
        $validated = $request->validate([
            'seconds' => 'required|integer|min:1|max:60',
        ]);

        $analytic = UserAnalytic::firstOrCreate(
            ['user_id' => auth()->id()]
        );
        $analytic->increment('total_learning_time', $validated['seconds']);

        return response()->json(['success' => true]);
    }
}
