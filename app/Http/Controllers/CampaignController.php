<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\CampaignRecipient;
use App\Models\Notification;
use App\Models\User;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CampaignController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assets_link' => 'nullable|url',
            'priority' => ['nullable', Rule::in(['low','medium','high'])],
            'due_date' => 'nullable|date',
        ]);

        $campaign = Campaign::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'assets_link' => $data['assets_link'] ?? null,
            'priority' => $data['priority'] ?? 'medium',
            'due_date' => $data['due_date'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        return response()->json($campaign, 201);
    }

    public function show(Request $request, $id)
    {
        $campaign = Campaign::with(['creator:id,name,email', 'recipients.recipientUser:id,name,email,role'])
            ->findOrFail($id);
        return response()->json($campaign);
    }

    public function share(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);

        $data = $request->validate([
            'recipients.users' => 'array',
            'recipients.users.*' => 'exists:users,id',
            'recipients.teams' => 'array',
            'recipients.teams.*' => 'exists:teams,id',
        ]);

        $userIds = $data['recipients']['users'] ?? [];
        $teamIds = $data['recipients']['teams'] ?? [];

        $targetUsers = collect($userIds);

        if (!empty($teamIds)) {
            $teamUserIds = User::whereIn('team_id', $teamIds)->pluck('id');
            $targetUsers = $targetUsers->merge($teamUserIds);
        }

        $targetUsers = $targetUsers->unique()->values();

        DB::transaction(function () use ($campaign, $targetUsers) {
            foreach ($targetUsers as $uid) {
                $cr = CampaignRecipient::create([
                    'campaign_id' => $campaign->id,
                    'recipient_user_id' => $uid,
                    'recipient_team_id' => null,
                    'status' => 'pending',
                    'status_meta' => [],
                    'acted_at' => null,
                ]);

                Notification::create([
                    'campaign_recipient_id' => $cr->id,
                    'payload' => [
                        'title' => $campaign->title,
                        'description' => $campaign->description,
                        'priority' => $campaign->priority,
                        'due_date' => $campaign->due_date,
                    ],
                    'delivered_at' => null,
                    'read_at' => null,
                ]);
            }
        });

        return response()->json(['message' => 'Shared to recipients', 'count' => $targetUsers->count()]);
    }
}
