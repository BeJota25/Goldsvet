<?php

namespace App\Models\Concerns;

use App\Scopes\ShopScope;
use Illuminate\Database\Eloquent\Model;

trait BelongsToShop
{
    public static function bootBelongsToShop(): void
    {
        static::addGlobalScope(new ShopScope);

        static::creating(function (Model $model) {
            if ($shopId = config('app.shop_id')) {
                $model->shop_id = $shopId;
            }
        });
    }
}
