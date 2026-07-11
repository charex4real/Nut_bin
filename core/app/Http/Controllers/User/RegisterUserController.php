<?php

namespace App\Http\Controllers\User;
use App\Http\Controllers\Controller;

use App\Models\User;
use App\Models\Plan;
use App\Models\BvLog;
use App\Models\PvLog;
use App\Models\Order;
use App\Lib\Intended;
use App\Models\Matrix;
use App\Models\Deposit;
use App\Models\Product;
use App\Models\UserLogin;
use App\Models\Transaction;

use App\Models\UserExtra;
use App\Constants\Status;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\AdminNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;

use Illuminate\Validation\Rules\Password;
use Illuminate\Foundation\Auth\RegistersUsers;
use App\Services\MatrixPlacementService;
use Illuminate\Http\JsonResponse; // Optional, for type hinting

use Illuminate\Support\Facades\Validator; // If using the Validator facade




class RegisterUserController extends Controller
{
    use RegistersUsers;

    
    public function __construct(MatrixPlacementService $matrixService)
    {   
        parent::__construct();
        $this->matrixService = $matrixService;
    }
    public function showUserForm1(){


        //$matrix = Matrix::where('user_id', 2)->first();
        //dd($matrix);

        $pageTitle = "Register Downline";
        $user = auth()->user();
        $plans     = Plan::orderBy('price', 'asc')->active()->get();
        $info       = json_decode(json_encode(getIpInfo()), true);
        $mobileCode = @implode(',', $info['code']);
        $countries  = json_decode(file_get_contents(resource_path('views/partials/country.json')));


        Intended::identifyRoute();


        return view('Template::user.add_user1', compact('pageTitle','user','plans',  'countries', 'mobileCode'));
    }
    
