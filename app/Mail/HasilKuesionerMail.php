<?php

namespace App\Mail;

use App\Models\Business;
use App\Models\OrgSurvey;
use App\Services\SurveyService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class HasilKuesionerMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public OrgSurvey $survey, public Business $biz) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Hasil Kuesioner Kesehatan Organisasi: ' . $this->biz->nama);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.hasil-kuesioner',
            with: [
                'faktor' => config('kesehatan.faktor'),
                'status' => SurveyService::STATUS,
                'url' => route('kuesioner.hasil'),
            ],
        );
    }
}
