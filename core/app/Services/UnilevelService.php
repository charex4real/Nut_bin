<?php

namespace App\Services;

use App\Models\User;
use App\Models\PvLog;
use App\Models\Order;
use App\Models\Sorder;
use App\Models\Matrix;
use App\Models\Stockist;
use App\Models\Invoice;
use App\Models\Product;
use App\Constants\Status;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\GeneralSetting;
use App\Models\InvoiceRedemption;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
 
class UnilevelService
{

    public function processUserBonus(Product $product, Order $order, $qty)
    {  
        $pv =  $qty * $product->rpbpv;              
        $details = 'Pv gotten from buying '.$qty.' '.$product->name;
        $user = auth()->user();
        $trx =  $order->trx;

        $cash_back = (int)$user->plan->cash_back;
        $ords = (int)$user->total_invoice_redemption;
        $this->rpbPV($user->id, $pv, $trx, $details);                  
        $this->unilevelBonus($user, $product, $qty, $trx);

        setProductCashBackToOne($user);
    }
    
    protected function rpbPV($user_id, $pv, $trx, $details){
        
        $user_matrix = Matrix::where('user_id', $user_id)->first();

            if ($user_matrix) {
                $pvLog          = new PvLog();
                $pvLog->user_id = $user_matrix->user_id;

                //Since the PV is from a product purchase. 
                //we want to allocate it to the highest PV pairing.

                if ($user_matrix->pv_left_pairing > $user_matrix->pv_right_pairing) {
                    $user_matrix->pv_left          += $pv;
                    $user_matrix->pv_left_pairing  += $pv;
                    $pvLog->position                = '1';
                } else {
                    $user_matrix->pv_right          += $pv;
                    $user_matrix->pv_right_pairing  += $pv;
                    $pvLog->position                = '2';
                }

                $user_matrix->save();

                $pvLog->amount   = $pv;
                $pvLog->trx_type = '+';
                $pvLog->details  = $details;
                $pvLog->save();
                
                //$user_id = $user_matrix->parent_id;

            }
            
        // the pv is to be distributed to all the upliner.
       /*
       while($user_id != "0"){
            $user_matrix = Matrix::where('user_id', $user_id)->first();

            if ($user_matrix) {
                $pvLog          = new PvLog();
                $pvLog->user_id = $user_matrix->user_id;

                //Since the PV is from a product purchase. 
                //we want to allocate it to the highest PV pairing.

                if ($user_matrix->pv_left_pairing > $user_matrix->pv_right_pairing) {
                    $user_matrix->pv_left          += $pv;
                    $user_matrix->pv_left_pairing  += $pv;
                    $pvLog->position                = '1';
                } else {
                    $user_matrix->pv_right          += $pv;
                    $user_matrix->pv_right_pairing  += $pv;
                    $pvLog->position                = '2';
                }

                $user_matrix->save();

                $pvLog->amount   = $pv;
                $pvLog->trx_type = '+';
                $pvLog->details  = $details;
                $pvLog->save();
                
                $user_id = $user_matrix->parent_id;

            }else {

                break;
            }
        } 
        */
    }


