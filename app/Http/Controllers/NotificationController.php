<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\CampaignRecipient;
use App\Models\ActionLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Events\NotificationCreated;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $notifications = Notification::with(['campaignRecipient.campaign'])
            ->whereHas('campaignRecipient', function($q) use ($userId) {
                $q->where('recipient_user_id', $userId);
            })
            ->latest()
            ->paginate(20);

        return response()->json($notifications);
    }

    public function act(Request $request, $id)
    {
        $data = $request->validate([
            'action' => ['required', Rule::in(['accept','reject','hold'])],
            'reason' => 'nullable|string|max:1000',
            'hold_until' => 'nullable|date',
        ]);

        $userId = $request->user()->id;
        $notification = Notification::with('campaignRecipient')->findOrFail($id);

        if ($notification->campaignRecipient->recipient_user_id !== $userId) {
            abort(403, 'Not your notification');
        }

        DB::transaction(function () use ($notification, $data, $userId) {
            $cr = $notification->campaignRecipient;
            $status = match($data['action']) {
                'accept' => 'accepted',
                'reject' => 'rejected',
                'hold' => 'on_hold',
            };

            $cr->update([
                'status' => $status,
                'status_meta' => [
                    'reason' => $data['reason'] ?? null,
                    'hold_until' => $data['hold_until'] ?? null,
                ],
                'acted_at' => now(),
            ]);

            ActionLog::create([
                'campaign_recipient_id' => $cr->id,
                'action' => $data['action'],
                'actor_id' => $userId,
                'reason' => $data['reason'] ?? null,
                'hold_until' => $data['hold_until'] ?? null,
                'metadata' => [],
            ]);
            event(new NotificationCreated($notification, $cr->recipient_user_id));
        });

        return response()->json(['message' => 'Action recorded']);
    }
}
