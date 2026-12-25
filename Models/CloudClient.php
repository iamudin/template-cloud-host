<?php

namespace App\Models\Plugins\TemplateCloudHost;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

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

    protected $casts = [
        'is_active' => 'boolean',
        'last_seen_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function purchases()
    {
        return $this->hasMany(CloudPurchase::class, 'cloud_client_id');
    }

    public function installs()
    {
        return $this->hasMany(CloudInstall::class, 'cloud_client_id');
    }

    /** Klien aktif pemilik API key ini. Waktu terakhir terhubung dicatat paling sering sekali per jam. */
    public static function fromKey(mixed $apiKey): ?self
    {
        $client = is_string($apiKey) && $apiKey !== '' ? static::where('api_key', $apiKey)->where('is_active', true)->first() : null;

        // Kolomnya belum ada selama migrasi plugin belum dijalankan
        if ($client && array_key_exists('last_seen_at', $client->getAttributes())
            && (!$client->last_seen_at || $client->last_seen_at->lt(now()->subHour()))) {
            static::whereKey($client->id)->toBase()->update(['last_seen_at' => now()]);
        }

        return $client;
    }

    /** Catat bahwa domainnya terbukti. Dilewati selama kolomnya belum ada karena migrasi belum dijalankan. */
    public function markVerified(bool $proven): void
    {
        if ($proven && Schema::hasColumn($this->table, 'verified_at')) {
            $this->verified_at = now();
        }
    }

    /** Domain tanpa skema, untuk ditampilkan. */
    public function getHostAttribute(): string
    {
        return rtrim(preg_replace('#^https?://#i', '', (string) $this->domain), '/');
    }
}
