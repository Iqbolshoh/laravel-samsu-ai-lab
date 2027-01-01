<?php

namespace Tests\Feature;

use App\Models\CollaborationForm;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public static function pages(): array
    {
        return [
            'home' => ['/'],
            'about' => ['/about'],
            'news' => ['/news'],
            'announcements' => ['/news?type=announcement'],
            'projects' => ['/projects'],
            'members' => ['/members'],
            'collaboration' => ['/collaboration'],
        ];
    }

    #[DataProvider('pages')]
    public function test_public_pages_render_with_demo_content(string $url): void
    {
        $this->seed();

        $this->get($url)->assertOk();
    }

    #[DataProvider('pages')]
    public function test_public_pages_render_on_an_empty_database(string $url): void
    {
        $this->get($url)->assertOk();
    }

    public function test_news_article_page_and_missing_article(): void
    {
        $this->seed();

        $this->get('/news/' . News::first()->id)->assertOk();
        $this->get('/news/999999')->assertNotFound();
    }

    public function test_unknown_url_shows_the_custom_404_page(): void
    {
        $this->get('/no-such-page')->assertNotFound()->assertSee('404');
    }

    public function test_collaboration_request_is_stored(): void
    {
        $this->postJson('/collaboration-form', [
            'first_name' => 'Aziz',
            'last_name' => 'Karimov',
            'email' => 'aziz@example.com',
            'collaboration_type' => 'Joint research',
            'message' => 'We would like to work together.',
        ])->assertOk()->assertJson(['status' => true]);

        $this->assertDatabaseHas('collaboration_forms', [
            'email' => 'aziz@example.com',
            'organization' => null,
            'is_read' => false,
        ]);
    }

    public function test_invalid_collaboration_request_returns_field_errors(): void
    {
        $this->postJson('/collaboration-form', ['email' => 'not-an-email'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['first_name', 'last_name', 'email', 'collaboration_type', 'message']);

        $this->assertSame(0, CollaborationForm::count());
    }

    public function test_news_type_is_mass_assignable(): void
    {
        $news = News::create([
            'type' => 'announcement',
            'title_uz' => 'Elon',
            'title_en' => 'Announcement',
            'content_uz' => '<p>Matn</p>',
            'content_en' => '<p>Text</p>',
        ]);

        $this->assertSame('announcement', $news->fresh()->type);
    }

    public function test_admin_panel_opens_outside_the_local_environment(): void
    {
        $this->assertFalse(app()->isLocal());

        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertOk();
    }
}
