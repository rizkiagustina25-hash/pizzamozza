<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ProductReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        $order = Order::where('id', $request->order_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (strtolower((string) $order->status) !== 'completed') {
            return back()->with('error', 'Hanya pesanan yang sudah selesai yang dapat dinilai.');
        }

        ProductReview::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'order_id' => $order->id,
                'product_id' => $request->product_id,
            ],
            [
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]
        );

        return redirect()
            ->to(route('dashboard') . '?menu=orders&filter=unrated')
            ->with('success', 'Terima kasih! Penilaian dan ulasan kamu berhasil dikirim.');
    }
}