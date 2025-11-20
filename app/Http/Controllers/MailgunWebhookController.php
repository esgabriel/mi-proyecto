<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin\EmailCampaignEmail;
use App\Models\Admin\EmailCampaignEmailData;
use Illuminate\Support\Facades\Log;

class MailgunWebhookController extends Controller
{
    public function handle(Request $request)
    {
        //Validar la firma de Mailgun
        $token     = $request->input('signature.token', '');
        $ts        = $request->input('signature.timestamp', '');
        $signature = $request->input('signature.signature', '');
        $key       = config('services.mailgun.signing_secret');
        $computed  = hash_hmac('sha256', $ts.$token, $key);

        if (! hash_equals($computed, $signature)) {
            return response()->json([ 'status' => 'Invalid Mailgun signature' ], 403);
        }

        //Obtener payload, evento y destinatario
        $payload   = $request->input('event-data', []);
        $event     = $payload['event']     ?? null;
        $recipient = $payload['recipient'] ?? null;
        
        $eventToStore = $event;

        // Clasifica y estandariza los eventos de Mailgun a los nombres que el sistema espera.
        switch ($event) {
            case 'accepted':
                $eventToStore = 'send';
                break;
            case 'temporary_fail':
                $eventToStore = 'failed_temporary';
                break;
            case 'permanent_fail':
                $eventToStore = 'failed_permanent';
                break;
        }

        //Determinar message_id y email_campaign_email_id
        if ($event === 'unsubscribed') {
            // Para unsubscribed: reutilizar el primer registro existente por recipient
            $original = EmailCampaignEmailData::where('recipient', $recipient)->first();
            if (! $original) {
                return response()->json([
                    'status'    => 'No previous record found for unsubscribe',
                    'recipient' => $recipient,
                ], 404);
            }
            $messageId       = $original->message_id;
            $campaignEmailId = $original->email_campaign_email_id;

        } else {
            // Para otros eventos: extraer message_id de tags o headers
            $messageId = null;
            if (! empty($payload['tags']) && is_array($payload['tags'])) {
                foreach ($payload['tags'] as $tag) {
                    $tagData = json_decode($tag, true);
                    if (isset($tagData['message_id'])) {
                        $messageId = $tagData['message_id'];
                        break;
                    }
                }
            }
            if (! $messageId) {
                $messageId = $payload['message']['headers']['message-id']
                    ?? $request->input('Message-Id')
                    ?? null;
            }

            $emailRecord = EmailCampaignEmailData::where('message_id', $messageId)->first();
            if (! $emailRecord) {
                return response()->json([
                    'status'     => 'Message id not found',
                    'message_id' => $messageId,
                ], 404);
            }
            $campaignEmailId = $emailRecord->email_campaign_email_id;
        }

        // Preparar datos adicionales
        $clientInfoArr = $payload['client-info'] ?? [];
        if (in_array($event, ['clicked', 'click'], true) && isset($payload['url'])) {
            $clientInfoArr['url'] = $payload['url'];
        }
        $clientInfo     = json_encode($clientInfoArr);
        $geolocation    = json_encode($payload['geolocation'] ?? []);
        $recipientDom   = $payload['recipient-domain'] ?? null;

        //Guardar el nuevo evento
        EmailCampaignEmailData::create([
            'email_campaign_email_id' => $campaignEmailId,
            'message_id'              => $messageId,
            'recipient'               => $recipient,
            'event'                   => $eventToStore,
            'client_info'             => $clientInfo,
            'geolocation'             => $geolocation,
            'recipient_domain'        => $recipientDom,
        ]);

        $response = response()->json(['status' => 'ok'], 200);
        Log::info('Mailgun webhook handled', [
            'event'       => $event,
            'recipient'   => $recipient,
            'message_id'  => $messageId,
            'campaign_id' => $campaignEmailId,
        ]);

        return $response;
    }
}
