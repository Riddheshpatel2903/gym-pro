<?php

namespace App\Services;

use Twilio\Rest\Client;
use App\Models\Member;
use App\Models\WhatsAppLog;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    protected $client;
    protected $whatsappFrom;
    protected $smsFrom;

    public function __construct()
    {
        $sid = env('TWILIO_SID');
        $token = env('TWILIO_AUTH_TOKEN');
        $this->whatsappFrom = env('TWILIO_WHATSAPP_FROM');
        $this->smsFrom = env('TWILIO_SMS_FROM');

        if ($sid && $token) {
            $this->client = new Client($sid, $token);
        }
    }

    /**
     * Send WhatsApp message
     */
    public function sendWhatsApp($to, $message, $memberId = null, $type = null)
    {
        if (!$this->client) return false;

        $formattedTo = str_starts_with($to, 'whatsapp:') ? $to : "whatsapp:$to";
        
        try {
            $this->client->messages->create($formattedTo, [
                'from' => $this->whatsappFrom,
                'body' => $message
            ]);

            $this->logMessage($memberId, $type, $message, 'sent');
            return true;
        } catch (\Exception $e) {
            Log::error("WhatsApp Error: " . $e->getMessage());
            $this->logMessage($memberId, $type, $message, 'failed');
            return false;
        }
    }

    /**
     * Send SMS message
     */
    public function sendSMS($to, $message, $memberId = null, $type = null)
    {
        if (!$this->client) return false;

        try {
            $this->client->messages->create($to, [
                'from' => $this->smsFrom,
                'body' => $message
            ]);

            $this->logMessage($memberId, $type, $message, 'sent');
            return true;
        } catch (\Exception $e) {
            Log::error("SMS Error: " . $e->getMessage());
            $this->logMessage($memberId, $type, $message, 'failed');
            return false;
        }
    }

    protected function logMessage($memberId, $type, $message, $status)
    {
        if ($memberId) {
            WhatsAppLog::create([
                'member_id' => $memberId,
                'type' => $type,
                'message' => $message,
                'status' => $status
            ]);
        }
    }
}
