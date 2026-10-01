<?php

namespace Tests\Feature\Admin;

use App\Filament\Pages;
use App\Filament\Resources;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Project;
use App\Models\Show;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed();
        $this->actingAs(User::where('email', 'admin@example.com')->firstOrFail());
    }

    public function test_guest_is_redirected_to_login(): void
    {
        auth()->logout();

        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_every_page_renders(): void
    {
        ContactMessage::create(['name' => 'Sam', 'email' => 'sam@example.com', 'topic' => 'A talk', 'timing' => 'ASAP', 'message' => 'Hello there, friend.']);

        $urls = [
            '/admin',
            '/admin/posts', '/admin/posts/create', Resources\Posts\PostResource::getUrl('edit', ['record' => Post::first()]),
            '/admin/categories',
            '/admin/shows', Resources\Shows\ShowResource::getUrl('edit', ['record' => Show::first()]),
            '/admin/projects', Resources\Projects\ProjectResource::getUrl('edit', ['record' => Project::where('slug', 'tidepool')->firstOrFail()]),
            '/admin/contact-messages', '/admin/subscribers', '/admin/users',
            '/admin/settings/general', '/admin/site/home', '/admin/site/about', '/admin/site/contact', '/admin/site/pages',
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_viewing_a_message_marks_it_read(): void
    {
        $message = ContactMessage::create(['name' => 'Sam', 'email' => 'sam@example.com', 'topic' => 'A talk', 'timing' => 'ASAP', 'message' => 'Hello there, friend.']);

        $this->assertSame('1', Resources\ContactMessages\ContactMessageResource::getNavigationBadge());
        $this->get("/admin/contact-messages/{$message->id}")->assertOk()->assertSee('Hello there, friend.');
        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_post_create_form_saves(): void
    {
        Livewire::test(Resources\Posts\Pages\CreatePost::class)
            ->fillForm([
                'title' => 'A brand new post',
                'excerpt' => 'Short.',
                'body' => str_repeat('word ', 450),
                'status' => 'published',
                'tags' => ['one', 'two'],
            ])
            ->assertSchemaStateSet(['slug' => 'a-brand-new-post'])
            ->call('create')
            ->assertHasNoFormErrors();

        $post = Post::where('slug', 'a-brand-new-post')->firstOrFail();
        $this->assertSame(3, $post->reading_time);
        $this->assertSame(['one', 'two'], $post->tags);
        $this->assertNull($post->cover_image);
    }

    public function test_episode_numbers_are_unique_per_show(): void
    {
        $show = Show::first();

        Livewire::test(Resources\Shows\RelationManagers\EpisodesRelationManager::class, ['ownerRecord' => $show, 'pageClass' => Resources\Shows\Pages\EditShow::class])
            ->callAction(TestAction::make('create')->table(), [
                'number' => $show->episodes()->max('number'),
                'title' => 'Duplicate',
                'duration' => '5210',
                'published_on' => '2026-10-01',
            ])
            ->assertHasFormErrors(['number' => 'unique', 'duration' => 'regex']);
    }

    public function test_saving_a_project_keeps_sections_as_lists(): void
    {
        $project = Project::where('slug', 'tidepool')->firstOrFail();
        $before = $project->sections;

        Livewire::test(Resources\Projects\Pages\EditProject::class, ['record' => $project->getRouteKey()])
            ->call('save')
            ->assertHasNoFormErrors();

        $sections = $project->fresh()->sections;
        $this->assertTrue(array_is_list($sections));
        $this->assertSame($before, $sections);

        foreach ($sections as $section) {
            foreach (['images', 'items'] as $key) {
                if (isset($section['data'][$key])) {
                    $this->assertTrue(array_is_list($section['data'][$key]), "{$section['type']}.$key is not a list");
                }
            }
            if ($section['type'] === 'list') {
                $this->assertContainsOnlyString($section['data']['items']);
            }
            if ($section['type'] === 'screenshots') {
                $this->assertArrayHasKey('image', $section['data']['images'][0]);
            }
        }
        $this->assertNull($project->fresh()->hero_image);
    }

    #[DataProvider('settingsPages')]
    public function test_settings_page_saves_arrays_as_lists(string $page, string $group): void
    {
        $before = $this->settings($group);

        Livewire::test($page)->call('save')->assertHasNoFormErrors();

        $after = $this->settings($group);
        $this->assertSame($before, $after, 'Saving untouched settings changed them.');

        foreach ($after as $key => $value) {
            if (is_array($value)) {
                $this->assertTrue(array_is_list($value), "$group.$key is not a list");
            }
        }
    }

    public static function settingsPages(): array
    {
        return [
            'general' => [Pages\ManageGeneral::class, 'general'],
            'home' => [Pages\ManageHome::class, 'home'],
            'about' => [Pages\ManageAbout::class, 'about'],
            'contact' => [Pages\ManageContact::class, 'contact'],
            'pages' => [Pages\ManagePages::class, 'pages'],
        ];
    }

    /** Raw stored payloads, so the check sees exactly what the frontend gets. */
    private function settings(string $group): array
    {
        return DB::table('settings')->where('group', $group)->pluck('payload', 'name')
            ->map(fn ($payload) => json_decode($payload, true))
            ->all();
    }
}
