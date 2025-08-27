<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;
use Inertia\Inertia;
use Inertia\Response;

class CartController extends Controller
{
    public function __construct(
        private CartService $cartService
    ) {}

    /**
     * Display cart items
     */
    public function index(Request $request): Response|JsonResponse
    {
        $cartItems = $this->cartService->getCartItems(auth()->id());

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Sepet öğeleri listelendi',
                'data' => $cartItems
            ]);
        }

        return Inertia::render('Customer/Cart', [
            'cartItems' => $cartItems,
            'currentUser' => auth()->check() ? [
                'id' => auth()->user()->id,
                'name' => auth()->user()->name,
                'lastname' => auth()->user()->lastname,
                'email' => auth()->user()->email,
                'discount_rate' => (float) (auth()->user()->discount_rate ?? 0),
            ] : null,
            'companyInfo' => \App\Models\CompanyInfo::getInstance()
        ]);
    }

    /**
     * Add product to cart
     */
    public function store(AddToCartRequest $request): RedirectResponse|JsonResponse
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için müşteri yetkisi gereklidir.'
                ], 401);
            }
            return redirect()->back()->withErrors(['error' => 'Bu işlem için müşteri yetkisi gereklidir.']);
        }

        try {
            $cartItem = $this->cartService->addToCart(auth()->id(), $request->validated());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Ürün sepete eklendi',
                    'data' => $cartItem
                ], 201);
            }

            return redirect()->back()->with('success', 'Ürün sepete eklendi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
            }
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        } catch (InvalidArgumentException $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
            }
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Update cart item quantity
     */
    public function update(string $id, UpdateCartItemRequest $request): RedirectResponse|JsonResponse
    {
        try {
            $cartItem = $this->cartService->updateCartItem(
                auth()->id(),
                $id,
                $request->validated()
            );

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Sepet öğesi güncellendi',
                    'data' => $cartItem
                ]);
            }

            return redirect()->back()->with('success', 'Sepet öğesi güncellendi');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
            }
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        } catch (InvalidArgumentException $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
            }
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove item from cart
     */
    public function destroy(string $id, Request $request): RedirectResponse|JsonResponse
    {
        try {
            $this->cartService->removeFromCart(auth()->id(), $id);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Ürün sepetten kaldırıldı'
                ]);
            }

            return redirect()->back()->with('success', 'Ürün sepetten kaldırıldı');
        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
            }
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Get cart summary
     */
    public function getSummary(Request $request): JsonResponse
    {
        $summary = $this->cartService->getCartSummary(auth()->id());

        return response()->json([
            'success' => true,
            'message' => 'Sepet özeti',
            'data' => $summary
        ]);
    }

    /**
     * Get cart item count
     */
    public function getCount(Request $request): JsonResponse
    {
        $count = $this->cartService->getCartItemCount(auth()->id());

        return response()->json([
            'success' => true,
            'message' => 'Sepet ürün sayısı',
            'data' => ['count' => $count]
        ]);
    }

    /**
     * Clear entire cart
     */
    public function clear(Request $request): RedirectResponse|JsonResponse
    {
        $this->cartService->clearCart(auth()->id());

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Sepet temizlendi'
            ]);
        }

        return redirect()->back()->with('success', 'Sepet temizlendi');
    }
}