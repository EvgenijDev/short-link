<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Link extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'original_url', 'short_code'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function visits()
    {
        return $this->hasMany(Visit::class);
    }

    protected static function booted()
    {
        static::creating(function (Link $link) {
            // Устанавливаем пользователя (если выполняется в консоли, auth может быть null — предусмотрите проверку)
            if (auth()->check() && !$link->user_id) {
                $link->user_id = auth()->id();
            }

            // Генерируем короткий код, если он не задан
            if (!$link->short_code) {
                do {
                    $shortCode = Str::random(6);
                } while (self::where('short_code', $shortCode)->exists());

                $link->short_code = $shortCode;
            }
        });
    }
}
