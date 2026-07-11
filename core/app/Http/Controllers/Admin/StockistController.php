<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;

use App\Constants\Status;
use App\Models\StockistOrder;
use App\Models\Stockist_store;
use App\Models\StockistInventory;
use App\Models\Stockist_store_history;

use App\Models\User;
use App\Models\Stockist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockistController extends Controller
{
    public function dashboard()
    {
        $pageTitle = 'Stockist ';
        $totalStockists = Stockist::count();
        $verifiedStockists = Stockist::where('is_verified', true)->count();
        $activeStockists = Stockist::where('is_active', true)->count();
        
        // Calculate total products quantity across all stockists
        $totalProducts = DB::table('stockist_stores')
            ->join('stockists', 'stockist_stores.stockist_id', '=', 'stockists.id')
            ->sum('stockist_stores.quantity');

        $stockists = Stockist::with(['user', 'stockiststore'])
            ->withCount(['stockiststore as total_products' => function($query) {
                $query->select(DB::raw('COALESCE(SUM(quantity), 0)'));
            }])
            ->latest()
            ->paginate(10);

        return view('admin.stockist.stockist-dashboard', compact(
            'totalStockists',
            'verifiedStockists',
            'activeStockists',
            'totalProducts',
            'stockists',
            'pageTitle'
        ));
    }

    public function activationPage()
    {   
        $pageTitle = 'Stockist ';
        return view('admin.stockist.stockist-activation', compact('pageTitle'));
    }

    public function walletTopUpPage(Stockist $stockist)
    {
        $pageTitle = 'Stockist ';
        return view('admin.stockist.stockist-wallet-topup', compact('stockist', 'pageTitle'));
    }

    public function topUpWallet(Request $request, Stockist $stockist)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:500'
        ]);

        try {
            DB::beginTransaction();

            // Update stockist wallet
            $stockist->wallet += $request->amount;
            $stockist->save();

            // You can also create a transaction record here if you have a transactions table
            // Transaction::create([...]);

            DB::commit();

            return redirect()->route('admin.stockist.dashboard')
                ->with('success', "Successfully topped up ₦" . number_format($request->amount) . " to {$stockist->business_name}'s wallet.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to top up wallet: ' . $e->getMessage());
        }
    }

    public function searchUser(Request $request)
    {
        $request->validate([
            'username' => 'required|string'
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ]);
        }

        // Check if user is already a stockist
        $existingStockist = Stockist::where('user_id', $user->id)->first();
        
        if ($existingStockist) {
            return response()->json([
                'success' => false,
                'message' => 'User is already a stockist',
                'stockist' => $existingStockist
            ]);
        }

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'balance' => $user->balance,
                'created_at' => $user->created_at->format('M d, Y')
            ]
        ]);
    }

    public function activateStockist(Request $request)
    { 
       // dd($request);

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'store_type' => 'required|in:1,2,3',
            'business_name' => 'required|string|max:255',
            'business_email' => 'required|email',
            'business_phone' => 'required|string|max:20',
        ]);
        //transaction code
        $trx = getTrx();
        try {
            DB::beginTransaction();

            $user = User::findOrFail($request->user_id);


            // Create stockist record
            $stockist = Stockist::create([
                'user_id' => $user->id,
                'store_type' => $request->store_type,
                'wallet' => 0,
                'business_name' => $request->business_name,
                'business_email' => $request->business_email,
                'business_phone' => $request->business_phone,
                'business_registration_number' => $request->business_registration_number,
                'business_description' => $request->business_description,
                'website' => $request->website,
                'business_hours' => $request->business_hours,
                'is_verified' => true,
                'is_active' => true,
                'verified_at' => now(),
            ]);

            //allocate 5% bonus to the user and his referrer

            stockistActivation_commission($user, $request->store_type, $trx);


            DB::commit();

            return redirect()->route('admin.stockist.dashboard')->with('success', 'Stockist activated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
            return back()->with('error', 'Failed to activate stockist: ' . $e->getMessage());
        }
    }
    
    // In StockistController - update the showDetails method
    public function showDetails(Stockist $stockist)
    {   
        $pageTitle = "Stockist Details";
        // Load relationships with additional data
        //dd($stockist);
        $stockist->load([
            'user',
            'stockistStores' => function($query) {
                $query->with('product')->latest();
            },
            'sktransactions' => function($query) {
                $query->latest()->take(10);
            }
        ]);

        // Calculate statistics
        $totalProductsValue = $stockist->stockistStores->sum(function($store) {
            return $store->quantity * ($store->price ?? 0);
        });

        $totalProductsCount = $stockist->stockistStores->sum('quantity');
        $uniqueProducts = $stockist->stockistStores->count();

        // Recent activity (last 7 days) - using sktransactions
        $recentActivity = $stockist->sktransactions()
            ->where('created_at', '>=', now()->subDays(7))
            ->count();

        // If no sktransactions, use stockist stores activity
        if ($recentActivity === 0) {
            $recentActivity = $stockist->stockistStores()
                ->where('created_at', '>=', now()->subDays(7))
                ->count();
        }

        return view('admin.stockist.stockist-details', compact(
            'stockist',
            'totalProductsValue',
            'totalProductsCount',
            'uniqueProducts',
            'recentActivity',
            'pageTitle'
        ));
    }

    public function changeUserStockistStatus(Stockist $stockist)
    {
        //dd($stockist);
        if ($stockist->is_active == Status::ACTIVE) {
            $stockist->status = Status::INACTIVE;
            $stockist->is_active = Status::INACTIVE;
            $notify[] = ['success','Stockist is now In Active'];
        }else{
            $stockist->status = Status::ACTIVE;
            $stockist->is_active = Status::ACTIVE;
            $notify[] = ['success','Stockist is now Active'];
        }
        $stockist->save();
        
        return back()->withNotify($notify);

    }

    
}