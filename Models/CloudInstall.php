<?php

namespace App\Models\Plugins\TemplateCloudHost;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/** Satu baris untuk setiap kali klien mengunduh berkas template atau plugin untuk dipasang. */
class CloudInstall extends Model
{
    public const KINDS = ['baru' => 'Pasang pertama', 'update' => 'Ganti versi', 'ulang' => 'Pasang ulang'];

    protected $table = 'cloud_installs';

    protected $fillable = ['cloud_client_id', 'cloud_template_id', 'version', 'kind', 'ip'];

    public function client()
    {
        return $this->belongsTo(CloudClient::class, 'cloud_client_id');
    }

    public function template()
    {
        return $this->belongsTo(CloudTemplate::class, 'cloud_template_id');
    }

    /** False selama migrasi plugin versi ini belum dijalankan. */
    public static function ready(): bool
    {
        return Schema::hasTable('cloud_installs') && Schema::hasColumns('cloud_clients', ['last_seen_at', 'verified_at']);
    }

    /** Pencatatan tidak boleh menggagalkan unduhan klien. */
    public static function record(CloudClient $client, CloudTemplate $template, ?string $ip): void
    {
        try {
            $last = static::where('cloud_client_id', $client->id)->where('cloud_template_id', $template->id)->latest('id')->first();
            static::create([
                'cloud_client_id' => $client->id,
                'cloud_template_id' => $template->id,
                'version' => $template->version,
                'kind' => !$last ? 'baru' : ($last->version === $template->version ? 'ulang' : 'update'),
                'ip' => $ip,
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
