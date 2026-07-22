<?php

namespace App\Models\Plugins\TemplateCloudHost;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Leazycms\FLC\Traits\Fileable;

class CloudTemplate extends Model
{
    use HasFactory, HasUuids, Fileable;

    protected $table = 'cloud_templates';

    protected $fillable = [
        'name', 'slug', 'category', 'type', 'is_active', 
        'version', 'description', 'author', 'is_premium', 'price',
        'demo_url'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_premium' => 'boolean',
    ];

    public function getThumbnailUrlAttribute()
    {
        $file = $this->files()->where('purpose', 'thumbnail')->first();
        if ($file) {
            return asset('media/' . $file->file_name);
        }
        return 'https://via.placeholder.com/300x200?text=No+Image';
    }

    public function getZipUrlAttribute()
    {
        $file = $this->files()->where('purpose', 'zip-file')->first();
        if ($file) {
            return asset('media/' . $file->file_name);
        }
        return null;
    }

    public function getScreenshotsUrlsAttribute()
    {
        $urls = [];
        $files = $this->files()->where('purpose', 'screenshot')->get();
        foreach ($files as $file) {
            $urls[] = asset('media/' . $file->file_name);
        }
        return $urls;
    }

    public function purchases()
    {
        return $this->hasMany(\App\Models\Plugins\TemplateCloudHost\CloudPurchase::class, 'cloud_template_id', 'id');
    }
}