    protected function unilevelBonus(User $user, Product $product, $quantity, $trx){
        $plan = $user->plan;
        
        switch ($plan->id) {
            case 1:
                //elite plan
                $this->eliteUnilevelBonus($user, $product, $quantity, $trx);
                break;
            case 2:
                //Premium plan
                $this->premiumUnilevelBonus($user, $product, $quantity, $trx);
                break;
            case 3:
                //BIZ PRO plan
                $this->bizProUnilevelBonus($user, $product, $quantity, $trx);
                break;
            case 4:
                //BIZPRENEUR 2 plan
                //dd($plan->id);
                $this->bizPreneur2UnilevelBonus($user, $product, $quantity, $trx);
                break;
            case 5:
                //BIZPRENEUR  plan
                $this->bizpreneurUnilevelBonus($user, $product, $quantity, $trx);
                break;
            case 6:
                //ENHANCED  plan
                $this->enhancedUnilevelBonus($user, $product, $quantity, $trx);
                break;
            case 7:
                //IGNTE  plan
                $this->ignteUnilevelBonus($user, $product, $quantity, $trx);
                break;
                
            default:
                // code...
                break;
        }
       // dd($plan->id);

        //dd($plan);

    }
     ////IGNTE plan
    protected function ignteUnilevelBonus(User $user, Product $product, $quantity, $trx)
    {
        $product_name = $product->name;
        //dd($user);
        //First set the generation bonus

        if ($product->rpbpv == 12) {
            // code...
            $prb  = 300 * $quantity;
            $gen = [];
            $gen[1]  = 300 * $quantity;
            $gen[2]  = 240 * $quantity;
            $gen[3]  = 180 * $quantity;
            $gen[4]  = 180 * $quantity;
            $gen[5]  = 120 * $quantity;
        }else{
            $prb  = 250 * $quantity;
            $gen = [];
            $gen[1]  = 250 * $quantity;
            $gen[2]  = 200 * $quantity;
            $gen[3]  = 150 * $quantity;
            $gen[4]  = 150 * $quantity;
            $gen[5]  = 100 * $quantity;
        
        }
        
        
        

        //allocate the bonus to the user who purchase the goods.
        $user->unilevel_bonus  +=  $prb;
        $user->save();

        $details = 'Unilevel bonus gotten for re-purchasing '.$quantity.' of '.$product_name;
        // record the transaction
        unilevelBonusTransaction($user->id, $user->unilevel_bonus, $prb , $details, $trx);
        // begin calculation for  generation
        $user_id = $user->pos_id;
        if ($user_id != 0) {
            $i = 1;
            while($user_id != "" || $user_id != "0"){
                // the the deliiter
                
                
                $user_matrix = Matrix::where('user_id', $user_id)->first();
                if($user_matrix){
                    $userGen = $user_matrix->user;
                    if ($userGen) {
                        $userGen->unilevel_bonus += $gen[$i];
                        $userGen->save();
                        $des = 'unilevel Bonus bonus gotten from '.$user->username.' re-purchasing '.$quantity.' of '.$product_name;
                        unilevelBonusTransaction($userGen->id, $userGen->unilevel_bonus, $gen[$i] , $des, $trx);
                    } 
                    $user_id = $user_matrix->parent_id;
                }else{
                    break;
                }

                
                //dd($user_id);
                $i++;  // increase the delimiter
                // test if true then terinate the while loop
                if ($i > 5) break;
            }// end while loop
        } // end if loop
        
    }

    ////ENHANCED plan
    protected function enhancedUnilevelBonus(User $user, $product, $quantity, $trx)
    {   
        $product_name = $product->name;
        //First set the generation bonus

        if ($product->rpbpv == 12) {
            // code...
            $prb  = 480 * $quantity;
            $gen = [];
            $gen[1]  = 300 * $quantity;
            $gen[2]  = 240 * $quantity;
            $gen[3]  = 180 * $quantity;
            $gen[4]  = 150 * $quantity;
            $gen[5]  = 120 * $quantity;
            $gen[6]  = 120 * $quantity;
        }else{
            //dd($user);
            //First set the generation bonus
            $prb  = 400 * $quantity;
            $gen = [];
            $gen[1]  = 250 * $quantity;
            $gen[2]  = 200 * $quantity;
            $gen[3]  = 150 * $quantity;
            $gen[4]  = 150 * $quantity;
            $gen[5]  = 100 * $quantity;
            $gen[6]  = 100 * $quantity;
        
        }

        
        
        //allocate the bonus to the user who purchase the goods.
        $user->unilevel_bonus  +=  $prb;
        $user->save();

        $details = 'Unilevel bonus gotten for re-purchasing '.$quantity.' of '.$product_name;
        // record the transaction
        unilevelBonusTransaction($user->id, $user->unilevel_bonus, $prb , $details, $trx);
        // begin calculation for 15 generation
        $user_id = $user->pos_id;
        
        if ($user_id != 0) {
            $i = 1;
            while($user_id != "" || $user_id != "0"){
                // the the deliiter
                
                
                $user_matrix = Matrix::where('user_id', $user_id)->first();
                if($user_matrix){
                    $userGen = $user_matrix->user;
                    if ($userGen) {
                        $userGen->unilevel_bonus += $gen[$i];
                        $userGen->save();
                        $des = 'unilevel Bonus bonus gotten from '.$user->username.' re-purchasing '.$quantity.' of '.$product_name;
                        unilevelBonusTransaction($userGen->id, $userGen->unilevel_bonus, $gen[$i] , $des, $trx);
                    } 
                    $user_id = $user_matrix->parent_id;
                }else{
                    break;
                }

                
                //dd($user_id);
                $i++;  // increase the delimiter
                // test if true then terinate the while loop
                if ($i > 6) break;
            }// end while loop
        } // end if loop
        
    }
    ////BIZPRENEUR plan
    protected function bizpreneurUnilevelBonus(User $user, $product, $quantity, $trx)
    {
        $product_name = $product->name;
        //First set the generation bonus

        if ($product->rpbpv == 12) {
            $prb  = 480 * $quantity;
            $gen = [];
            $gen[1]  = 300 * $quantity;
            $gen[2]  = 240 * $quantity;
            $gen[3]  = 180 * $quantity;
            $gen[4]  = 180 * $quantity;
            $gen[5]  = 120 * $quantity;
            $gen[6]  = 120 * $quantity;
            $gen[7]  = 120 * $quantity;

        }else{
            $prb  = 400 * $quantity;
            $gen = [];
            $gen[1]  = 250 * $quantity;
            $gen[2]  = 200 * $quantity;
            $gen[3]  = 150 * $quantity;
            $gen[4]  = 150 * $quantity;
            $gen[5]  = 100 * $quantity;
            $gen[6]  = 100 * $quantity;
            $gen[7]  = 100 * $quantity;
        }
        
       
        //allocate the bonus to the user who purchase the goods.
        $user->unilevel_bonus  +=  $prb;
        $user->save();

        $details = 'Unilevel bonus gotten for re-purchasing '.$quantity.' of '.$product_name;
        // record the transaction
        unilevelBonusTransaction($user->id, $user->unilevel_bonus, $prb , $details, $trx);
        // begin calculation for 15 generation
        $user_id = $user->pos_id;
        
        if ($user_id != 0) {
            $i = 1;
            while($user_id != "" || $user_id != "0"){
                // the the deliiter
                $user_matrix = Matrix::where('user_id', $user_id)->first();
                if($user_matrix){
                    $userGen = $user_matrix->user;
                    if ($userGen) {
                        $userGen->unilevel_bonus += $gen[$i];
                        $userGen->save();
                        $des = 'unilevel Bonus bonus gotten from '.$user->username.' re-purchasing '.$quantity.' of '.$product_name;
                        unilevelBonusTransaction($userGen->id, $userGen->unilevel_bonus, $gen[$i] , $des, $trx);
                    } 
                    $user_id = $user_matrix->parent_id;
                }else{
                    break;
                }

                
                //dd($user_id);
                $i++;  // increase the delimiter
                // test if true then terinate the while loop
                if ($i > 7) break;
            }// end while loop
        } // end if loop
        
    }


