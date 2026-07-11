<?php
// app/Http/Controllers/CartController.php
namespace App\Http\Controllers\User;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CartController extends Controller
{
    public function index()
    {   $pageTitle = 'Shopping Cart';
        //dd($cart = auth()->user()->cart);
        $cart = auth()->user()->cart ?? $this->createCart();

        //dd($cart);
        if (!isset($cart->id)) {
            $this->createCart(); 
        }
        //dd($cart);
        return view('Template::user.cart.index', compact('cart', 'pageTitle'));
    }

    public function addToCart(Request $request, $product_id)
    { 
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'productId'=> 'required|integer'
        ]);
        $user = User::find(auth()->id());
        $cart = auth()->user()->cart;
        if (!$cart->id) {
            $cart = new Cart();
            $cart->user_id = auth()->id();
            $cart->total_amount =  0;
            $cart->save();
        }else{
            $cart = auth()->user()->cart;
        }

        $product = Product::where('id', $request->productId)->first();
      
        
        $product_price = (productCashBackCheck($user)) ? $product->cost_price : $product->price;
        

        $cartItem = $cart->items()->where('product_id', $product->id)->first();

        if ($cartItem) {

            $cartItem->quantity += $request->quantity;
            $cartItem->save();


        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product_price
            ]);
        }

        $cart->updateTotal();
        
        return response()->json([
            'success' => true,
            'message' => 'Product added to cart successfully',
            'cart_count' => $cart->items->count()
        ]);
        /*
        return response()->json([
            'success' => true,
            'message' => 'Product added to cart successfully',
            'cart_count' => $cart->items->sum('quantity')
        ]);
        */
    }

    public function updateCart(Request $request, CartItem $cartItem)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        $cartItem->cart->updateTotal();

        return response()->json(['success' => true]);
    }

    public function removeFromCart(CartItem $cartItem)
    {
        $cartItem->delete();
        $cartItem->cart->updateTotal();

        return response()->json(['success' => true]);
    }

    private function createCart()
    {
        $cart = new Cart();
        $cart->user_id = auth()->id();
        $cart->total_amount =  0;
        $cart->save();
        //dd($cart);

        return $cart;
    }
}