<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('class="hero"', false)
            ->assertSee('Cox’s Bazar')
            ->assertHeader('Content-Security-Policy');
    }

    public function test_landing_page_uses_titles_from_the_database(): void
    {
        $this->artisan('migrate', [
            '--path' => 'database/migrations/2026_12_26_000001_create_site_titles_table.php',
            '--force' => true,
        ])->assertExitCode(0);

        DB::table('site_titles')
            ->where('slug', 'landing.hero.title_first')
            ->where('locale', 'bn')
            ->update(['value' => 'পরীক্ষার ডেটাবেস শিরোনাম']);

        $this->get('/')
            ->assertOk()
            ->assertSee('পরীক্ষার ডেটাবেস শিরোনাম')
            ->assertDontSee('Improve with AI');

        Schema::create('agent_conversations', fn ($table) => $table->string('id')->primary());
        Schema::create('agent_conversation_messages', fn ($table) => $table->string('id')->primary());

        $this->artisan('migrate', [
            '--path' => 'database/migrations/2026_12_26_000002_remove_ai_conversation_tables.php',
            '--force' => true,
        ])->assertExitCode(0);

        $this->assertFalse(Schema::hasTable('agent_conversations'));
        $this->assertFalse(Schema::hasTable('agent_conversation_messages'));
    }

    public function test_post_composer_has_no_ai_polish_action(): void
    {
        $html = view('composer', ['kinds' => ['post' => 'Post']])->render();

        $this->assertStringNotContainsString('Improve with AI', $html);
        $this->assertStringContainsString('name="action" value="post"', $html);
    }

    public function test_site_title_editor_is_admin_only_and_updates_database_titles(): void
    {
        $this->artisan('migrate', [
            '--path' => 'database/migrations/2026_12_26_000001_create_site_titles_table.php',
            '--force' => true,
        ])->assertExitCode(0);

        $this->get('/admin/site-titles')->assertRedirect('/login');

        $member = new User;
        $member->forceFill(['is_admin' => false]);
        $this->actingAs($member)->get('/admin/site-titles')->assertForbidden();

        $admin = new User;
        $admin->forceFill(['is_admin' => true]);
        $this->actingAs($admin)->get('/admin/site-titles')
            ->assertOk()
            ->assertSee('landing.hero.title_first');

        $title = DB::table('site_titles')
            ->where('slug', 'landing.hero.title_first')
            ->where('locale', 'bn')
            ->first();

        $this->post('/admin/site-titles', ['titles' => [$title->id => 'নতুন সম্পাদিত শিরোনাম']])
            ->assertRedirect();

        $this->assertSame(
            'নতুন সম্পাদিত শিরোনাম',
            DB::table('site_titles')->where('id', $title->id)->value('value'),
        );
    }
}
