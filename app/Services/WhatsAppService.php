<?php

namespace App\Services;

/**
 * WhatsAppService
 * 
 * An adapter service that uses the NotificationService (Twilio)
 * to send WhatsApp messages, maintaining compatibility with 
 * legacy rbfitness command logic.
 */
class WhatsAppService
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Send a WhatsApp message.
     * 
     * @param string $to The phone number (with country code)
     * @param string $message The message body
     * @param int|null $memberId Optional member ID for logging
     * @param string|null $type Optional notification type for logging
     * @return bool
     */
    public function sendMessage($to, $message, $memberId = null, $type = null)
    {
        return $this->notificationService->sendWhatsApp($to, $message, $memberId, $type);
    }
}
