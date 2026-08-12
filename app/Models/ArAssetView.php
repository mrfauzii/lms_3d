<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArAssetView extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ar_asset_id',
        'interaction_type',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function arAsset()
    {
        return $this->belongsTo(ArAsset::class);
    }
}
