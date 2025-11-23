<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Quiz;
use App\Models\Result;

class DashboardController extends Controller
{
    public function index()
    {
        $totalQuizzes = Quiz::count();
        $totalUsers = User::count();
        $activeResults = Result::where('status', 'active')->count();
        $pendingReviews = Result::where('status', 'pending')->count();

        $latestResults = Result::with(['user', 'quiz'])
                            ->orderBy('created_at', 'desc')
                            ->take(5)
                            ->get();

        return view('dashboard', compact(
            'totalQuizzes',
            'totalUsers',
            'activeResults',
            'pendingReviews',
            'latestResults'
        ));
    }
}
