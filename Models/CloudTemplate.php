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
        'version', 'description', 'author', 'is_premium', 'price', 'discount_price',
        'demo_url', 'thumbnail', 'zip_file', 'screenshots'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_premium' => 'boolean',
        'screenshots' => 'array',
    ];

    public function getThumbnailUrlAttribute()
    {
        if ($this->thumbnail) {
            // Check if it's already a full URL or starts with /media/
            if (str_starts_with($this->thumbnail, 'http')) {
                return $this->thumbnail;
            }
            return asset(ltrim($this->thumbnail, '/'));
        }
        return null;
    }

    public function getZipUrlAttribute()
    {
        if ($this->zip_file) {
            if (str_starts_with($this->zip_file, 'http')) {
                return $this->zip_file;
            }
            return asset(ltrim($this->zip_file, '/'));
        }
        return null;
    }

    public function getScreenshotsUrlsAttribute()
    {
        $urls = [];
        if (is_array($this->screenshots)) {
            foreach ($this->screenshots as $screenshot) {
                if (str_starts_with($screenshot, 'http')) {
                    $urls[] = $screenshot;
                } else {
                    $urls[] = asset(ltrim($screenshot, '/'));
                }
            }
        }
        return $urls;
    }

    public function purchases()
    {
        return $this->hasMany(CloudPurchase::class, 'cloud_template_id');
    }

    public function installs()
    {
        return $this->hasMany(CloudInstall::class, 'cloud_template_id');
    }
}
