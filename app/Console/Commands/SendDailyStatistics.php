<?php

namespace App\Console\Commands;

use App\Mail\DailyStatisticsMail;
use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendDailyStatistics extends Command
{
    protected $signature = 'statistics:send';

    protected $description = 'Отправить модераторам статистику сайта за сегодня';

    public function handle()
    {
        # количество просмотров каждой статьи за сегодня
        $views = ArticleView::whereDate('created_at', today())
            ->selectRaw('url, count(*) as total')
            ->groupBy('url')
            ->orderByDesc('total')
            ->get();

        $commentsCount = Comment::whereDate('created_at', today())->count();

        $emails = User::moderatorEmails();

        if (! $emails) {
            $this->warn('Нет ни одного модератора, отправлять некому.');

            return self::SUCCESS;
        }

        Mail::to($emails)->send(new DailyStatisticsMail($views, $commentsCount));

        $this->info('Статистика отправлена: '.implode(', ', $emails));

        return self::SUCCESS;
    }
}
