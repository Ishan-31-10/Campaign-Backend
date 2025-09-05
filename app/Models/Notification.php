<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_recipient_id', 'payload', 'delivered_at', 'read_at'
    ];

    protected $casts = [
        'payload' => 'array',
        'delivered_at' => 'datetime',
        'read_at' => 'datetime',
    ];

    public function campaignRecipient()
    {
        return $this->belongsTo(CampaignRecipient::class);
    }
}
