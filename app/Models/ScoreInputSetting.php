<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScoreInputSetting extends Model
{
    protected $fillable = ['enabled', 'message'];

    protected $casts = ['enabled' => 'boolean'];

    public static function current(): self
    {
        return self::findOrFail(1);
    }
}
