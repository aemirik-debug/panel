<?php

namespace App\Support;

use App\Mail\ContactFormSubmittedMail;
use App\Models\Contact;
use App\Models\SectorRequest;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use Throwable;

final class SiteFormNotifications
{
    public function notify(Contact|SectorRequest $submission, ?Setting $settings, string $kind): void
    {
        if (! $settings?->send_contact_notifications) {
            return;
        }
        $recipient = $this->recipient($settings, $kind);
        if (! $recipient) {
            return;
        }

        $status = $this->send($settings, $recipient, $submission, $kind);
        if ($status !== 'accepted') {
            Log::warning('Site form email not delivered', ['site' => tenant('id'), 'submission' => $submission->getKey(), 'kind' => $kind, 'status' => $status]);
        }
    }

    public function recipient(Setting $settings, string $kind = 'contact'): ?string
    {
        $quality = SiteQuality::settings($settings);
        $value = ($quality[$kind.'_email'] ?? null) ?: $settings->contact_notification_email ?: $settings->email;

        return filter_var($value, FILTER_VALIDATE_EMAIL) ?: null;
    }

    public function send(Setting $settings, string $recipient, Contact|SectorRequest|null $submission = null, string $kind = 'contact'): string
    {
        $mail = new ContactFormSubmittedMail($submission, $settings->site_name ?: tenant('id'), $kind, tenant()?->sectorProfile() === 'saglik');
        try {
            if ($settings->use_custom_mail_settings) {
                return $settings->mail_driver === 'log' ? 'test_only' : $this->smtp($settings, $recipient, $mail);
            }
            if ($key = config('services.resend.key')) {
                $from = config('mail.from.address');
                if (! filter_var($from, FILTER_VALIDATE_EMAIL) || str_ends_with($from, '@example.com')) {
                    return 'not_configured';
                }
                $response = Http::withToken($key)->acceptJson()->connectTimeout(4)->timeout(7)->post('https://api.resend.com/emails', array_filter([
                    'from' => $from, 'to' => [$recipient], 'subject' => $mail->subjectLine(),
                    'html' => $mail->render(), 'reply_to' => $mail->replyAddress(),
                ]));

                return $response->successful() && filled($response->json('id')) ? 'accepted' : 'failed';
            }
            $mailer = config('mail.default');
            if (! in_array($mailer, ['smtp', 'sendmail', 'array'], true) || ($mailer === 'array' && ! app()->runningUnitTests())) {
                return 'not_configured';
            }
            Mail::to($recipient)->send($mail);

            return 'accepted';
        } catch (Throwable $error) {
            Log::warning('Site mail transport failure', ['site' => tenant('id'), 'type' => $error::class]);

            return 'failed';
        }
    }

    private function smtp(Setting $settings, string $recipient, ContactFormSubmittedMail $mail): string
    {
        $host = strtolower(trim((string) $settings->mail_host));
        $port = (int) $settings->mail_port;
        if (! filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) || ! str_contains($host, '.')
            || ! in_array($port, [465, 587, 2525], true) || ! filter_var($settings->mail_from_address, FILTER_VALIDATE_EMAIL)
            || blank($settings->mail_username) || blank($settings->mail_password)) {
            return 'not_configured';
        }
        $addresses = gethostbynamel($host) ?: [];
        if (! $addresses || array_filter($addresses, fn ($ip) => ! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_GLOBAL_RANGE))) {
            return 'not_configured';
        }

        $implicitTls = $settings->mail_encryption === 'ssl' || $port === 465;
        $transport = new EsmtpTransport($addresses[0], $port, $implicitTls);
        $transport->setRequireTls(true);
        $transport->setUsername($settings->mail_username);
        $transport->setPassword($settings->mail_password);
        $transport->getStream()->setTimeout(5);
        $transport->getStream()->setStreamOptions(['ssl' => ['peer_name' => $host, 'verify_peer' => true, 'verify_peer_name' => true]]);
        $message = (new Email)->from(new Address($settings->mail_from_address, $settings->mail_from_name ?: $settings->site_name ?: 'MoonPik'))
            ->to($recipient)->subject($mail->subjectLine())->html($mail->render());
        if ($reply = $mail->replyAddress()) {
            $message->replyTo($reply);
        }
        $transport->send($message);

        return 'accepted';
    }
}
