<?php

namespace App\Services;

use App\Models\User;
use App\Models\Award;
use App\Models\Ranking;
use App\Models\AdminNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AwardService
{
    public function checkAndAssignAwards(User $user): int
    {
        $matrix = $user->matrix;
        if (!$matrix) {
            return 0;
        }

        $rankBefore = $user->getCurrentRanking();

        $totalPv = $matrix->pv_left + $matrix->pv_right;
        $achievedAwardIds = $user->awards()->pluck('awards.id')->toArray();

        $candidates = Award::where('required_pv_total', '<=', $totalPv)
            ->where('required_pv_left', '<=', $matrix->pv_left)
            ->where('required_pv_right', '<=', $matrix->pv_right)
            ->where('is_active', true)
            ->whereNotIn('id', $achievedAwardIds)
            ->get();

        $newCount = 0;
        foreach ($candidates as $award) {
            if ($award->requires_downline_award_id) {
                $leftLeg  = $this->getLegUserIds($user, 1);
                $rightLeg = $this->getLegUserIds($user, 2);
                if (!$this->legHasAward($leftLeg, $award->requires_downline_award_id)) continue;
                if (!$this->legHasAward($rightLeg, $award->requires_downline_award_id)) continue;
            }

            $user->awards()->attach($award->id, ['achieved_date' => Carbon::now()]);
            $newCount++;
        }

        // Also evaluate ranking upgrades in the same pass.
        $this->checkAndAssignRankings($user);

        $rankAfter = $user->getCurrentRanking();
        if ($rankAfter && (!$rankBefore || $rankAfter->id !== $rankBefore->id)) {
            $notification = new AdminNotification();
            $notification->user_id   = $user->id;
            $notification->title     = "{$user->username} achieved the {$rankAfter->name} rank";
            $notification->click_url = urlPath('admin.users.detail', $user->id);
            $notification->save();
        }

        return $newCount;
    }

    private function checkAndAssignRankings(User $user): void
    {
        $matrix = $user->matrix;
        if (!$matrix) return;

        $totalPv = $matrix->pv_left + $matrix->pv_right;
        $achievedRankingIds = $user->rankings()->pluck('rankings.id')->toArray();

        $candidates = Ranking::where('required_pv_total', '<=', $totalPv)
            ->where('is_active', true)
            ->whereNotIn('id', $achievedRankingIds)
            ->get();

        foreach ($candidates as $ranking) {
            if ($ranking->requires_downline_ranking_id) {
                $leftLeg  = $this->getLegUserIds($user, 1);
                $rightLeg = $this->getLegUserIds($user, 2);
                if (!$this->legHasRanking($leftLeg, $ranking->requires_downline_ranking_id)) continue;
                if (!$this->legHasRanking($rightLeg, $ranking->requires_downline_ranking_id)) continue;
            }

            $user->rankings()->attach($ranking->id, ['achieved_date' => Carbon::now()]);
        }
    }

    // Returns all user IDs in the left (position=1) or right (position=2) leg of $user.
    private function getLegUserIds(User $user, int $position): array
    {
        $directChildId = User::where('pos_id', $user->id)
            ->where('position', $position)
            ->value('id');

        if (!$directChildId) return [];

        $ids      = [];
        $frontier = [$directChildId];

        while (!empty($frontier)) {
            $ids      = array_merge($ids, $frontier);
            $frontier = User::whereIn('pos_id', $frontier)->pluck('id')->toArray();
        }

        return $ids;
    }

    private function legHasAward(array $legUserIds, int $awardId): bool
    {
        if (empty($legUserIds)) return false;
        return DB::table('user_awards')
            ->whereIn('user_id', $legUserIds)
            ->where('award_id', $awardId)
            ->exists();
    }

    private function legHasRanking(array $legUserIds, int $rankingId): bool
    {
        if (empty($legUserIds)) return false;
        return DB::table('user_rankings')
            ->whereIn('user_id', $legUserIds)
            ->where('ranking_id', $rankingId)
            ->exists();
    }

    public function getAwardProgress(User $user, Award $award): float
    {
        $matrix = $user->matrix;
        if (!$matrix) return 0;

        $totalPv  = $matrix->pv_left + $matrix->pv_right;
        $leftPv   = $matrix->pv_left;
        $rightPv  = $matrix->pv_right;

        $totalProgress = $award->required_pv_total > 0
            ? min(100, ($totalPv / $award->required_pv_total) * 100)
            : 100;

        $leftProgress = $award->required_pv_left > 0
            ? min(100, ($leftPv / $award->required_pv_left) * 100)
            : 100;

        $rightProgress = $award->required_pv_right > 0
            ? min(100, ($rightPv / $award->required_pv_right) * 100)
            : 100;

        return min($totalProgress, $leftProgress, $rightProgress);
    }

    public function getAllAwardsWithProgress(User $user): \Illuminate\Support\Collection
    {
        return Award::where('is_active', true)
            ->orderBy('required_pv_total')
            ->get()
            ->map(function (Award $award) use ($user) {
                $pvProgress = $this->getAwardProgress($user, $award);
                $achieved   = $user->hasAward($award->id);

                $downlineRequired = !is_null($award->requires_downline_award_id);
                $downlineLeftMet  = true;
                $downlineRightMet = true;

                if ($downlineRequired && !$achieved) {
                    $leftLeg          = $this->getLegUserIds($user, 1);
                    $rightLeg         = $this->getLegUserIds($user, 2);
                    $downlineLeftMet  = $this->legHasAward($leftLeg, $award->requires_downline_award_id);
                    $downlineRightMet = $this->legHasAward($rightLeg, $award->requires_downline_award_id);
                }

                $isAchievable = $pvProgress >= 100 && !$achieved && $downlineLeftMet && $downlineRightMet;

                return [
                    'id'                       => $award->id,
                    'name'                     => $award->name,
                    'description'              => $award->description,
                    'image_path'               => $award->image_path,
                    'required_pv_total'        => $award->required_pv_total,
                    'required_pv_left'         => $award->required_pv_left,
                    'required_pv_right'        => $award->required_pv_right,
                    'level'                    => $award->level,
                    'requires_downline_award_id' => $award->requires_downline_award_id,
                    'progress'                 => $pvProgress,
                    'achieved'                 => $achieved,
                    'downline_required'        => $downlineRequired,
                    'downline_left_met'        => $downlineLeftMet,
                    'downline_right_met'       => $downlineRightMet,
                    'is_achievable'            => $isAchievable,
                ];
            });
    }

    public function getUserStats(User $user): array
    {
        $matrix = $user->matrix;
        if (!$matrix) {
            return [
                'total_pv'    => 0,
                'pv_left'     => 0,
                'pv_right'    => 0,
                'balance'     => 0,
                'awards_count' => 0,
                'current_rank' => null,
                'next_rank'    => null,
                'pv_to_next_rank' => 0,
            ];
        }

        $currentRank = $user->getCurrentRanking();
        $nextRank    = $user->getNextRanking();

        return [
            'total_pv'        => $matrix->total_pv,
            'pv_left'         => $matrix->pv_left,
            'pv_right'        => $matrix->pv_right,
            'balance'         => round($matrix->balance, 2),
            'awards_count'    => $user->awards()->count(),
            'current_rank'    => $currentRank,
            'next_rank'       => $nextRank,
            'pv_to_next_rank' => $nextRank ? max(0, $nextRank->required_pv_total - $matrix->total_pv) : 0,
        ];
    }
}
