<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class DailyStatisticsMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Collection $views, public int $commentsCount)
    {
    }

    public function build()
    {
        return $this
            ->subject('Статистика сайта за '.today()->format('d.m.Y'))
            ->view('mail.daily-statistics');
    }
}
