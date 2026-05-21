<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // ── Resolve the cart scope (user_id or session_id) ────────────
    private function cartScope(): array
    {
        if (Auth::check()) {
            return ['user_id' => Auth::id()];
        }
        return ['session_id' => session()->getId()];
    }

    // ── Get all cart items for current user/session ───────────────
    private function getCartItems()
    {
        return CartItem::with('product.category')
            ->where($this->cartScope())
            ->get();
    }

    // ── Show Cart Page ────────────────────────────────────────────
    public function index()
    {
        $rows  = $this->getCartItems();
        $items = [];
        $total = 0;

        foreach ($rows as $row) {
            if (!$row->product) continue;          // skip if product deleted
            $subtotal = $row->product->price * $row->qty;
            $total   += $subtotal;
            $items[]  = [
                'cart_item' => $row,
                'product'   => $row->product,
                'qty'       => $row->qty,
                'subtotal'  => $subtotal,
            ];
        }

        $cartCount = $rows->sum('qty');

        return view('cart', compact('items', 'total', 'cartCount'));
    }

    // ── Add to Cart (AJAX POST) ───────────────────────────────────
    public function add(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);

        $scope     = $this->cartScope();
        $productId = (int) $request->product_id;

        // If row already exists → increment qty, else create new
        $item = CartItem::where($scope)
            ->where('product_id', $productId)
            ->first();

        if ($item) {
            $item->increment('qty');
        } else {
            CartItem::create(array_merge($scope, [
                'product_id' => $productId,
                'qty'        => 1,
            ]));
        }

        // Total item count for the badge
        $count = CartItem::where($scope)->sum('qty');

        return response()->json(['success' => true, 'count' => (int) $count]);
    }

    // ── Update Quantity ───────────────────────────────────────────
    public function update(Request $request, int $id)
    {
        $request->validate(['qty' => 'required|integer|min:1|max:99']);

        CartItem::where($this->cartScope())
            ->where('product_id', $id)
            ->update(['qty' => $request->qty]);

        return redirect()->route('cart.index');
    }

    // ── Remove Single Item ────────────────────────────────────────
    public function remove(int $id)
    {
        CartItem::where($this->cartScope())
            ->where('product_id', $id)
            ->delete();

        return redirect()->route('cart.index')
            ->with('success', 'Item removed from cart.');
    }

    // ── Clear Entire Cart ─────────────────────────────────────────
    public function clear()
    {
        CartItem::where($this->cartScope())->delete();

        return redirect()->route('cart.index');
    }
}
