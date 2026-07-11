<?php

namespace App\Http\Controllers\Admin;

use App\Models\Award;
use App\Models\Ranking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Rules\FileTypeValidate;
use App\Http\Controllers\Controller;

class AwardController extends Controller
{
    // ─── Awards ──────────────────────────────────────────────────────

    public function index()
    {
        $pageTitle = 'Manage Awards';
        $awards = Award::withCount('users')->with('prerequisiteAward')->orderBy('sort_order')->orderBy('level')->get();
        return view('admin.award.index', compact('pageTitle', 'awards'));
    }

    public function create()
    {
        $pageTitle = 'Create Award';
        $awards = Award::where('is_active', true)->orderBy('sort_order')->orderBy('level')->get();
        return view('admin.award.create', compact('pageTitle', 'awards'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'                      => 'required|string|max:255',
            'description'               => 'nullable|string',
            'image_path'                => ['nullable', 'image', new FileTypeValidate(['jpeg', 'jpg', 'png'])],
            'required_pv_total'         => 'required|numeric|min:0',
            'required_pv_left'          => 'required|numeric|min:0',
            'required_pv_right'         => 'required|numeric|min:0',
            'level'                     => 'required|integer|min:0|max:5',
            'sort_order'                => 'nullable|integer|min:0',
            'requires_downline_award_id' => 'nullable|integer|exists:awards,id',
        ]);

        $award = new Award();
        $award->name                      = $request->name;
        $award->description               = $request->description;
        $award->required_pv_total         = $request->required_pv_total;
        $award->required_pv_left          = $request->required_pv_left;
        $award->required_pv_right         = $request->required_pv_right;
        $award->level                     = $request->level;
        $award->sort_order                = $request->sort_order ?? 0;
        $award->requires_downline_award_id = $request->filled('requires_downline_award_id')
            ? $request->requires_downline_award_id
            : null;
        $award->is_active                 = $request->has('is_active');

        if ($request->hasFile('image_path')) {
            try {
                $award->image_path = fileUploader($request->image_path, getFilePath('awards'), getFileSize('awards'));
            } catch (\Exception $e) {
                $notify[] = ['error', 'Could not upload award image'];
                return back()->withNotify($notify);
            }
        }

        $award->save();

        $notify[] = ['success', 'Award created successfully'];
        return redirect()->route('admin.award.index')->withNotify($notify);
    }

    public function edit($id)
    {
        $pageTitle = 'Edit Award';
        $award  = Award::findOrFail($id);
        $awards = Award::where('is_active', true)
            ->where('id', '!=', $id)
            ->orderBy('sort_order')->orderBy('level')->get();
        return view('admin.award.edit', compact('pageTitle', 'award', 'awards'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'                      => 'required|string|max:255',
            'description'               => 'nullable|string',
            'image_path'                => ['nullable', 'image', new FileTypeValidate(['jpeg', 'jpg', 'png'])],
            'required_pv_total'         => 'required|numeric|min:0',
            'required_pv_left'          => 'required|numeric|min:0',
            'required_pv_right'         => 'required|numeric|min:0',
            'level'                     => 'required|integer|min:0|max:5',
            'sort_order'                => 'nullable|integer|min:0',
            'requires_downline_award_id' => 'nullable|integer|exists:awards,id',
        ]);

        $award = Award::findOrFail($id);
        $award->name                      = $request->name;
        $award->description               = $request->description;
        $award->required_pv_total         = $request->required_pv_total;
        $award->required_pv_left          = $request->required_pv_left;
        $award->required_pv_right         = $request->required_pv_right;
        $award->level                     = $request->level;
        $award->sort_order                = $request->sort_order ?? 0;
        $award->requires_downline_award_id = $request->filled('requires_downline_award_id')
            ? $request->requires_downline_award_id
            : null;
        $award->is_active                 = $request->has('is_active');

        if ($request->hasFile('image_path')) {
            try {
                $award->image_path = fileUploader($request->image_path, getFilePath('awards'), getFileSize('awards'));
            } catch (\Exception $e) {
                $notify[] = ['error', 'Could not upload award image'];
                return back()->withNotify($notify);
            }
        }

        $award->save();

        $notify[] = ['success', 'Award updated successfully'];
        return redirect()->route('admin.award.index')->withNotify($notify);
    }

    public function destroy($id)
    {
        $award = Award::findOrFail($id);
        $award->users()->detach();
        $award->delete();

        $notify[] = ['success', 'Award deleted successfully'];
        return redirect()->route('admin.award.index')->withNotify($notify);
    }

