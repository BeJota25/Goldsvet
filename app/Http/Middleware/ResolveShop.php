<?php

namespace App\Http\Middleware;

use App\Models\Shop;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;

class ResolveShop
{
    public function handle(Request $request, Closure $next)
    {
        $host = $request->getHost();

        $shop = Cache::remember("shop_domain_{$host}", 60, function () use ($host) {
            return Shop::where('domain', $host)->where('active', true)->first();
        });

        if (!$shop) {
            abort(404);
        }

        app()->instance('shop', $shop);
        config(['app.shop_id' => $shop->id]);
        View::addNamespace('shop', resource_path('shops/' . $shop->theme));

        return $next($request);
    }
}
