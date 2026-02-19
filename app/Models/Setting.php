<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'key', 'value'];

    protected $casts = [
        'value' => 'string',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function get($key, $userId = null)
    {
        $userId = $userId ?? auth()->id();

        $setting = self::where('user_id', $userId)
            ->where('key', $key)
            ->first();

        return $setting ? $setting->value : null;
    }

    public static function set($key, $value, $userId = null)
    {
        $userId = $userId ?? auth()->id();

        return self::updateOrCreate(
            ['user_id' => $userId, 'key' => $key],
            ['value' => $value]
        );
    }
}
