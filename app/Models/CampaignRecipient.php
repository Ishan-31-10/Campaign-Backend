<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignRecipient extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id', 'recipient_user_id', 'recipient_team_id', 'status', 'status_meta', 'acted_at'
    ];

    protected $casts = [
        'status_meta' => 'array',
        'acted_at' => 'datetime',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function recipientUser()
    {
        return $this->belongsTo(User::class, 'recipient_user_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function actions()
    {
        return $this->hasMany(ActionLog::class);
    }
}
