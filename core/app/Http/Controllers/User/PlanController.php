<?php

namespace App\Http\Controllers\User;

use App\Models\Plan;
use App\Models\User;
use App\Models\BvLog;
use App\Models\Matrix;
use App\Models\Pupgrade;
use App\Models\PvLog;
use App\Models\UserExtra;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class PlanController extends Controller
{
    function planIndex()
    {  
        $pageTitle = "Plans";
        $p_id = auth()->user()->plan_id;
        $plans_check = 0;
        $plans = Plan::where('id', '<', $p_id)->orderBy('price', 'asc')->active()->get();
        if (!$plans) {
            $plans_check = 1;
        }
 
        return view('Template::user.plan', compact('pageTitle', 'plans', 'plans_check'));
    }

    function planStore(Request $request){
        $request->validate([
            'plan_id' => 'required|integer',
        ]);

        //dd($request);
        $user = auth()->user();
        // get the old plan detain and perform permutation
        $old_plan = $user->plan;

        $plan = Plan::active()->find($request->plan_id);
        
        //Get the current cass back
         // this is the new cash back to be added to product_wallet
        $new_cash_back = $plan->cash_back - $old_plan->cash_back;

        
        if (!$plan) {
            $notify[] = ['error', 'The plan is currently unavailable'];
            return back()->withNotify($notify);
        }

        $plan_old = Plan::find(auth()->user()->plan_id);
        // diff in price to be charge from user account.
       

        $amount_diff = $plan->price - $plan_old->price; 

        // diff in pv to be shared among upline.
        $pv_diff     = $plan->pv - $plan_old->pv; 
        $trx          = getTrx();
        //dd($plan_old);

        if ($user->visa < $amount_diff) {
            $notify[] = ['error', 'Insufficient Balance'];
            return back()->withNotify($notify);
        }
        $user_id = $user->id;

        DB::beginTransaction();

        try {
            $user->plan_id       = $plan->id;
            $user->visa      -= $amount_diff;
            $user->total_invest += $amount_diff;
            $user->product_wallet += $new_cash_back;
            $user->save();

        

            // send the transaction to method
            planUpgrade($user, $plan, $trx, $amount_diff);
            // Important 

            //Set the cash back on upgrade
            cashBackOnUpgrade($user_id, $new_cash_back, $plan->id);

            //dd($request);


           
            $user_matrix = Matrix::where('user_id', $user_id)->first();

            $parent_id   = $user_matrix?->parent_id ?? 0;
            $position    = $user_matrix->position;
            $detis = $user->username . ' Upgraded to ' . $plan->name . ' Project.';

            $this->updatePVUpgrade($plan, $parent_id, $position, $trx, $pv_diff, $detis);

            cashBackTransaction($user, $trx, $new_cash_back);

            // Direct referral commission given to the sponsor.
            $user_sponsor = User::find($user->ref_by);

            if ($user_sponsor) {
                // code...
            
                // this user is the Direct referral to the new user we just registered
                $details = auth()->user()->username . ' Subscribed to ' . $plan->name . ' Project.';
                //calculate the Direct commission(DC) upgrade
                // formulae is 
                // DC = ((( NPV - CPV) * 20)/ 100) * 500
                // NPV = New point value. CPV = Current point value.
                $npv = $plan->pv;
                $cpv = $plan_old->pv;
                $dc_amount = ((( $npv - $cpv) * 32)/ 100) * 500;

                $this->directCommission_upgrade($user_sponsor, $dc_amount, $trx, $user->username, $plan->name);
            }

            
            $notify[] = ['success', 'Upgrade to ' . $plan->name . ' successfully'];
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
            $notify[] = ['error', 'Project upgrade error'];
        }

        
        return back()->withNotify($notify);
    }
    protected function directCommission_upgrade(User $user, $dc_amount, $trx, $newUserName, $plan_name){

        $user->upgrade_bonus       += $dc_amount;
        $user->save();

        $details = 'Direct Referral Commission received from ' .$newUserName.' Upgradet to ' . $plan_name . ' Project.';

        $transaction               = new Transaction();
        $transaction->user_id      = $user->id;
        $transaction->amount       = $dc_amount;
        $transaction->charge       = 0;
        $transaction->trx_type     = '+';
        $transaction->details      = $details;
        $transaction->remark       = 'direct_upgrade_commission';
        $transaction->trx          = $trx;
        $transaction->post_balance = $user->upgrade_bonus;
        $transaction->save();

    }

    protected function updatePVUpgrade(Plan $plan, $user_id, $position, $trx, $pv_diff, $details){
        
        $pv = $pv_diff;
       

        while($user_id != "" || $user_id != "0"){

            $user_matrix = Matrix::where('user_id', $user_id)->first();
            if ($user_matrix) {
                $pvLog          = new PvLog();
                $pvLog->user_id = $user_matrix->user_id;

                if ($position == 1) {
                    $user_matrix->pv_left          += $pv;
                    $user_matrix->pv_left_pairing  += $pv;
                    $user_matrix->save();
                    $pvLog->position                = '1';
                } else {
                    $user_matrix->pv_right          += $pv;
                    $user_matrix->pv_right_pairing  += $pv;
                    $user_matrix->save();
                    $pvLog->position                = '2';
                }

                

                $pvLog->amount   = $pv;
                $pvLog->trx_type = '+';
                $pvLog->details  = $details;
                $pvLog->save();

                $position = $user_matrix->position;
                $user_id = $user_matrix->parent_id;
                //dd($user_id);

            }else {

                break;
            }
        }

    }

    protected function eliteUnilevel(Plan $plan, $user_id, $position, $trx, $pv_diff, $details){
        
        $pv = $pv_diff;
       

        while($user_id != "" || $user_id != "0"){

            $user_matrix = Matrix::where('user_id', $user_id)->first();
            if ($user_matrix) {
                $pvLog          = new PvLog();
                $pvLog->user_id = $user_matrix->user_id;

                if ($position == 1) {
                    $user_matrix->pv_left          += $pv;
                    $user_matrix->pv_left_pairing  += $pv;
                    $user_matrix->save();
                    $pvLog->position                = '1';
                } else {
                    $user_matrix->pv_right          += $pv;
                    $user_matrix->pv_right_pairing  += $pv;
                    $user_matrix->save();
                    $pvLog->position                = '2';
                }

                

                $pvLog->amount   = $pv;
                $pvLog->trx_type = '+';
                $pvLog->details  = $details;
                $pvLog->save();

                $position = $user_matrix->position;
                $user_id = $user_matrix->parent_id;
                //dd($user_id);

            }else {

                break;
            }
        }

    }

    public function binaryCom()
    {
        $pageTitle    = "Binary Commission";
        $logs         = Transaction::where('user_id', auth()->id())->where('remark', 'binary_commission')->orderBy('id', 'DESC')->paginate(getPaginate());
        $emptyMessage = 'No data found';
        return view('Template::user.transactions', compact('pageTitle', 'logs', 'emptyMessage'));
    }

    /**
     * List every user in the current user's binary downline.
     *
     * Strategy: BFS on users.pos_id (binary placement parent FK).
     * - One DB query per tree level (shallow for balanced binary trees).
     * - Collect all descendant IDs, then paginate the User query.
     */
    public function binaryList(Request $request)
    {
        $pageTitle = 'My Binary Downline';
        $user      = auth()->user();

        // ── BFS: collect all descendant user_ids with depth level ──────────
        $allDescendantIds = [];
        $levelMap         = [];
        $queue            = [$user->id];
        $depth            = 1;

        while (!empty($queue)) {
            $children = User::whereIn('pos_id', $queue)->pluck('id')->toArray();

            if (empty($children)) {
                break;
            }

            foreach ($children as $childId) {
                $allDescendantIds[] = $childId;
                $levelMap[$childId] = $depth;
            }

            $queue = $children;
            $depth++;
        }
        // ────────────────────────────────────────────────────────────────────

        if (empty($allDescendantIds)) {
            $downliners   = User::whereRaw('0 = 1')->paginate(15); // empty paginator
            $totalCount   = 0;
            $leftCount    = 0;
            $rightCount   = 0;
        } else {
            // Optional username/email search
            $query = User::whereIn('id', $allDescendantIds)
                ->with(['plan', 'userMatrix'])
                ->when($request->search, fn ($q) =>
                    $q->where(function ($q) use ($request) {
                        $q->where('username', 'like', "%{$request->search}%")
                          ->orWhere('email', 'like', "%{$request->search}%")
                          ->orWhere('firstname', 'like', "%{$request->search}%")
                          ->orWhere('lastname', 'like', "%{$request->search}%");
                    })
                )
                ->when($request->leg, fn ($q) => $q->where('position', $request->leg === 'left' ? 1 : 2))
                ->orderBy('id', 'asc');

            $downliners = $query->paginate(15)->withQueryString();
            $totalCount = count($allDescendantIds);
            $leftCount  = User::whereIn('id', $allDescendantIds)->where('position', 1)->count();
            $rightCount = User::whereIn('id', $allDescendantIds)->where('position', 2)->count();
        }

        return view('Template::user.binary-list', compact(
            'pageTitle', 'downliners', 'totalCount', 'leftCount', 'rightCount', 'levelMap'
        ));
    }

    // public function binarySummary()
    // {
    //     $pageTitle = "Binary Summary"; 
    //     $logs      = UserExtra::where('user_id', auth()->id())->firstOrFail();
    //     return view('Template::user.binarySummery', compact('pageTitle', 'logs'));
    // }
    

    public function bvlog(Request $request){
        if ($request->type) {
            if ($request->type == 'leftBV') {
                $pageTitle = "Left BV";
            } elseif ($request->type == 'rightBV') {
                $pageTitle = "Right BV";
            } elseif ($request->type == 'cutBV') {
                $pageTitle = "Cut BV";
            } else {
                $pageTitle = "All Paid BV";
            }

            $logs = $this->bvData($request->type);
        } else {
            $pageTitle = "BV Log";
            $logs      = $this->bvData();
        }

        $logs = $logs->where('user_id', auth()->id())->latest('id')->paginate(getPaginate());

        return view('Template::user.bvLog', compact('pageTitle', 'logs'));
    }
    public function pvlog(Request $request){
        if ($request->type) {
            if ($request->type == 'leftPV') {
                $pageTitle = "Left PV";
            } elseif ($request->type == 'rightPV') {
                $pageTitle = "Right PV";
            } elseif ($request->type == 'cutPV') {
                $pageTitle = "Cut PV";
            } else {
                $pageTitle = "All Paid PV";
            }

            $logs = $this->pvData($request->type);
        } else {
            $pageTitle = "PV Log";
            $logs      = $this->pvData();
        }

        $logs = $logs->where('user_id', auth()->id())->latest('id')->paginate(getPaginate());

        return view('Template::user.pvLog', compact('pageTitle', 'logs'));
    }

    protected function bvData($scope = null)
    {
        if ($scope) {
            $logs = BvLog::$scope();
        } else {
            $logs = BvLog::query();
        }
        return $logs;
    }
    protected function pvData($scope = null)
    {
        if ($scope) {
            $logs = PvLog::$scope();
        } else {
            $logs = PvLog::query();
        }
        return $logs;
    }

    public function myRefLog()
    {
        $pageTitle = "My Referral";
        $logs      = User::where('ref_by', auth()->id())->latest()->paginate(getPaginate());
        return view('Template::user.myRef', compact('pageTitle', 'logs'));
    }

    public function otherTree(Request $request, $username = null)
    {
        if ($request->username) {
            $user = User::where('username', $request->username)->first();
        } else {
            $user = User::where('username', $username)->first();
        }
        if ($user) {
            $tree      = showTreePage($user->id);
            $pageTitle = "Tree of " . $user->fullname;
            return view('Template::user.mytree', compact('tree', 'pageTitle'));
        }

        $notify[] = ['error', 'Tree Not Found !'];
        
        return back()->withNotify($notify);
        
    }
 
    public function myTree()
    {   
        //$tree      = showTreePage(auth()->user()->id);
        $tree      = showMatrixTree(auth()->user()->id);
        
        $pageTitle = "My Tree";
        $user      = auth()->user(); 
        return view('Template::user.mytree', compact('pageTitle', 'tree', 'user'));
    }
}
