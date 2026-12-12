<?php

use Illuminate\Support\Facades\Artisan;
use Mailtrap\Helper\ResponseHelper;
use Mailtrap\MailtrapClient;
use Mailtrap\Mime\MailtrapEmail;
use Symfony\Component\Mime\Address;

Artisan::command('send-mail', function () {

    $apiToken = config('services.mailtrap.api_token');
    $fromAddress = config('services.mailtrap.from_address');
    $fromName = config('services.mailtrap.from_name');
    $recipient = config('services.mailtrap.test_to');

    // Check required configuration
    if (!$apiToken || !$fromAddress || !$recipient) {
        $this->error('Mailtrap configuration is incomplete. Check your .env file.');
        return 1;
    }

    try {

        // Create email
        $email = (new MailtrapEmail())
            ->from(new Address($fromAddress, $fromName))
            ->to(new Address($recipient))
            ->subject('Laundry Hub - Email Integration Test')
            ->category('Laundry Hub')
            ->text('Congratulations! Your Laundry Hub Mailtrap integration is working successfully.');

        // Initialize Mailtrap
        $mailtrap = MailtrapClient::initSendingEmails(
            apiKey: $apiToken
        );

        // Send email
        $response = $mailtrap->send($email);

        // Display response
        $this->info('Email sent successfully!');

        $this->line(
            json_encode(
                ResponseHelper::toArray($response),
                JSON_PRETTY_PRINT
            )
        );

        return 0;

    } catch (\Throwable $e) {

        $this->error('Email sending failed: ' . $e->getMessage());

        return 1;
    }

})->purpose('Send a test email using Mailtrap');