    ////BIZPRENEUR 2 plan
    protected function bizPreneur2UnilevelBonus(User $user, $product, $quantity, $trx)
    {
        
        $product_name = $product->name;
        //First set the generation bonus

        if ($product->rpbpv == 12) {

            //First set the generation bonus
            $prb  = 600 * $quantity;
            $gen = [];
            $gen[1]  = 300 * $quantity;
            $gen[2]  = 240 * $quantity;
            $gen[3]  = 180 * $quantity;
            $gen[4]  = 180 * $quantity;
            $gen[5]  = 120 * $quantity;
            $gen[6]  = 120 * $quantity;
            $gen[7]  = 120 * $quantity;
            $gen[8]  = 60 * $quantity;
            $gen[9]  = 60 * $quantity;

        }else{

            //First set the generation bonus
            $prb  = 500 * $quantity;
            $gen = [];
            $gen[1]  = 250 * $quantity;
            $gen[2]  = 200 * $quantity;
            $gen[3]  = 150 * $quantity;
            $gen[4]  = 150 * $quantity;
            $gen[5]  = 100 * $quantity;
            $gen[6]  = 100 * $quantity;
            $gen[7]  = 100 * $quantity;
            $gen[8]  = 50 * $quantity;
            $gen[9]  = 50 * $quantity; 
        }
    
        //allocate the bonus to the user who purchase the goods.
        $user->unilevel_bonus  +=  $prb;
        $user->save();

        $details = 'Unilevel bonus gotten for re-purchasing '.$quantity.' of '.$product_name;
        // record the transaction
        unilevelBonusTransaction($user->id, $user->unilevel_bonus, $prb , $details, $trx);
        // begin calculation for 15 generation
        $user_id = $user->pos_id;
        
        if ($user_id != 0) {
            $i = 1;
            while($user_id != "" || $user_id != "0"){
                // the the deliiter
                
                
                $user_matrix = Matrix::where('user_id', $user_id)->first();
                if($user_matrix){
                    $userGen = $user_matrix->user;
                    if ($userGen) {
                        $userGen->unilevel_bonus += $gen[$i];
                        $userGen->save();
                        $des = 'unilevel Bonus bonus gotten from '.$user->username.' re-purchasing '.$quantity.' of '.$product_name;
                        unilevelBonusTransaction($userGen->id, $userGen->unilevel_bonus, $gen[$i] , $des, $trx);
                    } 
                    
                    $user_id = $user_matrix->parent_id;
                }else{
                    break;
                }
                //dd($gen[$i]);
                
                //if($i == 3) dd($gen[$i]);
                
                //dd($user_id);
                $i++;  // increase the delimiter
                // test if true then terinate the while loop
                if ($i > 9) break;
            }// end while loop
        } // end if loop
        
        
        
        // dd($user);
    }

