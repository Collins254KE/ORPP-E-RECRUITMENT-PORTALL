<?php

namespace App\Mail;

use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\RawMessage;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Psr\Log\LoggerInterface;
use Mailjet\Client;
use Mailjet\Resources;

class MailjetTransport extends AbstractTransport
{
    protected $client;

    public function __construct(string $key, string $secret, EventDispatcherInterface $dispatcher = null, LoggerInterface $logger = null)
    {
        parent::__construct($dispatcher, $logger);

        $this->client = new Client($key, $secret, true, ['version' => 'v3.1']);
    }

    protected function doSend(SentMessage $message): void
    {
        $email = $message->getOriginalMessage();

        if (!$email instanceof Email) {
            throw new \RuntimeException('Only Email instances are supported.');
        }

        $to = [];
        foreach ($email->getTo() as $recipient) {
            $to[] = ['Email' => $recipient->getAddress(), 'Name' => $recipient->getName()];
        }

        $payload = [
            'Messages' => [[
                'From' => [
                    'Email' => $email->getFrom()[0]->getAddress(),
                    'Name'  => $email->getFrom()[0]->getName(),
                ],
                'To' => $to,
                'Subject' => $email->getSubject(),
                'TextPart' => $email->getTextBody(),
                'HTMLPart' => $email->getHtmlBody(),
            ]]
        ];

        $response = $this->client->post(Resources::$Email, ['body' => $payload]);

        if (!$response->success()) {
            throw new \RuntimeException('Mailjet API call failed: ' . $response->getStatus());
        }
    }

    public function __toString(): string
    {
        return 'mailjet';
    }
}