    public function submitUserForm1 (Request $request){
        
        //dd($request);
        $this->validator($request->all())->validate();
        $plan = Plan::active()->where('id', $request->plan_id)->find($request->plan_id);

        if (!$plan) {
            $notify[] = ['error', 'The Project is currently unavailable'];
            return back()->withNotify($notify)->withInput($request->all());
        }

        $user       = auth()->user();
        $trx        = getTrx(20);
        $general    = gs();

        if (!$general->registration) {
            $notify[] = ['error', 'Registration disabble by admin'];
            return back()->withNotify($notify)->withInput($request->all());
        }

        if ($user->visa < $plan->price) {
            $notify[] = ['error', 'Insufficient Balance'];
            return back()->withNotify($notify)->withInput($request->all());
        }

        if (preg_match("/[^A-Za-z0-9_]/", trim($request->username))) {
            $notify[] = ['info', 'Username can contain only Big/small letters, numbers and underscore.'];
            $notify[] = ['error', 'No special character or space.'];
            return back()->withNotify($notify)->withInput($request->all());
        }
        if (preg_match("/[^0-2]/", $request->position)) {
                $notify[] = ['error', 'Position is invalid.'];
                return back()->withNotify($notify)->withInput($request->all());
        }
          
        if (preg_match("/[^a-zA-Z0-9_]/", $request->parent)) {
            $notify[] = ['error', 'No special character or space  in Parent name.'];
            return back()->withNotify($notify)->withInput($request->all());
        }

        if (preg_match("/[^a-zA-Z0-9_]/", $request->sponsor)) {
            $notify[] = ['error', 'No special character or space  in Sponsor name.'];
            return back()->withNotify($notify)->withInput($request->all());
        }
        

        //$request->session()->regenerateToken();

        if (!verifyCaptcha()) {
            $notify[] = ['error', 'Invalid captcha provided'];
            return back()->withNotify($notify);
        }

        //check is placement() position is free
        
        $parent = User::where('username', $request->parent)->first();
        $sponsor = User::where('username', $request->sponsor)->first();

        if(!$parent){
            $notify[] = ['error', 'Placement is not in the network..'];
                return back()->withNotify($notify)->withInput($request->all());
        }
        if(!$sponsor){
            $notify[] = ['error', 'Sponsor is not in the network..'];
                return back()->withNotify($notify)->withInput($request->all());
        }

        // Fetch the sponsor  matrix
        $user_sponsor_matrix = Matrix::where('user_id', $sponsor->id)->first();

         // Fetch the palcement  matrix
        $user_parent_matrix = Matrix::where('user_id', $parent->id)->first();
        

        //Getting possition and pos set.
        $position  = ($request->position == 1) ? 'left' : 'right';
        $pos = (int)$request->position;
        
       
        if (!$user_parent_matrix) {
           $notify[] = ['error', 'Placement do not exist.'];
            return back()->withNotify($notify)->withInput($request->all());
        }
        if (!$user_sponsor_matrix) {
           $notify[] = ['error', 'Sponsor do not exist.'];
            return back()->withNotify($notify)->withInput($request->all());
        }


        if ($user_parent_matrix->$position != 0) {
            $notify[] = ['error', 'Placement  (parent) position not free'];
            return back()->withNotify($notify)->withInput($request->all());
        }
        //dd($pos);

        // check is the palcement username is your downline as Binary matrix does not all board crossing.

        //checkDownline_new(Matrix $sponsor_matrix, Matrix $user_placement_matrix)
        if(!$this->checkDownline_new($user_sponsor_matrix,  $user_parent_matrix)){
            $notify[] = ['error', 'Placement is  not on the Sponsor tree.'];
            return back()->withNotify($notify)->withInput($request->all());
        } 

        

        /*
        if (!$this->hasAvailableSlot($user_parent_matrix)){
            $notify[] = ['error', 'Placement (parent) position  not free CODE 102'];
            return back()->withNotify($notify)->withInput($request->all());
        }
        */


        
        DB::beginTransaction();

        try {
            // create a new instance
            
 
            // 
            $newUser  = new User();
            $newUser->ref_by       = $sponsor->id;
            $newUser->position  = $request->position;
            $newUser->pos_id       = $parent->id;
            
            //plan input
            $newUser->plan_id      = $plan->id;
            $newUser->total_invest = $plan->price;
            // let credit the  new user product_wallet so the user can purcase product with it.
            if ($user->id != 2) {
                $newUser->product_wallet = $plan->cash_back;
            }else{
                $newUser->product_wallet = 0;
            }

            //location
            $newUser->address      = $request->address;
            $newUser->city         = $request->city;
            $newUser->state        = $request->state;
            $newUser->country_name = @$request->country;
            $newUser->dial_code    = $request->mobile_code;
            $newUser->country_code = $request->country_code;
            $newUser->mobile       = $request->mobile;
            // transaction 
            $newUser->trx          =    $trx;
            $newUser->balance     = 0;

            // bio data 
            $newUser->username     = $request->username;
            $newUser->sex     = $request->sex;
            $newUser->email     = $request->email;
            $newUser->firstname = $request->firstname; 
            $newUser->lastname  =  $request->lastname;
            $newUser->password  = Hash::make($request->password);

            //KYC settings
            $newUser->kv = $general->kv ? Status::NO : Status::YES;
            $newUser->ev = $general->ev ? Status::NO : Status::YES;
            $newUser->sv = $general->sv ? Status::NO : Status::YES;
            $newUser->ts = Status::DISABLE;
            $newUser->tv = Status::ENABLE;

            $newUser->profile_complete = Status::YES;
            $newUser->save();

            if ($user->id != 2) {
              
                // register the cash Back money in transaction
                cashBackTransaction($newUser, $trx, $plan->cash_back);
            }



            //Deduct the money from this user
            
            
            $user->visa      -= $plan->price;
            $user->save();
            // send the transaction to method
            
            $dets = 'Registration Debit on ' . $plan->name.' projects';
            $remark = 'Registration_debit'; 

            planTransaction($user, $plan, $trx, $dets, '-', $remark);
            // $user is use here to help debit this account. from this point it will not be use again. we will switch to $sponsor 
            // check if position is available
            //Update the parent matrix.
           
            // Note: $position and $pos has been declared earlier

            $user_parent_matrix->$position = $newUser->id;
            $user_parent_matrix->save();
                

            $this->userSaveInAdminNotification($newUser);
            $this->userbrowserSetting($newUser);
            //$this->registeredUserExtra($newUser);
            
            $this->createMatrix($newUser, $parent->id, $pos);
            $user_parent_matrix = Matrix::where('user_id', $parent->id)->first();

            // plan updates
            // register the projects plan in transaction
            $detailss = 'You have subscribe to  ' . $plan->name.' projects';
            $remarks = 'new_user';
            planTransaction($newUser, $plan, $trx, $detailss, '-', $remarks);

            //updatePaidCount($newUser->id);
            $details = $newUser->username . ' Subscribed to ' . $plan->name . ' Project.';


            //updateBV($newUser->id, $plan->bv, $details);
            //To be scrab soon
            // nutry02 account is used by admin as manual registration
            if ($user->id != 2) {
                
                // Important
                $this->updatePVNew($plan, $parent->id, $pos, $details);
    
    
                // Direct referral commission
                // this user is the Direct referral to the new user we just registered
                $this->directCommission($sponsor, $plan, $trx, $newUser->username);
    
                // Inderect referral commission
                // check if second generation exist
                if ($sponsor->ref_by) {
                   $this->indirectCommission($plan, $sponsor->ref_by, $trx, $newUser->username);
                }
            }

            $notify[] = ['success', 'Purchased ' . $plan->name . ' successfully'];

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
            $notify[] = ['error', 'Please refresh your browser and try again'];
               
        }

        return back()->withNotify($notify)->withInput($request->all());


    }

