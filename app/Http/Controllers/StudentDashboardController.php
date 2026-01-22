<?php

namespace App\Http\Controllers;

use App\Models\GameSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class StudentDashboardController extends Controller
{
    /**
     * Show student dashboard
     */
    public function index()
    {
        $studentId = Session::get('student_id');
        
        if (!$studentId) {
            return redirect()->route('student.login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Get student's game sessions
        $gameSessions = GameSession::with('game')
            ->where('student_id', $studentId)
            ->orderBy('completed_at', 'desc')
            ->get();

        // Separate by game type
        $languageGames = $gameSessions->filter(function($session) {
            return $session->game->game_type === 'language';
        });

        $customGames = $gameSessions->filter(function($session) {
            return $session->game->game_type === 'custom';
        });

        // Calculate statistics
        $totalGames = $gameSessions->count();
        $totalScore = $gameSessions->sum('total_score');
        $averageScore = $totalGames > 0 ? round($totalScore / $totalGames, 2) : 0;
        $totalCorrect = $gameSessions->sum('correct_answers');
        $totalQuestions = $gameSessions->sum('total_questions');
        $accuracy = $totalQuestions > 0 ? round(($totalCorrect / $totalQuestions) * 100, 2) : 0;

        // Recent games (last 5)
        $recentGames = $gameSessions->take(5);

        // Games by category
        $gamesByCategory = $gameSessions->groupBy(function($session) {
            return $session->game->category ?? 'Lainnya';
        })->map(function($sessions) {
            return $sessions->count();
        });

        return view('student.dashboard', compact(
            'gameSessions',
            'languageGames',
            'customGames',
            'totalGames',
            'totalScore',
            'averageScore',
            'accuracy',
            'recentGames',
            'gamesByCategory'
        ));
    }
}
