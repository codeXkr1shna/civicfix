<?php

namespace App\Mail;

use App\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReportStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public Report $report;

    public function __construct(Report $report)
    {
        $this->report = $report;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Report #' . ($this->report->complaint_id ?? 'CF-' . str_pad($this->report->id, 4, '0', STR_PAD_LEFT)) . ' Status Updated',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'email.report-status-updated',
        );
    }
}
