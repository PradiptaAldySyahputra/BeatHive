<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;

class PricingController extends Controller
{
    public function __construct() {
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function index() {
        // Ambil plan aktif dari Database Admin
        $plans = SubscriptionPlan::where('is_active', true)->get();
        return view('pricing.index', compact('plans'));
    }

    public function checkout(Request $request) {
        $user = Auth::user();
        $packageSlug = $request->package; // NULL jika Checkout Keranjang

        DB::beginTransaction();
        try {
            $orderId = 'BH-' . time() . '-' . rand(1000, 9999);
            $amount = 0;
            $itemDetails = [];
            $orderType = 'subscription';

            // === SKENARIO 1: LANGGANAN ===
            if ($packageSlug) {
                $plan = SubscriptionPlan::where('slug', $packageSlug)->firstOrFail();
                
                // Cek jika user sudah aktif paket ini (kecuali free)
                if ($plan->price > 0 && $user->hasPackage($packageSlug) && $user->hasActivePackage()) {
                    return redirect()->route('pricing.index')->with('info', 'Paket Anda masih aktif.');
                }
                $amount = $plan->price;
                $orderType = 'subscription';
                $itemDetails[] = [
                    'id' => $packageSlug, 
                    'price' => (int)$amount, 
                    'quantity' => 1, 
                    'name' => substr($plan->name . ' Subscription', 0, 50)
                ];
            } 
            // === SKENARIO 2: BELI CART (SATUAN) ===
            else {
                $cart = session()->get('cart', []);
                if (empty($cart)) return back()->with('error', 'Keranjang kosong.');

                $orderType = 'purchase';
                foreach ($cart as $c) {
                    $amount += $c['price'];
                    $itemDetails[] = [
                        'id' => $c['item_id'] . '-' . rand(100,999), 
                        'price' => (int)$c['price'],
                        'quantity' => 1,
                        'name' => substr($c['title'], 0, 40)
                    ];
                }
            }

            // MIDTRANS TOKEN GENERATION
            $snapToken = null;
            if ($amount > 0) {
                $params = [
                    'transaction_details' => ['order_id' => $orderId, 'gross_amount' => (int)$amount],
                    'customer_details' => ['first_name' => $user->name, 'email' => $user->email],
                    'item_details' => $itemDetails
                ];
                $snapToken = Snap::getSnapToken($params);
            }

            // SIMPAN ORDER UTAMA
            $order = Order::create([
                'user_id' => $user->id,
                'order_id' => $orderId,
                'type' => $orderType,
                'package' => $packageSlug, // Null jika purchase
                'amount' => $amount,
                'status' => ($amount > 0) ? 'pending' : 'success', // Gratis lgsg sukses
                'snap_token' => $snapToken,
            ]);

            // JIKA PURCHASE: PINDAHKAN CART KE DB ORDER_ITEMS
            if ($orderType === 'purchase') {
                $cart = session()->get('cart', []);
                foreach ($cart as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'sound_license_id' => $item['license_id'],
                        'price' => $item['price'],
                        'track_id' => ($item['item_type'] == 'track') ? $item['item_id'] : null,
                        'sound_effect_id' => ($item['item_type'] == 'sfx') ? $item['item_id'] : null,
                    ]);
                }
                // Jika total 0 (gratis/promo), hapus cart sekarang. Jika bayar, hapus nanti setelah sukses.
                if ($amount == 0) session()->forget('cart');
            }

            // AKTIVASI LANGSUNG JIKA GRATIS (BASIC)
            if ($amount == 0 && $packageSlug) {
                $this->activateSubscription($user, $packageSlug);
                DB::commit();
                return redirect()->route('dashboard')->with('success', 'Paket berhasil diaktifkan.');
            }

            DB::commit();
            return view('payment.checkout', compact('snapToken', 'order'));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    // Callback / Handler Sukses
    public function paymentSuccess(Request $request) {
        $order = Order::where('order_id', $request->order_id)->first();
        if ($order && $order->status !== 'success') {
            $order->update(['status' => 'success']);
            
            if ($order->type === 'subscription') {
                $this->activateSubscription($order->user, $order->package);
            } elseif ($order->type === 'purchase') {
                session()->forget('cart'); // Hapus cart setelah bayar sukses
            }
        }
        return view('payment.success', compact('order'));
    }

    // Helper Aktivasi Paket
    private function activateSubscription($user, $packageSlug) {
        $plan = SubscriptionPlan::where('slug', $packageSlug)->first();
        $days = $plan ? $plan->duration_days : 30;
        $user->update([
            'package' => $packageSlug, 
            'package_activated_at' => now(), 
            'package_expires_at' => now()->addDays($days)
        ]);
    }
}