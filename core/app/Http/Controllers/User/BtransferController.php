<?php

namespace App\Http\Controllers\User;
use App\Models\User;
use App\Models\Btransfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\BtransferRequest;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;

class BtransferController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Calculate statistics
         $pageTitle = 'Balance Transfer';
        $stats = [
            'total_sent' => Btransfer::where('sender_id', $user->id)
                ->where('status', '1')
                ->sum('amount'),
            'total_received' => Btransfer::where('receiver_id', $user->id)
                ->where('status', '1')
                ->sum('amount'),
            'sent_count' => Btransfer::where('sender_id', $user->id)->count(),
            'received_count' => Btransfer::where('receiver_id', $user->id)->count(),
        ];

        return view('Template::user.btransfer.index', [
            'user' => $user,
            'pageTitle'=> $pageTitle,
            'stats' => $stats,
            'recentTransfers' => Btransfer::where(function($query) use ($user) {
                    $query->where('sender_id', $user->id)
                          ->orWhere('receiver_id', $user->id);
                })
                ->where('status', '1')
                ->with(['sender', 'receiver'])
                ->latest()
                ->take(5)
                ->get()
        ]);

        //return view('Template::user.trans.balanceTransfer', compact('pageTitle', 'user'));
    }

    public function verifyUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|exists:users,username'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        $receiver = User::where('username', $request->username)
            ->where('id', '!=', Auth::id())
            ->first();

        if (!$receiver) {
            return response()->json([
                'success' => false,
                'message' => 'User not found or you cannot transfer to yourself'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $receiver->id,
                'name' => $receiver->fullname,
                'email' => $receiver->email,
                'phone' => $receiver->mobile,
                'username' => $receiver->username,
                'avatar' => $receiver->thumbnail ?? $this->generateAvatar($receiver->name),
                'member_since' => $receiver->created_at->diffForHumans(),
                'status' => !empty($receiver->status)
            ]
        ]);
    }

    public function processTransfer(BtransferRequest $request)
    {

        try {
            DB::beginTransaction();

            $sender = Auth::user();
            $receiver = User::findOrFail($request->receiver_id);

            // Check balance
            if ($sender->visa < $request->amount) {
                throw new \Exception('Insufficient balance');
            }

            // Create Btransfer record
            $transfer = Btransfer::create([
                'sender_id' => $sender->id,
                'receiver_id' => $receiver->id,
                'amount' => $request->amount,
                'status' => 'completed',
                'notes' => $request->notes,
                'trx' => getTrx()
            ]);
            //'trx' => 'BTRX' . time() . strtoupper(bin2hex(random_bytes(4)))

            // Update balances
            $sender->decrement('visa', $request->amount);
            $receiver->increment('visa', $request->amount);

            DB::commit();

            // Prepare response
            $response = [
                'success' => true,
                'message' => '🎉 Transfer successful! Funds have been sent.',
                'data' => [
                    'trx' => $transfer->trx,
                    'amount' => number_format($request->amount, 2),
                    'recipient' => $receiver->name,
                    'new_balance' => number_format($sender->visa, 2),
                    'timestamp' => now()->format('M d, Y h:i A')
                ]
            ];

            return response()->json($response);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Transfer failed: ' . $e->getMessage()
            ], 500);
        }
    }

   

    private function generateAvatar($name)
    {
        $colors = ['667eea', '764ba2', 'f093fb', 'f5576c', 'ffc107', '4fd1c7', '38b2ac'];
        $color = $colors[rand(0, count($colors) - 1)];
        
        return "https://ui-avatars.com/api/?name=" . urlencode($name) . 
               "&background=" . $color . 
               "&color=fff&size=256&bold=true&font-size=0.5";
    }


    // Add this method to your BtransferController

    public function transferHistory()
    {
        $user = Auth::user();
         $pageTitle = 'Visa Transfer History';
        $transfers = Btransfer::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->with(['sender', 'receiver'])
            ->latest()
            ->paginate(15);

        // Calculate statistics
        $stats = [
            'total_sent' => Btransfer::where('sender_id', $user->id)
                ->where('status', '1')
                ->sum('amount'),
            'total_received' => Btransfer::where('receiver_id', $user->id)
                ->where('status', '1')
                ->sum('amount'),
            'sent_count' => Btransfer::where('sender_id', $user->id)->count(),
            'received_count' => Btransfer::where('receiver_id', $user->id)->count(),
            'total_count' => Btransfer::where('sender_id', $user->id)
                ->orWhere('receiver_id', $user->id)
                ->count(),
        ];

        // Recent activity for timeline
        $recentActivity = Btransfer::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->latest()
            ->take(5)
            ->get()
            ->map(function($transfer) use ($user) {
                return [
                    'title' => $transfer->sender_id == $user->id 
                        ? 'Sent to ' . $transfer->receiver->name 
                        : 'Received from ' . $transfer->sender->name,
                    'time' => $transfer->created_at->diffForHumans(),
                    'amount' => $transfer->amount,
                    'type' => $transfer->sender_id == $user->id ? 'sent' : 'received'
                ];
            })
            ->toArray();

        return view('Template::user.btransfer.history', [
            'transfers' => $transfers,
            'pageTitle' => $pageTitle,
            'totalSent' => $stats['total_sent'],
            'totalReceived' => $stats['total_received'],
            'sentCount' => $stats['sent_count'],
            'receivedCount' => $stats['received_count'],
            'totalCount' => $stats['total_count'],
            'recentActivity' => $recentActivity
        ]);
    }


    // Add this method to your BtransferController.php

    public function getTransferDetails($id)
    {
        $user = Auth::user();
        
        $transfer = Btransfer::with(['sender', 'receiver'])
            ->where('id', $id)
            ->where(function($query) use ($user) {
                $query->where('sender_id', $user->id)
                      ->orWhere('receiver_id', $user->id);
            })
            ->firstOrFail();
        
        // Get previous and next transfer IDs for navigation
        $previousTransfer = Btransfer::where(function($query) use ($user) {
                $query->where('sender_id', $user->id)
                      ->orWhere('receiver_id', $user->id);
            })
            ->where('created_at', '<', $transfer->created_at)
            ->latest('created_at')
            ->first();
        
        $nextTransfer = Btransfer::where(function($query) use ($user) {
                $query->where('sender_id', $user->id)
                      ->orWhere('receiver_id', $user->id);
            })
            ->where('created_at', '>', $transfer->created_at)
            ->oldest('created_at')
            ->first();
        
        return response()->json([
            'success' => true,
            'transfer' => [
                'id' => $transfer->id,
                'trx' => $transfer->trx,
                'amount' => number_format($transfer->amount, 2),
                'notes' => $transfer->notes,
                'status' => $transfer->status,
                'created_at' => [
                    'formatted' => $transfer->created_at->format('F d, Y h:i A'),
                    'iso' => $transfer->created_at->toISOString(),
                    'relative' => $transfer->created_at->diffForHumans()
                ],
                'sender' => [
                    'id' => $transfer->sender->id,
                    'name' => $transfer->sender->fullname,
                    'username' => $transfer->sender->username,
                    'email' => $transfer->sender->email,
                    'mobile' => $transfer->sender->mobile,
                    'avatar' => $transfer->sender->avatar ?? $this->generateAvatar($transfer->sender->name)
                ],
                'receiver' => [
                    'id' => $transfer->receiver->id,
                    'name' => $transfer->receiver->fullname,
                    'username' => $transfer->receiver->username,
                    'email' => $transfer->receiver->email,
                    'mobile' => $transfer->receiver->mobile,
                    'avatar' => $transfer->receiver->avatar ?? $this->generateAvatar($transfer->receiver->name)
                ],
                'navigation' => [
                    'previous' => $previousTransfer ? $previousTransfer->id : null,
                    'next' => $nextTransfer ? $nextTransfer->id : null,
                    'current' => $transfer->id
                ]
            ]
        ]);
    }

    // Add this helper method to generate avatars
   
}