<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\BvLog;
use App\Models\PvLog;
use App\Models\Plan;
use App\Models\Upgrade;
use App\Models\Order;
use App\Models\Matrix;
use App\Models\Deposit;
use App\Constants\Status;
use App\Models\Withdrawal;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\NotificationLog;
use App\Rules\FileTypeValidate;
use App\Http\Controllers\Controller;
use App\Models\NotificationTemplate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;



class ManageUsersController extends Controller
{ 

    public function allUsers()
    {
        $pageTitle = 'All Users';
        $users     = $this->userData();
        return view('admin.users.list', compact('pageTitle', 'users'));
    }
    public function passwordUpdate(Request $request, $id)
    {
        $request->validate([
           
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::findOrFail($id);

        // if (!Hash::check($request->old_password, $user->password)) {
        //     $notify[] = ['error', 'Password doesn\'t match!!'];
        //     return back()->withNotify($notify);
        // }

        

        DB::beginTransaction();
        try {

            $user->password = Hash::make($request->password);
            $user->save();
            DB::commit();
            $notify[] = ['success', 'Password  updated successfully'];

        } catch (\Throwable $e) {
            DB::rollBack();
            //throw $e;
            $notify[] = ['error', 'Error: ' . $e];
            $notify[] = ['error', 'Error code AD103'];
        }

        
        return back()->withNotify($notify);
    }

    public function activeUsers()
    {
        $pageTitle = 'Active Users';
        $users     = $this->userData('active');
        return view('admin.users.list', compact('pageTitle', 'users'));
    }

    public function bannedUsers()
    {
        $pageTitle = 'Banned Users';
        $users     = $this->userData('banned');
        return view('admin.users.list', compact('pageTitle', 'users'));
    }

    public function emailUnverifiedUsers()
    {
        $pageTitle = 'Email Unverified Users';
        $users     = $this->userData('emailUnverified');
        return view('admin.users.list', compact('pageTitle', 'users'));
    }

    public function kycUnverifiedUsers()
    {
        $pageTitle = 'KYC Unverified Users';
        $users     = $this->userData('kycUnverified');
        return view('admin.users.list', compact('pageTitle', 'users'));
    }

    public function kycPendingUsers()
    {
        $pageTitle = 'KYC Pending Users';
        $users     = $this->userData('kycPending');
        return view('admin.users.list', compact('pageTitle', 'users'));
    }

    public function emailVerifiedUsers()
    {
        $pageTitle = 'Email Verified Users';
        $users     = $this->userData('emailVerified');
        return view('admin.users.list', compact('pageTitle', 'users'));
    }


    public function mobileUnverifiedUsers()
    {
        $pageTitle = 'Mobile Unverified Users';
        $users     = $this->userData('mobileUnverified');
        return view('admin.users.list', compact('pageTitle', 'users'));
    }


    public function mobileVerifiedUsers()
    {
        $pageTitle = 'Mobile Verified Users';
        $users     = $this->userData('mobileVerified');
        return view('admin.users.list', compact('pageTitle', 'users'));
    }


    public function usersWithBalance()
    {
        $pageTitle = 'Users with Balance';
        $users     = $this->userData('withBalance');
        return view('admin.users.list', compact('pageTitle', 'users'));
    }

    public function usersWithProductWallet()
    {
        $pageTitle = 'Users with Product Wallet';
        $users     = $this->userData('WithProductBalance');
        return view('admin.users.list', compact('pageTitle', 'users'));
    }
    public function paidUsers()
    {
        $pageTitle = 'Paid Users';
        $users     = $this->userData('paidUser');
        return view('admin.users.list', compact('pageTitle', 'users'));
    }

    public function freeUsers()
    {
        $pageTitle = 'Free Users';
        $users     = $this->userData('freeUser');
        return view('admin.users.list', compact('pageTitle', 'users'));
    }

    protected function userData($scope = null)
    {
        if ($scope) {
            $users = User::$scope();
        } else {
            $users = User::query();
        }
        return $users->searchable(['username', 'email'])->orderBy('id', 'desc')->paginate(getPaginate());
    }
    // change sponsors name
    public function update_again(Request $request, $id){  
        // $c = current 
        //$n = new 
        $request->validate([
            'csponsor' => 'required|string|max:40',
            'nsponsor'  => 'required|string|max:40',
        ]);

        // check if new sponsor is in db
        $n_s_user = User::where('username', $request->nsponsor)->first();
       
        // check if the new sponsor exist
        if (!$n_s_user) {
            $notify[] = ['error', 'The new sponsor does not exist.'];
            return back()->withNotify($notify);
        }

        // check if current sponsor on form submit is in db
        $c_s_user = User::where('username', $request->csponsor)->first();
       
            // check if current sponsor exist
        if (!$c_s_user) {
            $notify[] = ['error', 'The current sponsor does not exist.'];
            return back()->withNotify($notify);
        }

        /* check if current sponsor on form submit is 
            the same with the one store on the user->refBy table. else there is tampering abort mission
        */
        $user = User::find($id);
        if (!$user) {
            $notify[] = ['error', 'Error AD101 exists.'];
            return back()->withNotify($notify);
        }

        if ($c_s_user->id != $user->ref_by){
            $notify[] = ['error', 'Mission Impossible AD102 exist.'];
            return back()->withNotify($notify);
        }

        if ($user->id == $n_s_user->id){
            $notify[] = ['error', 'You cannot sponsor yourself.'];
            return back()->withNotify($notify);
        }
        // Get the old trx number 
        $trx = $user->trx;

        /*
            Begin Operation with transaction using old TRX 
            1)first change the ref_by

            2)Next retrief the money from current sponsor and record it in transactionnd update the new sponsor account. 

             3)lastly update the new sponsor accountbalance and record it in transaction
        */

        //dd($user->id);
         if ($user->id < $n_s_user->id ) {
            $notify[] = ['error', 'The New sponsor you filled came after the user was registered. AD106'];
            return back()->withNotify($notify);
        }


        DB::beginTransaction();
        try {

        // 1)Change the ref_by which is where the sponsor is stored.
        $user->ref_by   = $n_s_user->id;
        $user->save();

       

        //2) retrieve the money from the current sponsor
        $old_amout = $c_s_user->balance;
       
        $c_s_user->save();
         //update transaction
        $details = "you no longer sponsor ".$user->username;


        // 3) 
       
        $n_s_user->save();

        $details1 = "Referral bonus gotten from ".$user->username;

         DB::commit();
         $notify[] = ['success', 'Sponsors updated successfully'];

        } catch (\Throwable $e) {
            DB::rollBack();
            //throw $e;
            $notify[] = ['error', 'Error: ' . $e];
        }
        return back()->withNotify($notify);
    }

    // username change
    public function update_again1(Request $request, $id){  
       
        $request->validate([
            'username' => 'required|string',
            'nusername'  => 'required|string|min:4|max:20',

        ]);

        // check user
        $user = User::find($id);
        // check if new User is in db
        $nuser = User::where('username', $request->nusername)->first();
       
        // check if the new sponsor exist
        if (!$user) {
            $notify[] = ['error', 'This error cannot be solve by you AD209.'];
            return back()->withNotify($notify);
        }

        // check if the new sponsor exist
        if ($nuser) {
            $notify[] = ['error', 'The new Username exist.'];
            return back()->withNotify($notify);
        }

        DB::beginTransaction();
        try {
        // 1)Change the username.
        $user->username    = $request->nusername;
        $user->save();

         DB::commit();
         $notify[] = ['success', 'Username updated successfully'];

        } catch (\Throwable $e) {
            DB::rollBack();
            //throw $e;
            $notify[] = ['error', 'Error: ' . $e];
        }

        
        return back()->withNotify($notify);
    }
    
    public function plan_change(Request $request, $id = 0)
    {
        $request->validate([
            'plan_id' => 'required|integer',
        ]);
        $plan = Plan::active()->find($request->plan_id);

        if (!$plan) {
            $notify[] = ['error', 'The Project is currently unavailable'];
            return back()->withNotify($notify);
        }
        $id = trim($id);
        $id = (int)$id;
        
        //dd($id);
        if (preg_match("/[^0-9]/", $id)) {
            $notify[] = ['info', 'Error code : AD401'];
           
            return back()->withNotify($notify);
        }


        $user = User::find($id);
        $old_plan_id = $user->plan_id;
        
        if(!$user){
            $notify[] = ['error', 'User not recognise'];
                return back()->withNotify($notify);
        }

        $user->plan_id     = $request->plan_id;
        $user->save();
        
        $upgrade = new Upgrade();
        $upgrade->user_id = $id;
        $upgrade->plan_id_old = $old_plan_id;
        $upgrade->plan_id = $user->plan_id;
        $upgrade->save();
        

        $notify[] = ['success', 'Project change successfully'];
        return back()->withNotify($notify);
    }

 
    public function detail($id)
    {
        $user      = User::findOrFail($id);
        $matrix      = Matrix::where('user_id', $user->id)->first();
        $plans     = Plan::orderBy('price', 'asc')->active()->get(); 
        $pageTitle = 'User Detail - ' . $user->username.' ('.$user->id.' )';

        $totalDeposit     = Deposit::where('user_id', $user->id)->successful()->sum('amount');
        $totalWithdrawals = Withdrawal::where('user_id', $user->id)->approved()->sum('amount');
        $totalTransaction = Transaction::where('user_id', $user->id)->count();
        $countries        = json_decode(file_get_contents(resource_path('views/partials/country.json'))); 
        $totalBvCut       = BvLog::where('user_id', $user->id)->where('trx_type', '-')->sum('amount');
        $totalPvCut       = PvLog::where('user_id', $user->id)->where('trx_type', '-')->sum('amount');
        $totalOrder       = Order::where('user_id', $user->id)->count();
        return view('admin.users.detail', compact('pageTitle', 'user', 'totalDeposit', 'totalWithdrawals', 'totalTransaction', 'countries', 'totalBvCut', 'totalOrder', 'matrix','plans'));
    }


    public function kycDetails($id)
    {
        $pageTitle = 'KYC Details';
        $user      = User::findOrFail($id);
        return view('admin.users.kyc_detail', compact('pageTitle', 'user'));
    }

    public function kycApprove($id)
    {
        $user     = User::findOrFail($id);
        $user->kv = Status::KYC_VERIFIED;
        $user->save();

        notify($user, 'KYC_APPROVE', []);

        $notify[] = ['success', 'KYC approved successfully'];
        return to_route('admin.users.kyc.pending')->withNotify($notify);
    }

    public function kycReject(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required'
        ]);
        $user                       = User::findOrFail($id);
        $user->kv                   = Status::KYC_UNVERIFIED;
        $user->kyc_rejection_reason = $request->reason;
        $user->save();

        notify($user, 'KYC_REJECT', [
            'reason' => $request->reason
        ]);

        $notify[] = ['success', 'KYC rejected successfully'];
        return to_route('admin.users.kyc.pending')->withNotify($notify);
    }


