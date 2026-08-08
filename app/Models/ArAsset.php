<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArAsset extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category',
        'marker_image_path',
        'pattern_file_path',
        'model_file_path',
        'visibility',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function materials()
    {
        return $this->belongsToMany(Material::class, 'material_ar_assets', 'ar_asset_id', 'material_id')->withTimestamps();
    }
}
