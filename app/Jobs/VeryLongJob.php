<?php

namespace App\Jobs;

use App\Mail\ArticleCreatedMail;
use App\Models\Article;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class VeryLongJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    # если статью удалили раньше, чем до неё дошла очередь, задание просто пропускается
    public $deleteWhenMissingModels = true;

    public function __construct(public Article $article)
    {
    }

    /**
     * Отправляет модератору письмо о новой статье.
     */
    public function handle(): void
    {
        $emails = User::moderatorEmails();

        if ($emails) {
            Mail::to($emails)->send(new ArticleCreatedMail($this->article));
        }
    }
}