    public function update(Request $request, $id)
    {
        $user         = User::findOrFail($id);
        $countryData  = json_decode(file_get_contents(resource_path('views/partials/country.json')));
        $countryArray = (array)$countryData;
        $countries    = implode(',', array_keys($countryArray));

        $countryCode = $request->country;
        $country     = $countryData->$countryCode->country;
        $dialCode    = $countryData->$countryCode->dial_code;

        $request->validate([
            'firstname' => 'required|string|max:40',
            'lastname'  => 'required|string|max:40',
            'email'     => 'required|email|string|max:40|unique:users,email,' . $user->id,
            'mobile'    => 'required|string|max:40',
            'country'   => 'required|in:' . $countries,
        ]);

        $exists = User::where('mobile', $request->mobile)->where('dial_code', $dialCode)->where('id', '!=', $user->id)->exists();
        if ($exists) {
            $notify[] = ['error', 'The mobile number already exists.'];
            return back()->withNotify($notify);
        }

        $user->mobile    = $request->mobile;
        $user->firstname = $request->firstname;
        $user->lastname  = $request->lastname;
        $user->email     = $request->email;

        $user->address      = $request->address;
        $user->city         = $request->city;
        $user->state        = $request->state;
        $user->zip          = $request->zip;
        $user->country_name = @$country;
        $user->dial_code    = $dialCode;
        $user->country_code = $countryCode;

        $user->ev = $request->ev ? Status::VERIFIED : Status::UNVERIFIED;
        $user->sv = $request->sv ? Status::VERIFIED : Status::UNVERIFIED;
        $user->ts = $request->ts ? Status::ENABLE : Status::DISABLE;
        if (!$request->kv) {
            $user->kv = Status::KYC_UNVERIFIED;
            if ($user->kyc_data) {
                foreach ($user->kyc_data as $kycData) {
                    if ($kycData->type == 'file') {
                        fileManager()->removeFile(getFilePath('verify') . '/' . $kycData->value);
                    }
                }
            }
            $user->kyc_data = null;
        } else {
            $user->kv = Status::KYC_VERIFIED;
        }
        $user->save();

        $notify[] = ['success', 'User details updated successfully'];
        return back()->withNotify($notify);
    }

