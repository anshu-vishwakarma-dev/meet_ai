<?php

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class SubscriptionPlan extends BaseModel
{
    protected static string $table = 'subscription_plans';

    public static function allActive(): array
    {
        return Database::fetchAll('SELECT * FROM subscription_plans WHERE is_active = 1 ORDER BY price_monthly ASC');
    }
}