    public function payments(Request $request)
    {
        $pageTitle = 'Award Payments';

        $query = DB::table('user_awards')
            ->join('users',  'user_awards.user_id',  '=', 'users.id')
            ->join('awards', 'user_awards.award_id', '=', 'awards.id')
            ->select(
                'user_awards.user_id',
                'user_awards.award_id',
                'user_awards.achieved_date',
                'user_awards.paid_at',
                'user_awards.paid_by',
                'users.username',
                'users.firstname',
                'users.lastname',
                'users.email',
                'awards.name as award_name',
                'awards.level as award_level'
            )
            ->orderByRaw('user_awards.paid_at IS NOT NULL')   // unpaid first
            ->orderBy('user_awards.achieved_date', 'desc');

        if ($request->filled('award_id')) {
            $query->where('user_awards.award_id', $request->award_id);
        }

        if ($request->filled('status')) {
            if ($request->status === 'paid') {
                $query->whereNotNull('user_awards.paid_at');
            } else {
                $query->whereNull('user_awards.paid_at');
            }
        }

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('users.username', 'like', "%{$term}%")
                  ->orWhere('users.email', 'like', "%{$term}%")
                  ->orWhere('users.firstname', 'like', "%{$term}%")
                  ->orWhere('users.lastname', 'like', "%{$term}%");
            });
        }

        $achievements = $query->paginate(20)->appends($request->query());
        $awards       = Award::where('is_active', true)->orderBy('sort_order')->get();

        return view('admin.award.payments', compact('pageTitle', 'achievements', 'awards'));
    }

    public function markPaid($userId, $awardId)
    {
        $updated = DB::table('user_awards')
            ->where('user_id', $userId)
            ->where('award_id', $awardId)
            ->whereNull('paid_at')
            ->update([
                'paid_at' => now(),
                'paid_by' => Auth::id(),
            ]);

        if (!$updated) {
            $notify[] = ['error', 'Record not found or already marked as paid'];
            return back()->withNotify($notify);
        }

        $notify[] = ['success', 'Award payment marked successfully'];
        return back()->withNotify($notify);
    }

    // ─── Rankings ─────────────────────────────────────────────────────

    public function rankingsIndex()
    {
        $pageTitle = 'Manage Rankings';
        $rankings = Ranking::orderBy('sort_order')->get();
        return view('admin.award.rankings', compact('pageTitle', 'rankings'));
    }

    public function createRanking()
    {
        $pageTitle = 'Create Ranking';
        $rankings = Ranking::where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.award.create_ranking', compact('pageTitle', 'rankings'));
    }

    public function storeRanking(Request $request)
    {
        $request->validate([
            'name'                         => 'required|string|max:255',
            'description'                  => 'nullable|string',
            'badge_image'                  => ['nullable', 'image', new FileTypeValidate(['jpeg', 'jpg', 'png'])],
            'color_code'                   => 'nullable|string|max:20',
            'required_pv_total'            => 'required|numeric|min:0',
            'required_monthly_pv'          => 'nullable|numeric|min:0',
            'sort_order'                   => 'nullable|integer|min:0',
            'requires_downline_ranking_id' => 'nullable|integer|exists:rankings,id',
        ]);

        $ranking = new Ranking();
        $ranking->name                        = $request->name;
        $ranking->description                 = $request->description;
        $ranking->color_code                  = $request->color_code ?? '#16a34a';
        $ranking->required_pv_total           = $request->required_pv_total;
        $ranking->required_monthly_pv         = $request->required_monthly_pv ?? 0;
        $ranking->sort_order                  = $request->sort_order ?? 0;
        $ranking->requires_downline_ranking_id = $request->filled('requires_downline_ranking_id')
            ? $request->requires_downline_ranking_id
            : null;
        $ranking->is_active                   = $request->has('is_active');

        if ($request->hasFile('badge_image')) {
            try {
                $ranking->badge_image = fileUploader($request->badge_image, getFilePath('awards'), getFileSize('awards'));
            } catch (\Exception $e) {
                $notify[] = ['error', 'Could not upload badge image'];
                return back()->withNotify($notify);
            }
        }

        $ranking->save();

        $notify[] = ['success', 'Ranking created successfully'];
        return redirect()->route('admin.award.rankings')->withNotify($notify);
    }

    public function editRanking($id)
    {
        $pageTitle = 'Edit Ranking';
        $ranking  = Ranking::findOrFail($id);
        $rankings = Ranking::where('is_active', true)
            ->where('id', '!=', $id)
            ->orderBy('sort_order')->get();
        return view('admin.award.edit_ranking', compact('pageTitle', 'ranking', 'rankings'));
    }

    public function updateRanking(Request $request, $id)
    {
        $request->validate([
            'name'                         => 'required|string|max:255',
            'description'                  => 'nullable|string',
            'badge_image'                  => ['nullable', 'image', new FileTypeValidate(['jpeg', 'jpg', 'png'])],
            'color_code'                   => 'nullable|string|max:20',
            'required_pv_total'            => 'required|numeric|min:0',
            'required_monthly_pv'          => 'nullable|numeric|min:0',
            'sort_order'                   => 'nullable|integer|min:0',
            'requires_downline_ranking_id' => 'nullable|integer|exists:rankings,id',
        ]);

        $ranking = Ranking::findOrFail($id);
        $ranking->name                        = $request->name;
        $ranking->description                 = $request->description;
        $ranking->color_code                  = $request->color_code ?? '#16a34a';
        $ranking->required_pv_total           = $request->required_pv_total;
        $ranking->required_monthly_pv         = $request->required_monthly_pv ?? 0;
        $ranking->sort_order                  = $request->sort_order ?? 0;
        $ranking->requires_downline_ranking_id = $request->filled('requires_downline_ranking_id')
            ? $request->requires_downline_ranking_id
            : null;
        $ranking->is_active                   = $request->has('is_active');

        if ($request->hasFile('badge_image')) {
            try {
                $ranking->badge_image = fileUploader($request->badge_image, getFilePath('awards'), getFileSize('awards'));
            } catch (\Exception $e) {
                $notify[] = ['error', 'Could not upload badge image'];
                return back()->withNotify($notify);
            }
        }

        $ranking->save();

        $notify[] = ['success', 'Ranking updated successfully'];
        return redirect()->route('admin.award.rankings')->withNotify($notify);
    }

    public function destroyRanking($id)
    {
        $ranking = Ranking::findOrFail($id);
        $ranking->delete();

        $notify[] = ['success', 'Ranking deleted successfully'];
        return redirect()->route('admin.award.rankings')->withNotify($notify);
    }
}
