<?php
// app/Http/Controllers/AwardController.php
namespace App\Http\Controllers\User;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Award;
use App\Models\Ranking;
use App\Services\AwardService;
use Illuminate\Http\Request;

class AwardController extends Controller
{
    protected $awardService;

    public function __construct(AwardService $awardService)
    {
        $this->awardService = $awardService;
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $user = auth()->user();
        $pageTitle = '';
        
        // Check for new awards 
        $newAwardsCount = $this->awardService->checkAndAssignAwards($user);
         
        // Get user data
        $stats = $this->awardService->getUserStats($user);
        $achievedAwards = $user->awards()->orderBy('level')->get();
        $awards = Award::get();
        $nextAwards = $user->getAchievableAwards();
        $allAwards = $this->awardService->getAllAwardsWithProgress($user);
  
        // Get rankings
        $currentRank = $stats['current_rank'];
        $nextRank = $stats['next_rank'];
        $rankings = Ranking::where('is_active', true)
            ->orderBy('required_pv_total')
            ->get();

        return view('Template::user.awards.dashboard', compact(
            'user',
            'stats',
            'achievedAwards',
            'nextAwards',
            'allAwards',
            'currentRank',
            'awards',
            'nextRank',
            'rankings',
            'newAwardsCount',
            'pageTitle'
        ));
    }

    public function achievements()
    {
        $pageTitle = '';
        $user = auth()->user();
        $achievedAwards = $user->awards()
            ->orderBy('level', 'desc')
            ->orderBy('achieved_date', 'desc')
            ->get();
        
        $stats = $this->awardService->getUserStats($user);
        $currentRank = $stats['current_rank'];

        return view('Template::user.awards.achievements', compact(
            'user',
            'achievedAwards',
            'currentRank',
            'stats',
            'pageTitle'
        ));
    }

    public function progress()
    {
        $pageTitle = '';
        $user = auth()->user();
        $allAwards = $this->awardService->getAllAwardsWithProgress($user);
        $rankings = \App\Models\Ranking::where('is_active', true)
            ->orderBy('required_pv_total')
            ->get();

        return view('Template::user.awards.progress', compact(
            'user',
            'allAwards',
            'rankings',
            'pageTitle'
        ));
    }

    /*public function updateMatrix(Request $request)
    {
        $pageTitle = '';
        $request->validate([
            'pv_left' => 'required|integer|min:0',
            'pv_right' => 'required|integer|min:0'
        ]);

        $user = auth()->user();
        $matrix = $user->matrix;

        if (!$matrix) {
            $matrix = new \App\Models\Matrix();
            $matrix->user_id = $user->id;
        }

        $matrix->pv_left = $request->pv_left;
        $matrix->pv_right = $request->pv_right;
        $matrix->save();

        // Check for new awards
        $newAwardsCount = $this->awardService->checkAndAssignAwards($user);

        if ($newAwardsCount > 0) {
            return redirect()->route('user.awards.dashboard')
                ->with('success', "PV updated successfully! You earned {$newAwardsCount} new award(s)!");
        }

        return redirect()->route('user.awards.dashboard')
            ->with('success', 'PV updated successfully!');
    }
    */
}