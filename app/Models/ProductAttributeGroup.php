<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ProductAttributeGroup extends Model
{
    protected $guarded = ['id'];

    /**
     * System-protected groups ('Compare', 'General Specifications') cannot be deleted or deactivated.
     */
    public function isSystemProtected(): bool
    {
        return in_array(strtolower(trim((string) $this->name)), [
            'compare',
            'general specifications',
        ], true);
    }

    protected static function booted()
    {
        static::saved(function ($group) {
            Cache::forget('all_attribute_groups');
        });

        static::deleted(function ($group) {
            Cache::forget('all_attribute_groups');
        });
    }
}
