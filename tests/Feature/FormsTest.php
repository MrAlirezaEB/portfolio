<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Subscriber;
use App\Notifications\ContactMessageReceived;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FormsTest extends TestCase
{
    use RefreshDatabase;

    // Seed per test: the in-memory DB is migrated once per process, so `$seed = true` would
    // only apply if this class happened to run first.
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed();
    }

    public function test_contact_validation_uses_the_design_messages(): void
    {
        $this->from('/contact')->post('/contact', ['email' => 'nope', 'message' => 'short', 'topic' => 'Bribes', 'timing' => 'ASAP'])
            ->assertRedirect('/contact')
            ->assertSessionHasErrors([
                'name' => 'A name, a nickname, anything works.',
                'email' => 'That email looks a little shy. Try again?',
                'message' => 'A few more words, please — at least 10 characters.',
                'topic',
            ])
            ->assertSessionDoesntHaveErrors('timing');

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_contact_stores_the_message_and_notifies(): void
    {
        Notification::fake();
        $data = ['name' => 'Sam', 'email' => 'sam@example.com', 'topic' => 'A talk', 'timing' => 'This quarter', 'message' => 'Would you speak at our meetup?'];

        $this->from('/contact')->post('/contact', $data)->assertRedirect('/contact')->assertSessionHasNoErrors();

        $this->assertDatabaseHas('contact_messages', $data);
        Notification::assertSentOnDemand(ContactMessageReceived::class, function ($notification, $channels, AnonymousNotifiable $notifiable) {
            $mail = $notification->toMail($notifiable);

            return $notifiable->routes['mail'] === 'hello@alireeza.com'
                && $mail->replyTo === [['sam@example.com', 'Sam']]
                && $notification->message->topic === 'A talk';
        });
    }

    public function test_newsletter(): void
    {
        $this->from('/blog')->post('/newsletter', ['email' => 'nope'])
            ->assertSessionHasErrors(['email' => 'Hmm, that email looks a little shy. Try again?']);

        $this->from('/blog')->post('/newsletter', ['email' => 'reader@example.com'])->assertRedirect('/blog')->assertSessionHasNoErrors();
        $this->from('/blog')->post('/newsletter', ['email' => 'Reader@example.com'])->assertRedirect('/blog')->assertSessionHasNoErrors();

        $this->assertSame(1, Subscriber::where('email', 'reader@example.com')->count());
    }

    public function test_reactions_count_once_per_session(): void
    {
        $url = '/blog/the-bug-that-taught-me-to-take-walks';
        $post = Post::where('slug', 'the-bug-that-taught-me-to-take-walks')->first();
        $updatedAt = $post->updated_at;

        $this->from($url)->post("{$url}/reactions", ['reaction' => 'meh'])->assertSessionHasErrors('reaction');

        $this->from($url)->post("{$url}/reactions", ['reaction' => 'yes'])->assertRedirect($url);
        $this->from($url)->post("{$url}/reactions", ['reaction' => 'kinda'])->assertRedirect($url);

        $post->refresh();
        $this->assertSame(['yes' => 129, 'kinda' => 17, 'cartoons' => 64], $post->reactions);
        $this->assertEquals($updatedAt, $post->updated_at);

        // A fresh session may react again.
        $this->flushSession();
        $this->post("{$url}/reactions", ['reaction' => 'kinda']);
        $this->assertSame(18, $post->refresh()->reactions['kinda']);
    }
}
