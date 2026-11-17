<?php

namespace App\Listeners;

use App\Support\MailInbox;
use Illuminate\Mail\Events\MessageSent;
use Symfony\Component\Mime\Email;

/**
 * Mirrors every sent email into the file-based /mail_mock inbox. This runs after
 * the real mailer has been invoked, so it never affects delivery (mail still
 * reaches Mailpit/SMTP) — it only records a viewable copy.
 */
class CaptureSentMailToInbox
{
    public function handle(MessageSent $event): void
    {
        $symfonyMessage = $event->sent->getSymfonySentMessage()->getOriginalMessage();

        if (! $symfonyMessage instanceof Email) {
            return;
        }

        MailInbox::store([
            'from' => $this->addresses($symfonyMessage->getFrom()),
            'to' => $this->addresses($symfonyMessage->getTo()),
            'cc' => $this->addresses($symfonyMessage->getCc()),
            'bcc' => $this->addresses($symfonyMessage->getBcc()),
            'reply_to' => $this->addresses($symfonyMessage->getReplyTo()),
            'subject' => (string) $symfonyMessage->getSubject(),
            'html' => $symfonyMessage->getHtmlBody() !== null ? (string) $symfonyMessage->getHtmlBody() : null,
            'text' => $symfonyMessage->getTextBody() !== null ? (string) $symfonyMessage->getTextBody() : null,
            'attachments' => $this->attachments($symfonyMessage),
            'raw' => $symfonyMessage->toString(),
        ]);
    }

    /**
     * @param  array<int, \Symfony\Component\Mime\Address>  $addresses
     * @return array<int, string>
     */
    private function addresses(array $addresses): array
    {
        return array_map(function ($address) {
            $name = $address->getName();

            return $name !== ''
                ? $name.' <'.$address->getAddress().'>'
                : $address->getAddress();
        }, $addresses);
    }

    /**
     * @return array<int, array{filename: string, content_type: string, size: int}>
     */
    private function attachments(Email $email): array
    {
        $attachments = [];

        foreach ($email->getAttachments() as $attachment) {
            $headers = $attachment->getPreparedHeaders();
            $disposition = $headers->getHeaderParameter('Content-Disposition', 'filename')
                ?? $headers->getHeaderParameter('Content-Type', 'name')
                ?? 'attachment';

            $attachments[] = [
                'filename' => (string) $disposition,
                'content_type' => $attachment->getMediaType().'/'.$attachment->getMediaSubtype(),
                'size' => strlen($attachment->getBody()),
            ];
        }

        return $attachments;
    }
}