    //Biz pro plan
    protected function bizProUnilevelBonus(User $user, $product, $quantity, $trx)
    {
        $product_name = $product->name;
        //First set the generation bonus

        if ($product->rpbpv == 12) {

            $prb  = 600 * $quantity;
            $gen = [];
            $gen[1]  = 300 * $quantity;
            $gen[2]  = 240 * $quantity;
            $gen[3]  = 180 * $quantity;
            $gen[4]  = 180 * $quantity;
            $gen[5]  = 120 * $quantity;
            $gen[6]  = 120 * $quantity;
            $gen[7]  = 120 * $quantity;
            $gen[8]  = 60 * $quantity;
            $gen[9]  = 60 * $quantity;
            $gen[10]  = 60 * $quantity;
            $gen[11]  = 60 * $quantity;

        }else{
            $prb  = 500 * $quantity;
            $gen = [];
            $gen[1]  = 250 * $quantity;
            $gen[2]  = 200 * $quantity;
            $gen[3]  = 150 * $quantity;
            $gen[4]  = 150 * $quantity;
            $gen[5]  = 100 * $quantity;
            $gen[6]  = 100 * $quantity;
            $gen[7]  = 100 * $quantity;
            $gen[8]  = 50 * $quantity;
            $gen[9]  = 50 * $quantity;
            $gen[10]  = 50 * $quantity;
            $gen[11]  = 50 * $quantity;
        }
        
        

        //allocate the bonus to the user who purchase the goods.
        $user->unilevel_bonus  +=  $prb;
        $user->save();

        $details = 'Unilevel bonus gotten for re-purchasing '.$quantity.' of '.$product_name;
        // record the transaction
        unilevelBonusTransaction($user->id, $user->unilevel_bonus, $prb , $details, $trx);
        // begin calculation for 15 generation
        $user_id = $user->pos_id;
        if ($user_id != 0) {
             $i = 1;
            while($user_id != "" || $user_id != "0"){
                // the the deliiter
               
                
                $user_matrix = Matrix::where('user_id', $user_id)->first();
                if($user_matrix){
                    $userGen = $user_matrix->user;
                    if ($userGen) {
                        $userGen->unilevel_bonus += $gen[$i];
                        $userGen->save();
                        $des = 'unilevel Bonus bonus gotten from '.$user->username.' re-purchasing '.$quantity.' of '.$product_name;
                        unilevelBonusTransaction($userGen->id, $userGen->unilevel_bonus, $gen[$i] , $des, $trx);
                    } 
                    $user_id = $user_matrix->parent_id;
                }else{
                    break;
                }

                
                //dd($user_id);
                $i++;  // increase the delimiter
                // test if true then terinate the while loop
                if ($i > 11) break;
            }// end while loop
        } // end if loop
    }

    //premium plan
    protected function premiumUnilevelBonus(User $user, $product, $quantity, $trx)
    {
        $product_name = $product->name;
        //First set the generation bonus

        if ($product->rpbpv == 12) {
            $prb  = 600 * $quantity;
            $gen = [];
            $gen[1]  = 300 * $quantity;
            $gen[2]  = 240 * $quantity;
            $gen[3]  = 180 * $quantity;
            $gen[4]  = 180 * $quantity;
            $gen[5]  = 120 * $quantity;
            $gen[6]  = 120 * $quantity;
            $gen[7]  = 120 * $quantity;
            $gen[8]  = 60 * $quantity;
            $gen[9]  = 60 * $quantity;
            $gen[10]  = 60 * $quantity;
            $gen[11]  = 60 * $quantity;
            $gen[12]  = 60 * $quantity;
            $gen[13]  = 60 * $quantity;
        }else {
            $prb  = 500 * $quantity;
            $gen = [];
            $gen[1]  = 250 * $quantity;
            $gen[2]  = 200 * $quantity;
            $gen[3]  = 150 * $quantity;
            $gen[4]  = 150 * $quantity;
            $gen[5]  = 100 * $quantity;
            $gen[6]  = 100 * $quantity;
            $gen[7]  = 100 * $quantity;
            $gen[8]  = 50 * $quantity;
            $gen[9]  = 50 * $quantity;
            $gen[10]  = 50 * $quantity;
            $gen[11]  = 50 * $quantity;
            $gen[12]  = 50 * $quantity;
            $gen[13]  = 50 * $quantity;
        }
        

        //allocate the bonus to the user who purchase the goods.
        $user->unilevel_bonus  +=  $prb;
        $user->save();

        $details = 'Unilevel bonus gotten for re-purchasing '.$quantity.' of '.$product_name;
        // record the transaction
        unilevelBonusTransaction($user->id, $user->unilevel_bonus, $prb , $details, $trx);
        // begin calculation for 15 generation
        $user_id = $user->pos_id;
        if ($user_id != 0) {
            $i = 1;
            while($user_id != "" || $user_id != "0"){
                // the the deliiter
                
                
                $user_matrix = Matrix::where('user_id', $user_id)->first();
                if($user_matrix){
                    $userGen = $user_matrix->user;
                    if ($userGen) {
                        $userGen->unilevel_bonus += $gen[$i];
                        $userGen->save();
                        $des = 'unilevel Bonus bonus gotten from '.$user->username.' re-purchasing '.$quantity.' of '.$product_name;
                        unilevelBonusTransaction($userGen->id, $userGen->unilevel_bonus, $gen[$i] , $des, $trx);
                    } 
                    $user_id = $user_matrix->parent_id;
                }else{
                    break;
                }

                
                //dd($user_id);
                $i++;  // increase the delimiter
                // test if true then terinate the while loop
                if ($i > 13) break;
            }// end while loop
        } // end if loop
    }

