<?php

namespace App\Services;

use App\Models\User;
use App\Models\Matrix;
use App\Models\UserMatch;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
 
class PVMatchingService
{
    public function processDailyMatches()
    {  
        $today = Carbon::today();
        //dd($today);

        $eligibleUsers = User::whereHas('userMatrix', function($query) {
                $query->where('pv_left_pairing', '>=', 40)
                      ->Where('pv_right_pairing', '>=', 40);
            })
        ->whereDoesntHave('todayMatches', function($query) use ($today) {
                $query->where('match_count', '>=', 120);
            })
            ->with(['todayMatches'])
            ->get();

        $matchesProcessed = 0;

        foreach ($eligibleUsers as $user) {

            $currentMatchCount = $user->todayMatches?->match_count ?? 0;
            // match the user pla pairing per day to the pairing the use is on
            if($user->plan->pairing_per_day > $currentMatchCount){
                $this->processUserMatch($user, $today, $currentMatchCount);
                $matchesProcessed++;
            }
        }

        echo $matchesProcessed;
    }

    protected function processUserMatch(User $user, Carbon $date, int $currentCount)
    {
        DB::transaction(function () use ($user, $date, $currentCount) {
            // Update or create match record

            UserMatch::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'match_date' => $date
                ],
                [
                    'match_count' => $currentCount + 1
                ]
            );

            // Process the pairing reward
           
            $this->applyMatchRewards($user);
        });
    }

    protected function applyMatchRewards(User $user)
    {
        // Reward logic here
        // pairing commission(amount) varies depending on the paln the user subscribe to
        $amount = $user->plan->pairing_com;
        
        $user->pairing_bonus += $amount; 
        $user->save();

        $matrix = Matrix::where('user_id', $user->id)->first();
        $matrix->pv_left_pairing  -= 40;
        $matrix->pv_right_pairing  -= 40;
        $matrix->save();

        // You might want to create a transaction record
        // Transaction::create([...]);

        $details = 'Pairing bonus received. new p-left is : '. $matrix->pv_left_pairing. 'PV and p-right : '. $matrix->pv_right_pairing.'PV';
        $trx = getTrx();
        pairingBonus($user, $amount, $details, $trx);

    }
 
    public function getUserDailyMatchCount(int $userId): int
    {
        return UserMatch::where('user_id', $userId)
            ->whereDate('match_date', Carbon::today())
            ->value('match_count') ?? 0;
    }

    public function getUserMonthlyMatches(int $userId): array
    {
        return UserMatch::where('user_id', $userId)
            ->whereYear('match_date', Carbon::now()->year)
            ->whereMonth('match_date', Carbon::now()->month)
            ->get()
            ->toArray();
    }
}