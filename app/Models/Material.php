<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_meeting_id',
        'title',
        'description',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'status',
    ];

    public function meeting()
    {
        return $this->belongsTo(CourseMeeting::class, 'course_meeting_id');
    }

    public function arAssets()
    {
        return $this->belongsToMany(ArAsset::class, 'material_ar_assets', 'material_id', 'ar_asset_id')->withTimestamps();
    }
}
