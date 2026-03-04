<?php

namespace App\Livewire\Components;

use App\Mail\ContactUsMail;
use App\Notifications\SlackNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Livewire\Component;

class ContactUsForm extends Component
{
    public $name = '';

    public $fname = '';

    public $lname = '';

    public $email = '';

    public $number = '';

    public $subject = '';

    public $message = '';

    public $honey_pot = '';

    public $sms_consent = '';

    public $successMessage = '';

    public $errorMessage = '';

    public $botDetection = '';

    protected $messages = [
        'fname.required' => 'The first name is required.',
        'lname.required' => 'The last name is required.',
        'number.required' => 'The phone number is required.',
        'email.required' => 'The email address is required.',
        'email.email' => 'Please provide a valid email address.',
        'subject.required' => 'The subject is required.',
        'message.required' => 'Please enter your message.',
    ];

    public function submitForm(): void
    {
        if (! empty($this->honey_pot)) {
            // Log and ignore bot submissions
            Log::info('Honeypot triggered: Potential bot submission detected.');
            $this->botDetection = 'Bot activity detected.';

            return;
        }

        $this->sms_consent = $this->sms_consent === 'yes' ? 'yes' : 'no';

        $this->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'number' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        $this->fname = strip_tags($this->fname);
        $this->lname = strip_tags($this->lname);
        $this->email = strip_tags($this->email);
        $this->number = strip_tags($this->number);
        $this->subject = strip_tags($this->subject);
        $this->message = strip_tags($this->message);

        try {
            $data = [
                'fname' => $this->fname,
                'lname' => $this->lname,
                'email' => $this->email,
                'number' => $this->number,
                'subject' => $this->subject,
                'message' => $this->message,
                'sms_consent' => $this->sms_consent,
            ];

            Mail::to(config('mail.from.address'))->send(new ContactUsMail($data));

            $this->reset();

            $this->successMessage = 'Thank you for contacting us. We will get back to you soon.';
        } catch (\Exception $e) {
            Log::error('Contact Form Submitting Failed. Error: ', [$e->getMessage()]);

            $webhook = app()->isLocal()
                ? config('services.slack.local_webhook')
                : config('services.slack.production_webhook');

            Notification::route('slack', $webhook)->notify(new SlackNotification($e->getMessage()));

            $this->errorMessage = 'Something went wrong. Please try again later.';
        }
    }

    public function render()
    {
        return view('livewire.components.contact-us-form');
    }
}
