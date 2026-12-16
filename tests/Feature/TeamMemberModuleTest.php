<?php

namespace Tests\Feature;

use App\Models\TeamMember;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class TeamMemberModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_team_page_and_home_and_about_display_published_team_members(): void
    {
        $this->get(route('team.index'))
            ->assertOk()
            ->assertSee('Meet Our Team')
            ->assertSee('Muhammad Bilal')
            ->assertSee('Hamza Tariq');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Meet Our Team')
            ->assertSee('Muhammad Bilal');

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Meet Our Team')
            ->assertSee('Muhammad Bilal');
    }

    public function test_admin_can_create_update_toggle_and_delete_team_member_with_image(): void
    {
        $admin = User::query()->where('is_admin', true)->firstOrFail();

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $image = UploadedFile::fake()->createWithContent('developer.png', $pngBytes);

        $this->actingAs($admin)
            ->post(route('admin.team.store'), [
                'name' => 'Zainab Khan',
                'role' => 'Backend Developer',
                'department' => 'Engineering',
                'bio' => 'Builds fast APIs and database schemas.',
                'image_file' => $image,
                'skills_text' => 'Laravel, PHP, MySQL',
                'show_details' => '1',
                'is_featured' => '1',
                'is_published' => '1',
                'sort_order' => 10,
            ])
            ->assertRedirect(route('admin.team.index'));

        $member = TeamMember::query()->where('name', 'Zainab Khan')->firstOrFail();
        $this->assertNotNull($member->image);
        $this->assertStringStartsWith('uploads/team/', $member->image);
        $this->assertFileExists(public_path($member->image));

        $this->get(route('team.index'))
            ->assertOk()
            ->assertSee('Zainab Khan')
            ->assertSee('Backend Developer')
            ->assertSee($member->image);

        // Toggle publish hides the member from public page
        $this->actingAs($admin)
            ->patch(route('admin.team.toggle-publish', $member))
            ->assertRedirect();

        $this->assertFalse($member->fresh()->is_published);

        $this->get(route('team.index'))
            ->assertOk()
            ->assertDontSee('Zainab Khan');

        // Clean up uploaded test file and delete member
        @unlink(public_path($member->image));

        $this->actingAs($admin)
            ->delete(route('admin.team.destroy', $member))
            ->assertRedirect(route('admin.team.index'));

        $this->assertDatabaseMissing('team_members', ['id' => $member->id]);
    }

    public function test_admin_can_add_image_only_team_post_without_name_or_role(): void
    {
        $admin = User::query()->where('is_admin', true)->firstOrFail();

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $image = UploadedFile::fake()->createWithContent('poster.png', $pngBytes);

        $this->actingAs($admin)
            ->post(route('admin.team.store'), [
                'image_file' => $image,
                'is_featured' => '1',
                'is_published' => '1',
                'sort_order' => 1,
            ])
            ->assertRedirect(route('admin.team.index'));

        $post = TeamMember::query()->latest('id')->firstOrFail();
        $this->assertFalse($post->show_details);
        $this->assertNull($post->name);
        $this->assertNotNull($post->image);

        $this->get(route('team.index'))
            ->assertOk()
            ->assertSee('team-card--poster')
            ->assertSee($post->image);

        @unlink(public_path($post->image));
    }
}
