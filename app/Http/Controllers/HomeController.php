<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Order;
use App\Models\Price;
use App\Helpers\OrderHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->hasSession() && \Illuminate\Support\Facades\Schema::hasTable('orders')) {
            $pendingCode = $request->session()->get('pending_order_redirect');
            if (is_string($pendingCode) && $pendingCode !== '') {
                $pendingOrder = Order::where('tracking_code', $pendingCode)->first();
                if (! $pendingOrder || ($pendingOrder->created_at && $pendingOrder->created_at->lt(now()->subMinutes(45)))) {
                    $request->session()->forget('pending_order_redirect');
                } elseif (in_array($pendingOrder->status, ['paid', 'completed'], true)) {
                    $request->session()->forget('pending_order_redirect');

                    return redirect()->route('order.status', ['orderCode' => $pendingOrder->tracking_code]);
                }
            }
        }

        // Get all prices and apply night discount
        $allPrices = collect();
        if (\Illuminate\Support\Facades\Schema::hasTable('prices')) {
            $allPrices = Price::orderBy('hours', 'asc')->get();
            foreach ($allPrices as $price) {
                $price->effective_price = $price->getEffectivePrice();
                $price->is_night = $price->isNightTime();
            }
        }

        // Get accounts list - available first, then by ID
        $accounts = collect();
        $availableCount = 0;
        if (\Illuminate\Support\Facades\Schema::hasTable('accounts')) {
            $hasOrdersTable = \Illuminate\Support\Facades\Schema::hasTable('orders');
            $accountsQuery = Account::select('accounts.*');
            if ($hasOrdersTable) {
                $accountsQuery->addSelect(DB::raw('
                    (SELECT MAX(o.expires_at) FROM orders o 
                     WHERE o.account_id = accounts.id 
                     AND o.status IN (\'completed\',\'paid\')) as active_expires_at
                '));
            }
            $accounts = $accountsQuery
                ->orderByRaw('CASE WHEN is_available = 1 THEN 0 ELSE 1 END')
                ->orderBy('id', 'asc')
                ->limit(100)
                ->get();

            // Count genuinely available accounts (excluding notes & active PC cooldowns)
            $availableCount = Account::available()->count();
        }

        // Featured Topic Cluster guides for internal linking from Homepage
        $featuredGuides = collect();
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('blog_posts')) {
                $featuredGuides = \App\Models\BlogPost::published()
                    ->indexable()
                    ->orderByDesc('is_cornerstone')
                    ->orderByDesc('views')
                    ->limit(6)
                    ->get(['title', 'slug', 'category', 'excerpt', 'views']);
            }
        } catch (\Throwable) {
            $featuredGuides = collect();
        }

        // Recent orders (by IP, last 30 days)
        $recentOrders = collect();
        if (\Illuminate\Support\Facades\Schema::hasTable('orders')) {
            $userIp = OrderHelper::getClientIP();
            $recentOrders = Order::with('account')
                ->where('ip_address', $userIp)
                ->where('created_at', '>=', now()->subDays(30))
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
        }

        return view('welcome', compact(
            'allPrices', 'accounts', 'availableCount', 'recentOrders', 'featuredGuides'
        ));
    }
}
