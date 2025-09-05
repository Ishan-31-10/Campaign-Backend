<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CampaignRecipient;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminExportController extends Controller
{
    public function export(Request $request)
    {
        $query = CampaignRecipient::with(['campaign', 'recipientUser'])
            ->when($request->input('status'), fn($q) => $q->where('status', $request->input('status')))
            ->when($request->input('from'), fn($q) => $q->whereDate('created_at', '>=', $request->input('from')))
            ->when($request->input('to'), fn($q) => $q->whereDate('created_at', '<=', $request->input('to')));

        $filename = 'campaign_recipients_'.now()->format('Ymd_His').'.csv';

        $response = new StreamedResponse(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID','Campaign','Recipient','Status','Acted At']);
            $query->chunk(500, function ($rows) use ($handle) {
                foreach ($rows as $row) {
                    fputcsv($handle, [
                        $row->id,
                        optional($row->campaign)->title,
                        optional($row->recipientUser)->email,
                        $row->status,
                        $row->acted_at,
                    ]);
                }
            });
            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="'.$filename.'"');

        return $response;
    }
}