    public function showUserForm(Request $request, $id = 0, $indics = false){


        //$matrix = Matrix::where('user_id', 2)->first();
        //dd($matrix);
        
        $pageTitle = "Register Downline";
        $user = auth()->user();
        $plans     = Plan::orderBy('price', 'asc')->active()->get();
        $info       = json_decode(json_encode(getIpInfo()), true);
        $mobileCode = @implode(',', $info['code']);
        $countries  = json_decode(file_get_contents(resource_path('views/partials/country.json')));
        Intended::identifyRoute();
        
        $id = (int)$id;
        $placement = $pos = $vvlue =0;
        if ($indics && $id) {
            $placement_user = User::findOrFail($id);
            $placement = $placement_user->username;
            $pos = $indics;

            $vvlue = ($indics == 'left') ? 1 : 2;
        } 
        return view('Template::user.add_user', compact('pageTitle','user','plans',  'countries', 'mobileCode', 'placement', 'pos', 'vvlue'));
    }
    // validate the user post
    protected function validator(array $data)
    {
        $passwordValidation = Password::min(6);

        if (gs('secure_password')) {
            $passwordValidation = $passwordValidation->mixedCase()->numbers()->symbols()->uncompromised();
        }

        //$countryData  = (array)json_decode(file_get_contents(resource_path('views/partials/country.json')));
        //$countryCodes = implode(',', array_keys($countryData));
        //$mobileCodes  = implode(',', array_column($countryData, 'dial_code'));
        //$countries    = implode(',', array_column($countryData, 'country'));

        $validate     = Validator::make($data, [
            
                'parent' => 'required',
                'sponsor' => 'required',
                'plan_id' => 'required|numeric',
                'position' => 'required|numeric',
                'firstname' => 'required',
                'lastname'  => 'required',
                'username'     => 'required|unique:users|min:6',
                //'country_code' => 'required|in:' . $countryCodes,
                'country'      => 'required|string',
                'mobile'  => 'required|numeric',
            
                'address'     => 'required|string',
                'state'     => 'required|string',
                'city'     => 'required|string',
                'email'     => 'required|string|email',
                'password'  => ['required', 'confirmed', $passwordValidation],
                'captcha'   => 'sometimes|required'
            ], [
                'firstname.required' => 'The first name field is required',
                'lastname.required' => 'The last name field is required'
        ]);
        return $validate;
    }