    //Elite Plan
    protected function eliteUnilevelBonus(User $user, $product, $quantity, $trx)
    {
        // $prb  = (((10 * 10) / 100 ) * 500) * $quantity;
        //First set the generation bonus

        $product_name = $product->name;
        //First set the generation bonus

        if ($product->rpbpv == 12) {

            $prb  = 600 * $quantity;
            $gen = [];
            $gen[1]  = 300 * $quantity;
            $gen[2]  = 240 * $quantity;
            $gen[3]  = 180 * $quantity;
            $gen[4]  = 180 * $quantity;
            $gen[5]  = 120 * $quantity;
            $gen[6]  = 120 * $quantity;
            $gen[7]  = 120 * $quantity;
            $gen[8]  = 60 * $quantity;
            $gen[9]  = 60 * $quantity;
            $gen[10]  = 60 * $quantity;
            $gen[11]  = 60 * $quantity;
            $gen[12]  = 60 * $quantity;
            $gen[13]  = 60 * $quantity;
            $gen[14]  = 60 * $quantity;
            $gen[15]  = 60 * $quantity;
        }else{
            $prb  = 500 * $quantity;
            $gen = [];
            $gen[1]  = 250 * $quantity;
            $gen[2]  = 200 * $quantity;
            $gen[3]  = 150 * $quantity;
            $gen[4]  = 150 * $quantity;
            $gen[5]  = 100 * $quantity;
            $gen[6]  = 100 * $quantity;
            $gen[7]  = 100 * $quantity;
            $gen[8]  = 50 * $quantity;
            $gen[9]  = 50 * $quantity;
            $gen[10]  = 50 * $quantity;
            $gen[11]  = 50 * $quantity;
            $gen[12]  = 50 * $quantity;
            $gen[13]  = 50 * $quantity;
            $gen[14]  = 50 * $quantity;
            $gen[15]  = 50 * $quantity;
        }

        //allocate the bonus to the user who purchase the goods.
        $user->unilevel_bonus  +=  $prb;
        $user->save();

        $details = 'Unilevel bonus gotten for re-purchasing '.$quantity.' of '.$product_name;
        // record the transaction
        unilevelBonusTransaction($user->id, $user->unilevel_bonus, $prb , $details, $trx);
        // begin calculation for 15 generation
        $user_id = $user->pos_id;
        if ($user_id != 0) {
             $i = 1;
            while($user_id != "" || $user_id != "0"){
                // the the deliiter
               
                
                $user_matrix = Matrix::where('user_id', $user_id)->first();
                if($user_matrix){
                    $userGen = $user_matrix->user;
                    if ($userGen) {
                        $userGen->unilevel_bonus += $gen[$i];
                        $userGen->save();
                        $des = 'unilevel Bonus bonus gotten from '.$user->username.' re-purchasing '.$quantity.' of '.$product_name;
                        unilevelBonusTransaction($userGen->id, $userGen->unilevel_bonus, $gen[$i] , $des, $trx);
                        $user_id = $user_matrix->parent_id;
                    }
                }else{
                    break;
                }

                
                $i++;  // increase the delimiter
                // test if true then terinate the while loop
                if ($i > 15) break;
            }//end while loop
        } //end if
    }

   
}