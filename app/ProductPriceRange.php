<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

// This model talks to table: product_price_ranges
class ProductPriceRange extends Model
{
    // These columns can be saved with create/update
    protected $fillable = [
        'code',
        'label',
        'min_price',
        'max_price',
    ];

    // Find which price range belongs to a product name
    // Example names: "1 MM SPACERS NH" or "Clip NH (1mm)"
    public static function findByProductName($productName)
    {
        // Make name lowercase so matching is easy
        $name = strtolower($productName);

        // Spacer NH
        if (strpos($name, 'spacer') !== false && strpos($name, 'nh') !== false) {
            return self::where('code', 'spacer_nh')->first();
        }

        // Clip NH
        if (strpos($name, 'clip') !== false && strpos($name, 'nh') !== false) {
            return self::where('code', 'clip_nh')->first();
        }

        // Spacer STS
        if (strpos($name, 'spacer') !== false && strpos($name, 'sts') !== false) {
            return self::where('code', 'spacer_sts')->first();
        }

        // Clip STS
        if (strpos($name, 'clip') !== false && strpos($name, 'sts') !== false) {
            return self::where('code', 'clip_sts')->first();
        }

        // No matching range for this product
        return null;
    }
}