    public function submitUserForm (Request $request){
      
        $validator = $request->validate([
                'parent' => 'required',
                'sponsor' => 'required',
                'plan_id' => 'required|numeric',
                'position' => 'required|numeric',
                'sex' => 'required|string',
                'firstname' => 'required|string',
                'lastname'  => 'required|string',
                'username'     => 'required|unique:users|min:4',
                'country'      => 'required|string',
                'mobile'  => 'required|numeric',
                'address'     => 'required|string',
                'state'     => 'required|string',
                'city'     => 'required|string',
                'email'     => 'required|string|email',
                'password'  =>  'required|string'
        ]);

        /*
        if (preg_match("/[^A-Za-z0-9_]/", trim($request->username))) {
            return response()->json([
                'success' => false,
                'message' => 'Username can contain only Big or small letters, numbers and underscore.',
                'errors' => $validator->errors()
            ], 422);
        }
        if (preg_match("/[^0-2]/", $request->position)) {
            return response()->json([
                'success' => false,
                'message' => 'Position is invalid.',
                'errors' => $validator->errors()
            ], 422);
        }
          
        if (preg_match("/[^a-zA-Z0-9_]/", $request->parent)) {
            
            return response()->json([
                'success' => false,
                'message' => 'No special character or space  in Parent name.',
                'errors' => $validator->errors()
            ], 422);
        }

        if (preg_match("/[^a-zA-Z0-9_]/", $request->sponsor)) {
            return response()->json([
                'success' => false,
                'message' => 'No special character or space  in Sponsor name.',
                'errors' => $validator->errors()
            ], 422);
        }
 

        if (preg_match("/[^A-Za-z0-9_]/", trim($request->firstname))) {
            return response()->json([
                'success' => false,
                'message' => 'firstname can contain only Big or small letters, numbers and underscore.',
                'errors' => $validator->errors()
            ], 422);

        }
        if (preg_match("/[^A-Za-z0-9_]/", trim($request->lastname))) {
            return response()->json([
                'success' => false,
                'message' => 'lastname can contain only Big or small letters, numbers and underscore.',
                'errors' => $validator->errors()
            ], 422);

        }
        */
        $plan = Plan::active()->where('id', $request->plan_id)->find($request->plan_id);

        if (!$plan) {
            return response()->json([
                'success' => false,
                'message' => 'The Project is currently unavailable',
                'errors' => $validator->errors()
            ], 422);
        }

        $user       = auth()->user();
        $trx        = getTrx(20);
        $general    = gs();

        if (!$general->registration) {
            return response()->json([
                'success' => false,
                'message' => 'Registration disabble by admin.',
                'errors' => $validator->errors()
            ], 422);
        }

        if ($user->visa < $plan->price) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient Balance.',
                'errors' => $validator->errors()
            ], 422);
        }

        
        
        
        //$request->session()->regenerateToken();

        if (!verifyCaptcha()) {
            
            return response()->json([
                'success' => false,
                'message' => 'Invalid captcha provided',
                'errors' => $validator->errors()
            ], 422);
        }

        //check is placement() position is free
        
        $parent = User::where('username', $request->parent)->first();
        $sponsor = User::where('username', $request->sponsor)->first();

        if(!$parent){
            return response()->json([
                'success' => false,
                'message' => 'Placement is not in the network',
                'errors' => $validator->errors()
            ], 422);
        }
        if(!$sponsor){
            return response()->json([
                'success' => false,
                'message' => 'Sponsor is not in the network',
                'errors' => $validator->errors()
            ], 422);
        }

        // Fetch the sponsor  matrix
        $user_sponsor_matrix = Matrix::where('user_id', $sponsor->id)->first();

         // Fetch the palcement  matrix
        $user_parent_matrix = Matrix::where('user_id', $parent->id)->first();
        

        //Getting possition and pos set.
        $position  = ($request->position == 1) ? 'left' : 'right';
        $pos = (int)$request->position;
        
       
        if (!$user_parent_matrix) {
        
            return response()->json([
                'success' => false,
                'message' => 'Placement do not exist.',
                'errors' => $validator->errors()
            ], 422);
        }
        if (!$user_sponsor_matrix) {
           
            return response()->json([
                'success' => false,
                'message' => 'Sponsor do not exist.',
                'errors' => $validator->errors()
            ], 422);
        }


        if ($user_parent_matrix->$position != 0) {
            return response()->json([
                'success' => false,
                'message' => 'Placement position is not free',
                'errors' => $validator->errors()
            ], 422);
        }
        //dd($request);
        
        // check is the palcement username is your downline as Binary matrix does not all board crossing.

        //checkDownline_new(Matrix $sponsor_matrix, Matrix $user_placement_matrix)
        if(!$this->checkDownline_new($user_sponsor_matrix,  $user_parent_matrix)){
            return response()->json([
                'success' => false,
                'message' => 'Placement is  not on the Sponsor tree.',
                'errors' => $validator->errors()
            ], 422);
        } 


        //dd($request);

        DB::beginTransaction();

        try {
            // create a new instance
            
 
            // 
            $newUser  = new User();
            $newUser->ref_by       = $sponsor->id;
            $newUser->position  = $request->position;
            $newUser->pos_id       = $parent->id;
            
            //plan input
            $newUser->plan_id      = $plan->id;
            $newUser->total_invest = $plan->price;
            // let credit the  new user product_wallet so the user can purcase product with it.
            
            if ($user->id != 2) {
                $newUser->product_wallet = $plan->cash_back;
            }else{
                $newUser->product_wallet = 0;
            }
            //location
            $newUser->address      = $request->address;
            $newUser->city         = $request->city;
            $newUser->state        = $request->state;
            $newUser->country_name = @$request->country;
            $newUser->dial_code    = $request->mobile_code;
            $newUser->country_code = $request->country_code;
            $newUser->mobile       = $request->mobile;
            // transaction 
            $newUser->trx          =    $trx;
            $newUser->balance     = 0;

            // bio data 
            $newUser->username     = $request->username;
            $newUser->email     = $request->email;
            $newUser->firstname = $request->firstname; 
            $newUser->sex = $request->sex; 
            $newUser->lastname  =  $request->lastname;
            $newUser->password  = Hash::make($request->password);

            //KYC settings
            $newUser->kv = $general->kv ? Status::NO : Status::YES;
            $newUser->ev = $general->ev ? Status::NO : Status::YES;
            $newUser->sv = $general->sv ? Status::NO : Status::YES;
            $newUser->ts = Status::DISABLE;
            $newUser->tv = Status::ENABLE;

            $newUser->profile_complete = Status::YES;
            $newUser->save();

            
            
            if ($user->id != 2) {
              
                // register the cash Back money in transaction
                cashBackTransaction($newUser, $trx, $plan->cash_back);
            }



            //Deduct the money from this user
            
            
            $user->visa      -= $plan->price;
            $user->save();
            // send the transaction to method
            
            $dets = 'Registration Debit on ' . $plan->name.' projects';
            $remark = 'Registration_debit'; 

            planTransaction($user, $plan, $trx, $dets, '-', $remark);
            // $user is use here to help debit this account. from this point it will not be use again. we will switch to $sponsor 
            // check if position is available
            //Update the parent matrix.
           
            // Note: $position and $pos has been declared earlier

            $user_parent_matrix->$position = $newUser->id;
            $user_parent_matrix->save();
                

            $this->userSaveInAdminNotification($newUser);
            $this->userbrowserSetting($newUser);
            //$this->registeredUserExtra($newUser);
            
            $this->createMatrix($newUser, $parent->id, $pos);
            $user_parent_matrix = Matrix::where('user_id', $parent->id)->first();

            // plan updates
            // register the projects plan in transaction
            $detailss = 'You have subscribe to  ' . $plan->name.' projects';
            $remarks = 'new_user';
            planTransaction($newUser, $plan, $trx, $detailss, '-', $remarks);

            //updatePaidCount($newUser->id);
            $details = $newUser->username . ' Subscribed to ' . $plan->name . ' Project.';


            //updateBV($newUser->id, $plan->bv, $details);
            //To be scrab soon
            // nutry02 account is used by admin as manual registration
            if ($user->id != 2) {
                
                // Important
                $this->updatePVNew($plan, $parent->id, $pos, $details);
    
    
                // Direct referral commission
                // this user is the Direct referral to the new user we just registered
                $this->directCommission($sponsor, $plan, $trx, $newUser->username);
    
                // Inderect referral commission
                // check if second generation exist
                if ($sponsor->ref_by) {
                   $this->indirectCommission($plan, $sponsor->ref_by, $trx, $newUser->username);
                }
            }
             DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Registration completed successfully',
                'user_id' => $user->id,
                'redirect_url' => route('user.login') // Optional: redirect after success
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        

             \Log::error('Registration error: ' . $e->getMessage(), [
                'exception' => $e,
                'request_data' => $request->except(['password', 'password_confirmation'])
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Registration failed. Please try again.'
            ], 500);
               
        }

    }

    protected function checkDownline(Matrix $user_parent_matrix):bool
    { 

        $my_matric = Matrix::where('user_id', auth()->id())->first();
        
        $sn = $this->matrixService->listTotalDownline($my_matric); 
        //dd($user_parent_matrix->user_id);
        if ($sn->contains($user_parent_matrix->user_id))
            return true;
        return false;

        //dd($sn);
    
    } //

    protected function checkDownline_new(Matrix $sponsor_matrix, Matrix $user_placement_matrix):bool
    { 

        //$my_matric = Matrix::where('user_id', auth()->id())->first();
        
        $sn = $this->matrixService->listTotalDownline($sponsor_matrix); 
        //dd($user_placement_matrix->user_id);
        if ($sn->contains($user_placement_matrix->user_id))
            return true;
        return false;

        //dd($sn);
    
    }


    protected function updatePVNew(Plan $plan, $user_id, $position, $details){

        /* user_matrix is the parent matrix of the guy that just registered into the system. So our job here it to track all parent upline and credit them thier PV while noting the position of their child placement so we dont credit the wrong position 
            */
        //dd($user_id);
        $pv = $plan->pv;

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

    protected function indirectCommission(Plan $plan, $user_id, $trx, $newUserName){
        // code...
        $details = 'Indirect Referral Commission received from ' .$newUserName.' Subscribed to ' . $plan->name . ' Project.';
        // the gen is from 2nd to 6th gen if available
        // 1% of the price money
        $amount = $plan->indirect;

        $user_2nd = User::find($user_id);

        if ($user_2nd) {
            $user_2nd->indirect += $amount;
            $user_2nd->save();
            inderect_ref_com_trans($user_2nd, $amount, $details, $trx);

            // begin 3rd Gen
            $user_3rd = User::find($user_2nd->ref_by);
        if ($user_3rd) {
            $user_3rd->indirect += $amount;
            $user_3rd->save();
            inderect_ref_com_trans($user_3rd, $amount, $details, $trx);

            // begin 4th Gen
            $user_4th = User::find($user_3rd->ref_by);
        if ($user_4th) {
            $user_4th->indirect += $amount;
            $user_4th->save();
            inderect_ref_com_trans($user_4th, $amount, $details, $trx);

            // begin 4th Gen
            $user_5th = User::find($user_4th->ref_by);
        if ($user_5th) {
            $user_5th->indirect += $amount;
            $user_5th->save();
            inderect_ref_com_trans($user_5th, $amount, $details, $trx);

            // begin 6th Gen
            $user_6th = User::find($user_5th->ref_by);
        if ($user_6th) {
            $user_6th->indirect += $amount;
            $user_6th->save();
            inderect_ref_com_trans($user_6th, $amount, $details, $trx);
           
        }//end of 6th Gen

        }//end of 5th Gen

        }//end of 4th Gen

        }//end of 3rd Gen

        }// end of 2nd Gen

    }
    protected function directCommission(User $user, Plan $plan, $trx, $newUserName){
        // code...
        $amount              = $plan->ref_com;
        $user->direct       += $amount;
        $user->save();

        $details = 'Direct Referral Commission received from ' .$newUserName.' Subscribed to ' . $plan->name . ' Project.';

        $transaction               = new Transaction();
        $transaction->user_id      = $user->id;
        $transaction->amount       = $amount;
        $transaction->charge       = 0;
        $transaction->trx_type     = '+';
        $transaction->details      = $details;
        $transaction->remark       = 'direct_referral_commission';
        $transaction->trx          = $trx;
        $transaction->post_balance = $user->direct;
        $transaction->save();

    }

    protected function updateUserPV(User $user, Plan $plan, $details){
    
    $user_id = $user->id;

    $pv = $plan->pv;
    while ($user_id != "" || $user_id != "0") {
        // check if user exist else break from the while loop
        if (isUserExists($user_id)) {
            // PosID serve as parent.
            $posId = getPositionId($user_id);
            if ($posId == "0") {
                break;
            }

            $posUser = User::find($posId);
            if ($posUser->plan_id) { 

                // check if the user position is left or right. where use this function cause we cannot asertain which user is this.
                $position       = getPositionLocation($user_id); 
                $extra          = UserExtra::where('user_id', $posId)->first();

                $pvLog          = new PvLog();
                $pvLog->user_id = $posId;

                if ($position == 1) {
                    $extra->pv_left  += $pv;
                    $pvLog->position  = '1';
                } else {
                    $extra->pv_right += $pv;
                    $pvLog->position  = '2';
                }
                $extra->save();
                $pvLog->amount   = $pv;
                $pvLog->trx_type = '+';
                $pvLog->details  = $details;
                $pvLog->save();
            }
            $user_id = $posId;
        } else {
            break;
        }
    }
}

    protected function createMatrix(User $user, $parent_id, $position){
        //dd($position);
            
        $matrix = new Matrix();
        $matrix->user_id    = $user->id;
        $matrix->parent_id   = $parent_id;
        $matrix->position  = $position;
        $matrix->is_active = 1;
        $matrix->save();
       
    }

    protected function registeredUserExtra($user)
    {
        $user_extras = new UserExtra();
        $user_extras->user_id = $user->id;
        $user_extras->save();
    }

    protected function userSaveInAdminNotification($user){
        $adminNotification            = new AdminNotification();
        $adminNotification->user_id   = $user->id;
        $adminNotification->title     = 'New member registered';
        $adminNotification->click_url = urlPath('admin.users.detail', $user->id);
        $adminNotification->save();
    }

    protected function userbrowserSetting($user)
    {   
        //Login Log Create
        $ip        = getRealIP();
        $exist     = UserLogin::where('user_ip', $ip)->first();
        $userLogin = new UserLogin();

        if ($exist) {
            $userLogin->longitude    = $exist->longitude;
            $userLogin->latitude     = $exist->latitude;
            $userLogin->city         = $exist->city;
            $userLogin->country_code = $exist->country_code;
            $userLogin->country      = $exist->country;
        } else {
            $info                    = json_decode(json_encode(getIpInfo()), true);
            $userLogin->longitude    = @implode(',', $info['long']);
            $userLogin->latitude     = @implode(',', $info['lat']);
            $userLogin->city         = @implode(',', $info['city']);
            $userLogin->country_code = @implode(',', $info['code']);
            $userLogin->country      = @implode(',', $info['country']);
        }

        $userAgent          = osBrowser();
        $userLogin->user_id = $user->id;
        $userLogin->user_ip = $ip;

        $userLogin->browser = @$userAgent['browser'];
        $userLogin->os      = @$userAgent['os_platform'];
        $userLogin->save();
        
    }

    public function checkUsername(Request $request)
    {
        $validatedData = $request->validate([
            'username' => 'required|string|max:20',
    
        ]);

        if(!$validatedData){
            return response()->json(['success' => false, 'msg' => "<span class='help-block'><strong class='text-danger'>Invalid data </strong></span>"]);
        }
 
        $user = User::where('username', $request->username)->where('status', Status::USER_ACTIVE)->first();  


        
        if ($user) {
            return response()->json(['success' => true, 'msg' => "<span class='help-block'><strong class='text-success'>placements username is int</strong></span>
            <input type='hidden' id='referrer_id' value='$id->id' name='referrer_id'>"]);
        } else {
            return response()->json(['success' => false, 'msg' => "<span class='help-block'><strong class='text-danger'>Referrer username not found</strong></span>"]);
        }
    }

    public function placements(Request $request)
    {
          // Validate the request (optional)
        $validatedData = $request->validate([
            'username' => 'required|string|max:20',
    
        ]);

        if(!$validatedData){
            return response()->json(['success' => false, 'msg' => "<span class='help-block'><strong class='text-danger'>Invalid data </strong></span>"]);
        }
 
        $user = User::where('username', $request->username)->where('status', Status::USER_ACTIVE)->first();

        $pos        = getPosition($user->id, $request->position);
        $join_under = User::find($pos['pos_id']);
        if ($pos['position'] == 1)
            $position = 'Left';
        else {
            $position = 'Right';
        }
        return response()->json(['success' => true, 'msg' => "<span class='help-block'><strong class='text-success'>You are joining under $join_under->username at $position  </strong></span>"]);

 
        if ($user) {
            $stage = Matrix::where('user_id', $user->id)->first(); 

             if(!$stage)
                return response()->json(['success' => false, 'msg' => "<span class='help-block'><strong class='text-danger'>Parent not found or account is inactive</strong></span>"]);

                
            return response()->json(['success' => true, 'msg' => "<span class='help-block'><strong class='text-success'>Parent  matched</strong></span>
            <input type='hidden' id='parent_id' value='$user->id' name='parent_id'>"]);
        } else {
            return response()->json(['success' => false, 'msg' => "<span class='help-block'><strong class='text-danger'>Parent not found or account is inactive</strong></span>"]);
        }
    }

    /**
     * Check if matrix position has available slot
     */
    protected function hasAvailableSlot(Matrix $matrix): bool
    {
        return $matrix->left == 0 || $matrix->right == 0;
    }

    
    public function checkPlacementUser(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:20',
    
        ]);

        $user = User::where('username', $request->username)->first();

        if ($user) {
            //Position
            $matrix = Matrix::where('user_id', $user->id)->first();

            if($matrix) {
                if ($this->hasAvailableSlot($matrix)) {

                    if ($matrix->left == 0 && $matrix->right == 0) {
                        $left = 'Right child';
                        return response()->json(['success' => true, 'msg' => "<span class='help-block'><strong class='text-success'>Left and Right is free</strong></span>"]);
                    }

                   if ($matrix->left == 0) {
                        $left = 'Right child';
                        return response()->json(['success' => true, 'msg' => "<span class='help-block'><strong class='text-success'>Left is free</strong></span>"]);
                    }

                    if ($matrix->right == 0) {
                        $right = 'Left Child';
                        return response()->json(['success' => true, 'msg' => "<span class='help-block'><strong class='text-success'>Right is free. </strong></span>"]);
                    }

                    //return response()->json(['success' => true, 'msg' => $resp ]);
                }else{
                    return response()->json(['success' => false, 'msg' => "<span class='help-block'><strong class='text-danger'> Left and Right is filled</strong></span>"]);
                }          
            }
            
        } 

        return response()->json(['success' => false, 'msg' => "<span class='help-block'><strong class='text-danger'>Placement not found</strong></span>"]);

    }

    public function checkSponsorUser(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:20',
    
        ]);
        $user = User::where('username', $request->username)->first();


        if ($user) {
            return response()->json(['success' => true, 'msg' => "<span class='help-block'><strong class='text-success'>Sponsor found</strong></span>"]);  
        }
        return response()->json(['success' => false, 'msg' => "<span class='help-block'><strong class='text-danger'>Sponsor not found</strong></span>"]);
    }

    public function userPosition(Request $request)
    {

        if (!$request->referrer) {
            return response()->json(['success' => false, 'msg' => "<span class='help-block'><strong class='text-danger'>Inter Referral name first</strong></span>"]);
        }
        if (!$request->position) {
            return response()->json(['success' => false, 'msg' => "<span class='help-block'><strong class='text-danger'>Select your position*</strong></span>"]);
        }
        $user       = User::find($request->referrer);
        $pos        = getPosition($user->id, $request->position);
        $join_under = User::find($pos['pos_id']);
        if ($pos['position'] == 1)
            $position = 'Left';
        else {
            $position = 'Right';
        }
        return response()->json(['success' => true, 'msg' => "<span class='help-block'><strong class='text-success'>You are joining under $join_under->username at $position  </strong></span>"]);
    }


}
