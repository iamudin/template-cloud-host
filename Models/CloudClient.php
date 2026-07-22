<?php

namespace App\Models\Plugins\TemplateCloudHost;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CloudClient extends Model
{
    use HasFactory;

    protected $table = 'cloud_clients';

    protected $fillable = [
        'domain',
        'api_key',
        'server_ip',
        'php_version',
        'os',
        'user_agent',
        'is_active',
    ];
}
