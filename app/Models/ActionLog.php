<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActionLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_recipient_id', 'action', 'actor_id', 'reason', 'hold_until', 'metadata'
    ];

    protected $casts = [
        'hold_until' => 'datetime',
        'metadata' => 'array',
    ];

    public function campaignRecipient()
    {
        return $this->belongsTo(CampaignRecipient::class);
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
