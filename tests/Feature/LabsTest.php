<?php

namespace Tests\Feature;

use App\Events\NewArticleEvent;
use App\Jobs\VeryLongJob;
use App\Mail\ArticleCreatedMail;
use App\Mail\DailyStatisticsMail;
use App\Models\Article;
use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class LabsTest extends TestCase
{
    use RefreshDatabase;

    private User $moderator;
    private User $reader;
    private Article $article;

    private array $articleData = [
        'title' => 'Новая статья',
        'content' => 'Достаточно длинный текст статьи',
        'preview_image' => 'preview.jpg',
        'full_image' => 'full.jpeg',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(RoleSeeder::class);
        Mail::fake();

        $this->moderator = User::moderators()->first();
        $this->reader = $this->makeReader();
        $this->article = Article::factory()->create();
    }

    private function makeReader(): User
    {
        return User::factory()->create(['role_id' => Role::where('name', 'reader')->value('id')]);
    }

    private function makeComment(array $data = []): Comment
    {
        return Comment::factory()->create($data + [
            'article_id' => $this->article->id,
            'user_id' => $this->reader->id,
            'text' => 'Текст комментария',
        ]);
    }

    // ДЗ 4

    public function test_guest_cannot_comment(): void
    {
        $this->post(route('comments.store', $this->article), ['text' => 'Привет'])->assertRedirect(route('login'));
        $this->assertDatabaseCount('comments', 0);
    }

    public function test_only_author_and_moderator_manage_comment(): void
    {
        $comment = $this->makeComment();
        $stranger = $this->makeReader();

        $this->actingAs($stranger)->get(route('comments.edit', $comment))->assertForbidden();
        $this->actingAs($stranger)->put(route('comments.update', $comment), ['text' => 'Взлом'])->assertForbidden();
        $this->actingAs($stranger)->delete(route('comments.destroy', $comment))->assertForbidden();
        $this->actingAs($stranger)->get(route('articles.show', $this->article))
            ->assertSee('Текст комментария')->assertDontSee(route('comments.edit', $comment));

        $this->actingAs($this->reader)->get(route('articles.show', $this->article))->assertSee(route('comments.edit', $comment));
        $this->actingAs($this->moderator)->get(route('comments.edit', $comment))->assertOk();
        $this->actingAs($this->reader)->delete(route('comments.destroy', $comment))->assertRedirect();
        $this->assertModelMissing($comment);
    }

    public function test_reader_cannot_manage_articles(): void
    {
        $this->actingAs($this->reader);
        $this->post(route('articles.store'), $this->articleData)->assertForbidden();
        $this->get(route('articles.edit', $this->article))->assertForbidden();
        $this->get(route('articles.index'))->assertOk()->assertDontSee(route('articles.edit', $this->article));
    }

    // Лаба 9

    public function test_comment_goes_through_moderation(): void
    {
        $this->actingAs($this->reader)->get(route('articles.show', $this->article));
        $this->followingRedirects()->post(route('comments.store', $this->article), ['text' => 'Жду проверки'])
            ->assertSee('ожидает модерации')->assertDontSee('Жду проверки');

        $comment = Comment::first();
        $this->assertSame($this->reader->id, $comment->user_id);

        $this->get(route('comments.moderation'))->assertForbidden();
        $this->patch(route('comments.accept', $comment))->assertForbidden();
        $this->delete(route('comments.reject', $comment))->assertForbidden();

        $this->actingAs($this->moderator)->get(route('comments.moderation'))->assertSee('Жду проверки');
        $this->patch(route('comments.accept', $comment));
        $this->get(route('comments.moderation'))->assertDontSee('Жду проверки');
        $this->actingAs($this->reader)->get(route('articles.show', $this->article))->assertSee('Жду проверки');

        // после правки автором комментарий снова скрыт
        $this->put(route('comments.update', $comment), ['text' => 'Другой текст']);
        $this->get(route('articles.show', $this->article))->assertDontSee('Другой текст');

        $this->actingAs($this->moderator)->delete(route('comments.reject', $comment));
        $this->assertModelMissing($comment);
    }

    // Лабы 8, 10, 11, 12

    public function test_new_article_queues_mail_and_broadcast(): void
    {
        Queue::fake();
        Event::fake([NewArticleEvent::class]);

        $this->actingAs($this->moderator)->post(route('articles.store'), $this->articleData);

        Queue::assertPushed(VeryLongJob::class);
        Event::assertDispatched(NewArticleEvent::class, fn ($event) => $event->broadcastOn()->name === 'test'
            && $event->broadcastWith()['article']['name'] === 'Новая статья');
        Mail::assertNothingSent();
    }

    public function test_job_sends_mail_to_moderator(): void
    {
        VeryLongJob::dispatch($this->article);

        Mail::assertSent(ArticleCreatedMail::class, fn ($mail) => $mail->hasTo($this->moderator->email));
        (new ArticleCreatedMail($this->article))->assertSeeInHtml($this->article->title);
    }

    public function test_only_readers_are_notified_and_link_marks_as_read(): void
    {
        $this->actingAs($this->moderator)->post(route('articles.store'), $this->articleData);

        $this->assertCount(0, $this->moderator->notifications);
        $notification = $this->reader->unreadNotifications()->sole();

        $this->actingAs($this->reader)->get(route('home'))->assertSee('Уведомления (1)')->assertSee('Новая статья');
        $this->get(route('notifications.open', $notification->id))
            ->assertRedirect(route('articles.show', $notification->data['article_id']));
        $this->actingAs($this->reader->fresh())->get(route('home'))->assertSee('Уведомления (0)');

        $this->actingAs($this->makeReader())->get(route('notifications.open', $notification->id))->assertNotFound();
    }

    // Лаба 13 (на том же драйвере database, что и сайт)

    public function test_article_cache_is_used_and_cleared(): void
    {
        config(['cache.default' => 'database']);
        Article::factory()->count(6)->create();
        $this->actingAs($this->moderator);

        $this->get(route('articles.index'))->assertOk();
        $this->get(route('articles.index', ['page' => 2]))->assertOk();
        $this->get(route('articles.show', $this->article))->assertOk();

        // правка в обход контроллера не видна, значит страницы берутся из кэша
        Article::query()->update(['title' => 'Мимо кэша']);
        $this->get(route('articles.index'))->assertOk()->assertDontSee('Мимо кэша');
        $this->get(route('articles.show', $this->article))->assertOk()->assertDontSee('Мимо кэша');

        $this->post(route('articles.store'), $this->articleData);
        $this->get(route('articles.index'))->assertSee('Новая статья')->assertSee('Мимо кэша');
        $this->get(route('articles.index', ['page' => 2]))->assertSee('Мимо кэша');

        $this->put(route('articles.update', $this->article), ['title' => 'Обновили'] + $this->articleData);
        $this->get(route('articles.show', $this->article))->assertSee('Обновили');
    }

    // Лаба 14

    public function test_statistics_counts_today_only(): void
    {
        $this->actingAs($this->reader)->get(route('articles.show', $this->article));
        $this->get(route('articles.show', $this->article));
        $this->get('/articles/9999')->assertNotFound();
        $this->get(route('articles.index'));
        $this->assertDatabaseCount('article_views', 2);

        ArticleView::forceCreate(['url' => 'old', 'created_at' => now()->subDay()]);
        $this->makeComment();
        $this->makeComment(['created_at' => now()->subDay()]);

        $this->artisan('statistics:send')->assertSuccessful();

        Mail::assertSent(DailyStatisticsMail::class, fn ($mail) => $mail->hasTo($this->moderator->email)
            && $mail->views->sum('total') == 2 && $mail->commentsCount === 1
            && str_contains($mail->render(), route('articles.show', $this->article)));
    }

    // Лаба 15 (заголовок Accept специально не передаётся)

    public function test_api(): void
    {
        $this->get('/api/articles')->assertUnauthorized()->assertJsonStructure(['message']);
        $this->post('/api/login', ['email' => $this->moderator->email, 'password' => 'nope'])->assertUnprocessable();

        $this->post('/api/register', [
            'name' => 'Анна', 'email' => 'anna@example.com',
            'password' => 'secret1', 'password_confirmation' => 'secret1',
        ])->assertCreated()->assertJsonMissingPath('user.password');

        $token = $this->post('/api/login', ['email' => 'anna@example.com', 'password' => 'secret1'])->assertOk()->json('token');
        $this->withToken($token);
        $this->get('/api/articles')->assertOk()->assertJsonPath('articles.data.0.id', $this->article->id);
        $this->get('/api/articles/'.$this->article->id)->assertOk()->assertJsonPath('article.id', $this->article->id);
        $this->post('/api/articles', $this->articleData)->assertForbidden();
        $this->post('/api/logout')->assertOk();
        $this->assertDatabaseCount('personal_access_tokens', 0);

        $this->app['auth']->forgetGuards();
        $token = $this->post('/api/login', ['email' => $this->moderator->email, 'password' => 'password123'])->json('token');
        $this->withToken($token);
        $id = $this->post('/api/articles', $this->articleData)->assertCreated()->json('article.id');
        $this->put("/api/articles/$id", ['title' => 'Правка'] + $this->articleData)->assertOk()->assertJsonPath('article.title', 'Правка');
        $this->delete("/api/articles/$id")->assertOk();
        $this->get("/api/articles/$id")->assertNotFound();
    }
}