    public function addSubBalance(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|gt:0',
            'act'    => 'required|in:add,sub',
            'remark' => 'required|string|max:255',
        ]);

        $user   = User::findOrFail($id);
        $amount = $request->amount;
        $trx    = getTrx();

        $transaction = new Transaction();

        if ($request->act == 'add') {
            $user->balance += $amount;

            $transaction->trx_type = '+';
            $transaction->remark   = 'balance_add';

            $notifyTemplate = 'BAL_ADD';

            $notify[] = ['success', 'Balance added successfully'];
        } else {
            if ($amount > $user->balance) {
                $notify[] = ['error', $user->username . ' doesn\'t have sufficient balance.'];
                return back()->withNotify($notify);
            }

            $user->balance -= $amount;

            $transaction->trx_type = '-';
            $transaction->remark   = 'balance_subtract';

            $notifyTemplate = 'BAL_SUB';
            $notify[]       = ['success', 'Balance subtracted successfully'];
        }

        $user->save();

        $transaction->user_id      = $user->id;
        $transaction->amount       = $amount;
        $transaction->post_balance = $user->balance;
        $transaction->charge       = 0;
        $transaction->trx          = $trx;
        $transaction->details      = $request->remark;
        $transaction->save();

        notify($user, $notifyTemplate, [
            'trx'          => $trx,
            'amount'       => showAmount($amount, currencyFormat: false),
            'remark'       => $request->remark,
            'post_balance' => showAmount($user->balance, currencyFormat: false)
        ]);

        return back()->withNotify($notify);
    }
    //VISA wallet
    public function addSubBalanceVisa(Request $request, $id)
    {   
        
        $request->validate([
            'amount' => 'required|numeric|gt:0',
            'act'    => 'required|in:add,sub',
            'remark' => 'required|string|max:255',
        ]);

        $user   = User::findOrFail($id);
        $amount = $request->amount;
        $trx    = getTrx();

        $transaction = new Transaction();

        if ($request->act == 'add') {
            $user->visa += $amount;
            $transaction->trx_type = '+';
            $transaction->remark   = 'visa_wallet_add';

            $notifyTemplate = 'BAL_ADD';

            $notify[] = ['success', 'VISA wallet added successfully'];
        } else {
            if ($amount > $user->visa) {
                $notify[] = ['error', $user->username . ' doesn\'t have sufficient money is VISA wallet.'];
                return back()->withNotify($notify);
            }

            $user->visa -= $amount;

            $transaction->trx_type = '-';
            $transaction->remark   = 'visa_wallet_subtract';

            $notifyTemplate = 'BAL_SUB';
            $notify[]       = ['success', 'VISA wallet subtracted successfully'];
        }

        $user->save();

        $transaction->user_id      = $user->id;
        $transaction->amount       = $amount;
        $transaction->post_balance = $user->visa;
        $transaction->charge       = 0;
        $transaction->trx          = $trx;
        $transaction->details      = $request->remark;
        $transaction->save();

        notify($user, $notifyTemplate, [
            'trx'          => $trx,
            'amount'       => showAmount($amount, currencyFormat: false),
            'remark'       => $request->remark,
            'post_balance' => showAmount($user->visa, currencyFormat: false)
        ]);

        return back()->withNotify($notify);
    }
    //REPURCHASE wallet
    public function addSubBalanceRepurchase(Request $request, $id)
    {   
        
        $request->validate([
            'amount' => 'required|numeric|gt:0',
            'act'    => 'required|in:add,sub',
            'remark' => 'required|string|max:255',
        ]);

        $user   = User::findOrFail($id);
        $amount = $request->amount;
        $trx    = getTrx();

        $transaction = new Transaction();

        if ($request->act == 'add') {
            $user->product_wallet += $amount;
            $transaction->trx_type = '+';
            $transaction->remark   = 'repurchase_wallet_added';

            $notifyTemplate = 'BAL_ADD';

            $notify[] = ['success', 'Repurchase wallet added successfully'];
        } else {
            if ($amount > $user->product_wallet) {
                $notify[] = ['error', $user->username . ' doesn\'t have sufficient money is Repurchase wallet.'];
                return back()->withNotify($notify);
            }

            $user->product_wallet -= $amount;

            $transaction->trx_type = '-';
            $transaction->remark   = 'repurchase_wallet_subtracted';

            $notifyTemplate = 'BAL_SUB';
            $notify[]       = ['success', 'Repurchase wallet subtracted successfully'];
        }

        $user->save();

        $transaction->user_id      = $user->id;
        $transaction->amount       = $amount;
        $transaction->post_balance = $user->product_wallet;
        $transaction->charge       = 0;
        $transaction->trx          = $trx;
        $transaction->details      = $request->remark;
        $transaction->save();

        notify($user, $notifyTemplate, [
            'trx'          => $trx,
            'amount'       => showAmount($amount, currencyFormat: false),
            'remark'       => $request->remark,
            'post_balance' => showAmount($user->product_wallet, currencyFormat: false)
        ]);

        return back()->withNotify($notify);
    }
    //point value
    public function addSubBalancePv(Request $request, $id)
    {   
        //dd($request);
        $request->validate([
            'amount' => 'required|numeric|gt:0',
            'position' => 'required|numeric|gt:0',
            'act'    => 'required|in:add,sub',
            'remark' => 'required|string|max:255',
        ]);
        $user   = User::findOrFail($id);
        $trx    = getTrx();
        $pv = $request->amount;
        $position = $request->position;
        $user_matrix = Matrix::where('user_id', $user->id)->first();

        
        if ($request->act == 'sub') {
            $pos = ($request->position == 1) ? 'pv_left' : 'pv_right';

            if ($pv  > $user_matrix->$pos) {
                $notify[] = ['error', $user->username . ' doesn\'t have sufficient PV inside '.$pos];
                return back()->withNotify($notify);
            }
        }

        
        
         DB::beginTransaction();

        try {
            // create a new instance
            

            $pvLog          = new PvLog();
            $pvLog->user_id = $user->id;
            
            if ($position == 1) {
                if ($request->act == 'add') {
                    $user_matrix->pv_left          += $pv;
                    //$user_matrix->pv_left_pairing  += $pv;
                    $pvLog->trx_type = '+';
                } else {
                    $user_matrix->pv_left          -= $pv;
                    //$user_matrix->pv_left_pairing  -= $pv;
                    $pvLog->trx_type = '-';
                }
                $pvLog->position                = '1';
            } else {
                if ($request->act == 'add') {
                    $user_matrix->pv_right          += $pv;
                    //$user_matrix->pv_right_pairing   += $pv;
                    $pvLog->trx_type = '+';
                } else{
                    $user_matrix->pv_right          -= $pv;
                    //$user_matrix->pv_right_pairing  -= $pv;
                    $pvLog->trx_type = '-';
                }
                $pvLog->position                = '2';
                
            }

            $user_matrix->save();

            $pvLog->amount   = $pv;
            $pvLog->details  = $request->remark;
            $pvLog->save();

            $details = ($request->act == 'add') ? 'added' : 'subtracted';

            $notify[] = ['success', 'PV '.$details.' successfully'];

        DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            //throw $e;
            $notify[]       = ['error', 'System error contact Programmer  Error Code:AD120 ::'.$e];       
        }

        return back()->withNotify($notify);
    }


    //pairing point value
    public function addSubBalancePvpairing(Request $request, $id)
    {   
       // dd($request);
        $request->validate([
            'amount' => 'required|numeric|gt:0',
            'position' => 'required|numeric|gt:0',
            'act'    => 'required|in:add,sub',
            'remark' => 'required|string|max:255',
        ]);
        $user   = User::findOrFail($id);
        $trx    = getTrx();
        $pv = $request->amount;
        $position = $request->position;
        $user_matrix = Matrix::where('user_id', $user->id)->first();

        
        if ($request->act == 'sub') {
            $pos = ($request->position == 1) ? 'pv_left_pairing' : 'pv_right_pairing';

            if ($pv  > $user_matrix->$pos) {
                $notify[] = ['error', $user->username . ' doesn\'t have sufficient PV inside '.$pos];
                return back()->withNotify($notify);
            }
        }

        
        
         DB::beginTransaction();

        try {
            // create a new instance
            

            $pvLog          = new PvLog();
            $pvLog->user_id = $user->id;
            
            if ($position == 1) {
                if ($request->act == 'add') {
                   // $user_matrix->pv_left          += $pv;
                    $user_matrix->pv_left_pairing  += $pv;
                    $pvLog->trx_type = '+';
                } else {
                   // $user_matrix->pv_left          -= $pv;
                    $user_matrix->pv_left_pairing  -= $pv;
                    $pvLog->trx_type = '-';
                }
                $pvLog->position                = '1';
            } else {
                if ($request->act == 'add') {
                    //$user_matrix->pv_right          += $pv;
                    $user_matrix->pv_right_pairing   += $pv;
                    $pvLog->trx_type = '+';
                } else{
                    //$user_matrix->pv_right          -= $pv;
                    $user_matrix->pv_right_pairing  -= $pv;
                    $pvLog->trx_type = '-';
                }
                $pvLog->position                = '2';
                
            }

            $user_matrix->save();

            $pvLog->amount   = $pv;
            $pvLog->details  = $request->remark;
            $pvLog->save();

            $details = ($request->act == 'add') ? 'added' : 'subtracted';

            $notify[] = ['success', 'Pairing PV '.$details.' successfully'];

        DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            //throw $e;
            $notify[]       = ['error', 'System error contact Programmer  Error Code:AD120 ::'.$e];       
        }

        return back()->withNotify($notify);
    }
    
    

    public function login($id)
    {
        Auth::loginUsingId($id);
        return to_route('user.home');
    }

    public function status(Request $request, $id)
    {
        $user = User::findOrFail($id);
        if ($user->status == Status::USER_ACTIVE) {
            $request->validate([
                'reason' => 'required|string|max:255'
            ]);
            $user->status     = Status::USER_BAN;
            $user->ban_reason = $request->reason;
            $notify[]         = ['success', 'User banned successfully'];
        } else {
            $user->status     = Status::USER_ACTIVE;
            $user->ban_reason = null;
            $notify[]         = ['success', 'User unbanned successfully'];
        }
        $user->save();
        return back()->withNotify($notify);
    }


    public function showNotificationSingleForm($id)
    {
        $user = User::findOrFail($id);
        if (!gs('en') && !gs('sn') && !gs('pn')) {
            $notify[] = ['warning', 'Notification options are disabled currently'];
            return to_route('admin.users.detail', $user->id)->withNotify($notify);
        }
        $pageTitle = 'Send Notification to ' . $user->username;
        return view('admin.users.notification_single', compact('pageTitle', 'user'));
    }

    public function sendNotificationSingle(Request $request, $id)
    {
        $request->validate([
            'message' => 'required',
            'via'     => 'required|in:email,sms,push',
            'subject' => 'required_if:via,email,push',
            'image'   => ['nullable', 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
        ]);

        if (!gs('en') && !gs('sn') && !gs('pn')) {
            $notify[] = ['warning', 'Notification options are disabled currently'];
            return to_route('admin.dashboard')->withNotify($notify);
        }

        $imageUrl = null;
        if ($request->via == 'push' && $request->hasFile('image')) {
            $imageUrl = fileUploader($request->image, getFilePath('push'));
        }

        $template = NotificationTemplate::where('act', 'DEFAULT')->where($request->via . '_status', Status::ENABLE)->exists();
        if (!$template) {
            $notify[] = ['warning', 'Default notification template is not enabled'];
            return back()->withNotify($notify);
        }

        $user = User::findOrFail($id);
        notify($user, 'DEFAULT', [
            'subject' => $request->subject,
            'message' => $request->message,
        ], [$request->via], pushImage: $imageUrl);
        $notify[] = ['success', 'Notification sent successfully'];
        return back()->withNotify($notify);
    }

    public function showNotificationAllForm()
    {
        if (!gs('en') && !gs('sn') && !gs('pn')) {
            $notify[] = ['warning', 'Notification options are disabled currently'];
            return to_route('admin.dashboard')->withNotify($notify);
        }

        $notifyToUser = User::notifyToUser();
        $users        = User::active()->count();
        $pageTitle    = 'Notification to Verified Users';

        if (session()->has('SEND_NOTIFICATION') && !request()->email_sent) {
            session()->forget('SEND_NOTIFICATION');
        }

        return view('admin.users.notification_all', compact('pageTitle', 'users', 'notifyToUser'));
    }

    public function sendNotificationAll(Request $request)
    {
        $request->validate([
            'via'                          => 'required|in:email,sms,push',
            'message'                      => 'required',
            'subject'                      => 'required_if:via,email,push',
            'start'                        => 'required|integer|gte:1',
            'batch'                        => 'required|integer|gte:1',
            'being_sent_to'                => 'required',
            'cooling_time'                 => 'required|integer|gte:1',
            'number_of_top_deposited_user' => 'required_if:being_sent_to,topDepositedUsers|integer|gte:0',
            'number_of_days'               => 'required_if:being_sent_to,notLoginUsers|integer|gte:0',
            'image'                        => ["nullable", 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
        ], [
            'number_of_days.required_if'               => "Number of days field is required",
            'number_of_top_deposited_user.required_if' => "Number of top deposited user field is required",
        ]);

        if (!gs('en') && !gs('sn') && !gs('pn')) {
            $notify[] = ['warning', 'Notification options are disabled currently'];
            return to_route('admin.dashboard')->withNotify($notify);
        }


        $template = NotificationTemplate::where('act', 'DEFAULT')->where($request->via . '_status', Status::ENABLE)->exists();
        if (!$template) {
            $notify[] = ['warning', 'Default notification template is not enabled'];
            return back()->withNotify($notify);
        }

        if ($request->being_sent_to == 'selectedUsers') {
            if (session()->has("SEND_NOTIFICATION")) {
                $request->merge(['user' => session()->get('SEND_NOTIFICATION')['user']]);
            } else {
                if (!$request->user || !is_array($request->user) || empty($request->user)) {
                    $notify[] = ['error', "Ensure that the user field is populated when sending an email to the designated user group"];
                    return back()->withNotify($notify);
                }
            }
        }

        $scope     = $request->being_sent_to;
        $userQuery = User::oldest()->active()->$scope();

        if (session()->has("SEND_NOTIFICATION")) {
            $totalUserCount = session('SEND_NOTIFICATION')['total_user'];
        } else {
            $totalUserCount = (clone $userQuery)->count() - ($request->start - 1);
        }


        if ($totalUserCount <= 0) {
            $notify[] = ['error', "Notification recipients were not found among the selected user base."];
            return back()->withNotify($notify);
        }


        $imageUrl = null;

        if ($request->via == 'push' && $request->hasFile('image')) {
            if (session()->has("SEND_NOTIFICATION")) {
                $request->merge(['image' => session()->get('SEND_NOTIFICATION')['image']]);
            }
            if ($request->hasFile("image")) {
                $imageUrl = fileUploader($request->image, getFilePath('push'));
            }
        }

        $users = (clone $userQuery)->skip($request->start - 1)->limit($request->batch)->get();

        foreach ($users as $user) {
            notify($user, 'DEFAULT', [
                'subject' => $request->subject,
                'message' => $request->message,
            ], [$request->via], pushImage: $imageUrl);
        }

        return $this->sessionForNotification($totalUserCount, $request);
    }


    private function sessionForNotification($totalUserCount, $request)
    {
        if (session()->has('SEND_NOTIFICATION')) {
            $sessionData                = session("SEND_NOTIFICATION");
            $sessionData['total_sent'] += $sessionData['batch'];
        } else {
            $sessionData               = $request->except('_token');
            $sessionData['total_sent'] = $request->batch;
            $sessionData['total_user'] = $totalUserCount;
        }

        $sessionData['start'] = $sessionData['total_sent'] + 1;

        if ($sessionData['total_sent'] >= $totalUserCount) {
            session()->forget("SEND_NOTIFICATION");
            $message = ucfirst($request->via) . " notifications were sent successfully";
            $url     = route("admin.users.notification.all");
        } else {
            session()->put('SEND_NOTIFICATION', $sessionData);
            $message = $sessionData['total_sent'] . " " . $sessionData['via'] . "  notifications were sent successfully";
            $url     = route("admin.users.notification.all") . "?email_sent=yes";
        }
        $notify[] = ['success', $message];
        return redirect($url)->withNotify($notify);
    }

    public function countBySegment($methodName)
    {
        return User::active()->$methodName()->count();
    }

    public function list()
    {
        $query = User::active();

        if (request()->search) {
            $query->where(function ($q) {
                $q->where('email', 'like', '%' . request()->search . '%')->orWhere('username', 'like', '%' . request()->search . '%');
            });
        }
        $users = $query->orderBy('id', 'desc')->paginate(getPaginate());
        return response()->json([
            'success' => true,
            'users'   => $users,
            'more'    => $users->hasMorePages()
        ]);
    }

    public function notificationLog($id)
    {
        $user      = User::findOrFail($id);
        $pageTitle = 'Notifications Sent to ' . $user->username;
        $logs      = NotificationLog::where('user_id', $id)->with('user')->orderBy('id', 'desc')->paginate(getPaginate());
        return view('admin.reports.notification_history', compact('pageTitle', 'logs', 'user'));
    }

    public function tree($username)
    {

        $user = User::where('username', $username)->first();

        if ($user) {
            $tree      = showTreePage($user->id);
            $pageTitle = "Tree of " . $user->fullname;
            return view('admin.users.tree', compact('tree', 'pageTitle'));
        }

        $notify[] = ['error', 'Tree Not Found!!'];
        return redirect()->route('admin.dashboard')->withNotify($notify);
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
            return view('admin.users.tree', compact('tree', 'pageTitle'));
        }

        $notify[] = ['error', 'Tree Not Found !'];
        return redirect()->route('admin.dashboard')->withNotify($notify);
    }

    
    public function userRef($id)
    {
        $user      = User::findOrFail($id);
        $pageTitle = 'Referred By ' . $user->username;
        $users     = User::searchable(['username', 'email'])->where('ref_by', $id)->latest()->paginate(getPaginate());
        return view('admin.users.list', compact('pageTitle', 'users'));
    }

    /**
     * Flat paginated list of the entire binary network in BFS order,
     * starting from the root matrix node (the user with no matrix parent).
     *
     * BFS uses users.pos_id (binary placement parent FK) so only one DB
     * query is needed per tree level — no recursive CTE required.
     */
    public function binaryList(Request $request)
    {
        $pageTitle  = 'Binary Network List';
        $searchRoot = null; // non-null when a username/email search re-rooted the tree

        // ── Resolve the root user ────────────────────────────────────────
        if ($request->filled('search')) {
            $term = trim($request->search);

            // Email: first occurrence on the users table
            // Username: exact match
            $searchRoot = str_contains($term, '@')
                ? User::where('email', $term)->orderBy('id')->first()
                : User::where('username', $term)->first();
        }

        // Default root: the user_id of the very first row in the matrices table
        $rootUser = $searchRoot ?? (function () {
            $first = Matrix::orderBy('id')->first();
            return $first ? User::find($first->user_id) : null;
        })();

        if (!$rootUser) {
            $users      = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15);
            $levelMap   = [];
            $totalCount = 0;
            return view('admin.users.binary-list', compact('pageTitle', 'users', 'levelMap', 'totalCount', 'searchRoot'));
        }

        // ── BFS downward from rootUser via users.pos_id ──────────────────
        // Root itself is level 0 and included in the list
        $orderedIds = [$rootUser->id];
        $levelMap   = [$rootUser->id => 0];
        $queue      = [$rootUser->id];

        while (!empty($queue)) {
            $children = User::whereIn('pos_id', $queue)
                ->select('id', 'pos_id')
                ->get();

            if ($children->isEmpty()) {
                break;
            }

            $queue = [];
            foreach ($children as $child) {
                $orderedIds[]         = $child->id;
                $levelMap[$child->id] = ($levelMap[$child->pos_id] ?? 0) + 1;
                $queue[]              = $child->id;
            }
        }

        $totalCount = count($orderedIds);

        // ── Manual pagination (preserves BFS order) ──────────────────────
        $perPage = 15;
        $page    = max(1, (int) $request->get('page', 1));
        $pageIds = array_slice($orderedIds, ($page - 1) * $perPage, $perPage);

        $pageUsersById = User::whereIn('id', $pageIds)
            ->with(['plan', 'userMatrix'])
            ->get()
            ->keyBy('id');

        $pageItems = collect($pageIds)
            ->map(fn ($id) => $pageUsersById->get($id))
            ->filter();

        $users = new \Illuminate\Pagination\LengthAwarePaginator(
            $pageItems,
            $totalCount,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.users.binary-list', compact('pageTitle', 'users', 'levelMap', 'totalCount', 'searchRoot'));
    }


    public function matchingUpdate(Request $request)
    {
        $request->validate([
            'bv_price' => 'required|min:0',
            'total_bv' => 'required|min:0|integer',
            'max_bv'   => 'required|min:0|integer',
        ]);

        if ($request->matching_bonus_time == 'daily') {
            $when = $request->daily_time;
        } elseif ($request->matching_bonus_time == 'weekly') {
            $when = $request->weekly_time;
        } elseif ($request->matching_bonus_time == 'monthly') {
            $when = $request->monthly_time;
        }

        $setting                      = gs();
        $setting->bv_price            = $request->bv_price;
        $setting->total_bv            = $request->total_bv;
        $setting->max_bv              = $request->max_bv;
        $setting->cary_flash          = $request->cary_flash;
        $setting->matching_bonus_time = $request->matching_bonus_time;
        $setting->matching_when       = $when;
        $setting->save();

        $notify[] = ['success', 'Matching bonus has been updated.'];
        return back()->withNotify($notify);
    }
}
