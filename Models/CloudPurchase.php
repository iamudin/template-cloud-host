<?php

namespace App\Models\Plugins\TemplateCloudHost;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CloudPurchase extends Model
{
    use HasFactory;

    public const STATUSES = ['paid' => 'Lunas', 'pending' => 'Menunggu pembayaran', 'failed' => 'Gagal'];

    protected $table = 'cloud_purchases';

    protected $fillable = [
        'cloud_client_id',
        'cloud_template_id',
        'status',
        'payment_method',
        'amount',
        'snap_token',
        'order_id'
    ];

    public function client()
    {
        return $this->belongsTo(CloudClient::class, 'cloud_client_id');
    }

    public function template()
    {
        return $this->belongsTo(CloudTemplate::class, 'cloud_template_id');
    }
}
