<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProductAddedMail extends Mailable  implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */

    public $product;
    public $userName;

    public function __construct($product,$userName)
    {
          $this->product = $product;
           $this->userName = $userName;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
           subject: __('mail.product_added'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
       $locale = app()->getLocale();
    $view = $locale === 'ar' ? 'emails.AddProductAr': 'emails.AddProduct';

    return new Content(
        view: $view,
        with: [
            'userName' => $this->userName,
            'product' => $this->product,
        ]

    );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
