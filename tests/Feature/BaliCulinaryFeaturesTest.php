<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ContributorLevelLog;
use App\Models\ContributorRequest;
use App\Models\CulinaryStory;
use App\Models\Food;
use App\Models\Recipe;
use App\Models\Review;
use App\Models\SiteVisit;
use App\Models\User;
use App\Services\ContributorLevelService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BaliCulinaryFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_access_public_pages_without_auto_login(): void
    {
        $category = Category::create(['name' => 'Hidangan Utama', 'slug' => 'hidangan-utama']);
        Food::create([
            'category_id' => $category->id,
            'name' => 'Ayam Betutu',
            'slug' => 'ayam-betutu',
            'origin_area' => 'Jembrana',
            'short_description' => 'Ayam berbumbu khas Bali.',
            'approval_status' => 'approved',
        ]);

        $this->get('/')->assertStatus(200);
        $this->assertGuest();

        $this->get('/explore')->assertStatus(200);
        $this->get('/stories')->assertStatus(200);
        $this->get('/stories/filosofi-base-genep-dapur-bali')->assertStatus(200)->assertSee('Base Genep');
        $this->get('/about')->assertStatus(200);
        $this->get('/food-detail/ayam-betutu')->assertStatus(200);
    }

    public function test_guest_is_redirected_to_login_for_protected_features(): void
    {
        $this->get('/favorites')->assertRedirect('/login');
        $this->get('/account')->assertRedirect('/login');
        $this->get('/recipe/create')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');

        $this->post('/favorites/toggle/ayam-betutu')->assertRedirect('/login');
        $this->post('/foods/ayam-betutu/reviews', ['rating' => 5])->assertRedirect('/login');
    }

    public function test_password_reset_updates_password_directly_without_smtp_otp(): void
    {
        $user = User::factory()->create([
            'email' => 'made@baliculinary.test',
            'password' => Hash::make('OldPassword123'),
        ]);

        $this->get('/change-password')
            ->assertStatus(200)
            ->assertSee('Simpan Password Baru')
            ->assertDontSee('Kirim Kode OTP');

        // Unregistered email fails validation
        $this->post('/change-password', [
            'email' => 'tidakada@baliculinary.test',
            'password' => 'NewSecurePass123',
            'password_confirmation' => 'NewSecurePass123',
        ])->assertSessionHasErrors('email');

        // Registered email updates password directly with secure hash
        $this->post('/change-password', [
            'email' => $user->email,
            'password' => 'NewSecurePass123',
            'password_confirmation' => 'NewSecurePass123',
        ])->assertRedirect('/login');

        $this->assertTrue(Hash::check('NewSecurePass123', $user->fresh()->password));
    }

    public function test_three_role_system_user_helper_admin_and_food_management(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $helper = User::factory()->create(['role' => 'helper']);
        $user = User::factory()->create(['role' => 'user', 'can_submit_recipes' => false]);

        // Invalid role 'superadmin' is NOT allowed, while 'contributor' IS a valid role
        $this->actingAs($admin)
            ->patch("/admin/users/{$user->id}/role", ['role' => 'superadmin'])
            ->assertSessionHasErrors('role');

        $this->actingAs($admin)
            ->patch("/admin/users/{$user->id}/role", ['role' => 'contributor'])
            ->assertRedirect();
        $this->assertSame('contributor', $user->fresh()->role);

        // Helper can access recipe approvals, but NOT admin user management or food management
        $this->actingAs($helper)->get('/admin/recipe-approvals')->assertStatus(200);
        $this->actingAs($helper)->get('/admin/users')->assertStatus(403);
        $this->actingAs($helper)->get('/foods')->assertStatus(403);

        // Admin can access Food Management (index, create, edit)
        $category = Category::create(['name' => 'Hidangan Utama', 'slug' => 'hidangan-utama']);
        $this->actingAs($admin)->get('/foods')->assertStatus(200)->assertSee('Food Management');
        $this->actingAs($admin)->get('/foods/create')->assertStatus(200);
        $this->actingAs($admin)->post('/foods', [
            'name' => 'Serombotan Klungkung',
            'category_id' => $category->id,
            'origin_area' => 'Klungkung',
            'short_description' => 'Sayuran segar khas Klungkung dengan bumbu kalas.',
        ])->assertRedirect('/foods');

        $food = Food::where('name', 'Serombotan Klungkung')->firstOrFail();
        $this->actingAs($admin)->get("/foods/{$food->id}/edit")->assertStatus(200);

        // Logout restores guest
        $this->actingAs($user)->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_visitor_tracking_and_admin_dashboard_statistics_use_database_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $creator = User::factory()->create(['role' => 'user', 'can_submit_recipes' => true]);
        $category = Category::create(['name' => 'Hidangan Utama', 'slug' => 'hidangan-utama']);

        $food = Food::create([
            'category_id' => $category->id,
            'user_id' => $creator->id,
            'name' => 'Lawar Bali',
            'slug' => 'lawar-bali',
            'origin_area' => 'Gianyar',
            'approval_status' => 'approved',
        ]);

        Recipe::create([
            'food_id' => $food->id,
            'user_id' => $creator->id,
            'title' => 'Resep Lawar Bali',
            'difficulty' => 'sedang',
            'video_url' => 'https://example.com/video.mp4',
            'approval_status' => 'pending',
        ]);

        CulinaryStory::create([
            'food_id' => $food->id,
            'user_id' => $creator->id,
            'title' => 'Sejarah Lawar',
            'slug' => 'sejarah-lawar',
            'content' => 'Cerita kuliner Bali.',
            'approval_status' => 'approved',
        ]);

        Review::create([
            'user_id' => $creator->id,
            'food_id' => $food->id,
            'rating' => 5,
            'comment' => 'Lezat!',
        ]);

        $this->get('/')->assertStatus(200);
        $this->get('/explore')->assertStatus(200);
        $this->assertSame(2, SiteVisit::count());

        $response = $this->actingAs($admin)->get('/admin?range=30d');
        $response->assertStatus(200);
        $response->assertSee('Total Makanan');
        $response->assertSee('Total Resep');
        $response->assertSee('Total Kontributor');
        $response->assertSee('Total Ulasan');
        $response->assertViewHas('contentDistribution', [
            'labels' => ['Resep', 'Makanan', 'Cerita', 'Video'],
            'data' => [1, 1, 1, 1],
        ]);
        $this->assertSame(2, SiteVisit::count());
    }

    public function test_new_account_has_empty_favorites_reviews_and_recently_viewed_and_can_edit_profile(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'user', 'bio' => null, 'avatar' => null]);

        $accountResponse = $this->actingAs($user)->get('/account');
        $accountResponse->assertStatus(200);
        $accountResponse->assertHeader('Pragma', 'no-cache');
        $accountResponse->assertSee('Cari Apapun');
        $accountResponse->assertViewHas('favoriteSamples', []);
        $accountResponse->assertViewHas('recentSamples', []);
        $accountResponse->assertViewHas('reviews', []);

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
        $avatar = UploadedFile::fake()->createWithContent('avatar.png', $pngBytes);
        $this->actingAs($user)
            ->put('/account/profile', [
                'name' => 'Made Sari',
                'bio' => 'Pecinta kuliner tradisional Bali.',
                'avatar' => $avatar,
            ])
            ->assertRedirect('/account');

        $user->refresh();
        $this->assertSame('Made Sari', $user->name);
        $this->assertSame('Pecinta kuliner tradisional Bali.', $user->bio);
        $this->assertNotNull($user->avatar);
    }

    public function test_contributor_application_grants_permission_while_keeping_user_role(): void
    {
        $user = User::factory()->create(['role' => 'user', 'can_submit_recipes' => false]);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)
            ->post('/contributor/apply', ['reason' => 'Terlalu singkat.'])
            ->assertSessionHasErrors('reason');

        $longReason = str_repeat('Saya ingin melestarikan resep kuliner tradisional Bali dari keluarga di Buleleng. ', 4);
        $this->actingAs($user)
            ->post('/contributor/apply', [
                'specialty' => 'Masakan Bali Utara',
                'reason' => $longReason,
            ])
            ->assertRedirect('/my-submissions');

        $contributorRequest = ContributorRequest::firstOrFail();

        $this->actingAs($admin)
            ->post("/admin/contributor-requests/{$contributorRequest->id}/status", ['status' => 'approved'])
            ->assertRedirect();

        $user->refresh();
        // IMPORTANT: Approved applicant becomes genuine 'contributor' role (NEVER 'helper')!
        $this->assertSame('contributor', $user->role);
        $this->assertNotSame('helper', $user->role);
        $this->assertTrue($user->canSubmitRecipes());
    }

    public function test_recipe_revision_rejection_reason_ownership_and_no_kirim_makanan_in_my_submissions(): void
    {
        $owner = User::factory()->create(['role' => 'contributor', 'can_submit_recipes' => true]);
        $otherUser = User::factory()->create(['role' => 'contributor', 'can_submit_recipes' => true]);
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Hidangan Utama', 'slug' => 'hidangan-utama']);

        $food = Food::create([
            'category_id' => $category->id,
            'name' => 'Sate Plecing',
            'slug' => 'sate-plecing',
            'origin_area' => 'Singaraja',
            'approval_status' => 'approved',
        ]);

        $recipe = Recipe::create([
            'food_id' => $food->id,
            'user_id' => $owner->id,
            'title' => 'Sate Plecing Draft',
            'prep_time_minutes' => 15,
            'cook_time_minutes' => 25,
            'servings' => 4,
            'difficulty' => 'sedang',
            'approval_status' => 'draft',
        ]);

        // Other user CANNOT edit owner's recipe
        $this->actingAs($otherUser)->get("/recipes/{$recipe->id}/edit")->assertStatus(403);

        // Owner CAN edit draft without duplicating recipe
        $this->actingAs($owner)
            ->put("/recipes/{$recipe->id}", [
                'food_id' => $food->id,
                'title' => 'Sate Plecing Singaraja Revisi',
                'prep_time_minutes' => 20,
                'cook_time_minutes' => 30,
                'servings' => 4,
                'difficulty' => 'sedang',
                'submission_action' => 'resubmit',
            ])
            ->assertRedirect('/my-submissions');

        $this->assertSame(1, Recipe::count());
        $recipe->refresh();
        $this->assertSame('pending', $recipe->approval_status);
        $this->assertSame(1, $recipe->revision_count);

        // Admin rejects with reason; owner sees reason on /my-submissions and NO "Kirim Makanan" button
        $this->actingAs($admin)
            ->patch("/recipes/{$recipe->id}/reject", [
                'rejection_reason' => 'Mohon lengkapi takaran bumbu plecing.',
            ])
            ->assertRedirect();

        $this->actingAs($owner)
            ->get('/my-submissions')
            ->assertStatus(200)
            ->assertSee('Mohon lengkapi takaran bumbu plecing.')
            ->assertDontSee('Kirim Makanan');
    }

    public function test_contributor_level_system_reading_progress_recipe_bonus_and_level_3_story_gate(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $creator = User::factory()->create([
            'role' => 'contributor',
            'can_submit_recipes' => true,
            'contributor_level' => 1,
            'reading_seconds' => 0,
        ]);
        $category = Category::create(['name' => 'Hidangan Utama', 'slug' => 'hidangan-utama']);

        $food = Food::create([
            'category_id' => $category->id,
            'user_id' => $creator->id,
            'name' => 'Babi Guling',
            'slug' => 'babi-guling',
            'origin_area' => 'Gianyar',
            'approval_status' => 'approved',
        ]);

        // Level 1 cannot submit Culinary Story
        $this->actingAs($creator)->get('/stories/create')->assertStatus(403);

        // Reading heartbeat updates DB
        $this->actingAs($creator)
            ->postJson('/reading/heartbeat', [
                'content_type' => 'food',
                'content_id' => $food->id,
                'session_token' => 'sessiontoken12345',
                'delta_seconds' => 20,
            ])
            ->assertStatus(200)
            ->assertJsonPath('credited_seconds', 20);

        $levelService = app(ContributorLevelService::class);
        $this->assertSame(2, $levelService->calculateReadingProgress(600)['reading_level']);

        // Recipe approval grants +5 levels ONCE
        $recipe = Recipe::create([
            'food_id' => $food->id,
            'user_id' => $creator->id,
            'title' => 'Resep Babi Guling',
            'prep_time_minutes' => 30,
            'cook_time_minutes' => 120,
            'servings' => 6,
            'difficulty' => 'sulit',
            'approval_status' => 'pending',
        ]);

        $this->actingAs($admin)->patch("/recipes/{$recipe->id}/approve")->assertRedirect();
        $creator->refresh();
        $this->assertSame(6, $creator->contributor_level);
        $this->assertSame(1, ContributorLevelLog::where('source', 'recipe_bonus')->where('recipe_id', $recipe->id)->count());

        // Now Level 6 >= 3 can submit Culinary Story
        $this->actingAs($creator)->get('/stories/create')->assertStatus(200);
    }

    public function test_culinary_story_submission_multiple_photos_and_admin_approval_workflow(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $creator = User::factory()->create([
            'role' => 'contributor',
            'can_submit_recipes' => true,
            'contributor_level' => 3,
        ]);

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');

        $response = $this->actingAs($creator)->post('/stories', [
            'title' => 'Kisah Warung Lawar Kuwir Ubud',
            'content' => str_repeat('Kisah turun-temurun meracik lawar kuwir dengan bumbu base genep di Ubud. ', 3),
            'thumbnail' => UploadedFile::fake()->createWithContent('thumb.png', $pngBytes),
            'gallery_images' => [
                UploadedFile::fake()->createWithContent('gal1.png', $pngBytes),
                UploadedFile::fake()->createWithContent('gal2.png', $pngBytes),
                UploadedFile::fake()->createWithContent('gal3.png', $pngBytes),
            ],
        ]);

        $response->assertRedirect(route('submissions.index'));

        $story = CulinaryStory::where('title', 'Kisah Warung Lawar Kuwir Ubud')->firstOrFail();
        $this->assertSame('pending', $story->approval_status);
        $this->assertCount(3, $story->gallery_images ?? []);

        // User sees Menunggu story in Kiriman Saya
        $this->actingAs($creator)
            ->get('/my-submissions')
            ->assertStatus(200)
            ->assertSee('Kisah Warung Lawar Kuwir Ubud')
            ->assertSee('Menunggu');

        // Public stories page hides pending story
        $this->get('/stories')
            ->assertStatus(200)
            ->assertDontSee('Kisah Warung Lawar Kuwir Ubud');

        // Admin sees story in Story Submissions
        $this->actingAs($admin)
            ->get('/admin/stories?status=pending')
            ->assertStatus(200)
            ->assertSee('Kisah Warung Lawar Kuwir Ubud');

        // Admin rejects with reason -> user sees reason in My Submissions
        $this->actingAs($admin)
            ->patch("/admin/stories/{$story->id}/reject", [
                'rejection_reason' => 'Tambahkan sumber sejarah daerah Ubud.',
            ])
            ->assertRedirect();

        $story->refresh();
        $this->assertSame('rejected', $story->approval_status);
        $this->assertSame('Tambahkan sumber sejarah daerah Ubud.', $story->rejection_reason);

        $this->actingAs($creator)
            ->get('/my-submissions')
            ->assertStatus(200)
            ->assertSee('Tambahkan sumber sejarah daerah Ubud.');

        // Admin approves -> becomes public and clears rejection reason
        $this->actingAs($admin)
            ->patch("/admin/stories/{$story->id}/approve")
            ->assertRedirect();

        $story->refresh();
        $this->assertSame('approved', $story->approval_status);
        $this->assertNull($story->rejection_reason);

        $this->get('/stories')
            ->assertStatus(200)
            ->assertSee('Kisah Warung Lawar Kuwir Ubud');

        // Verify main thumbnail and ALL 3 gallery images render on the story detail page
        $detailResponse = $this->get('/stories/'.$story->slug)->assertStatus(200);
        $detailResponse->assertSee(ltrim((string) $story->thumbnail, '/'));
        foreach ($story->gallery_images ?? [] as $galleryPath) {
            $detailResponse->assertSee(ltrim((string) $galleryPath, '/'));
        }

        // Verify another story's photos never leak into this story
        $otherStory = CulinaryStory::create([
            'user_id' => $creator->id,
            'title' => 'Cerita Lain Tabanan',
            'slug' => 'cerita-lain-tabanan',
            'content' => str_repeat('Konten cerita lain dari Tabanan yang cukup panjang. ', 3),
            'thumbnail' => '/storage/stories/unique-tabanan-thumb.png',
            'gallery_images' => ['/storage/stories/gallery/unique-tabanan-gal.png'],
            'approval_status' => 'approved',
        ]);
        $detailResponse->assertDontSee('unique-tabanan-thumb.png');
        $detailResponse->assertDontSee('unique-tabanan-gal.png');
        $this->assertNotSame($story->id, $otherStory->id);
    }

    public function test_culinary_story_rejects_more_than_six_gallery_photos(): void
    {
        Storage::fake('public');

        $creator = User::factory()->create([
            'role' => 'contributor',
            'can_submit_recipes' => true,
            'contributor_level' => 3,
        ]);

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
        $tooManyPhotos = [];
        for ($i = 1; $i <= 7; $i++) {
            $tooManyPhotos[] = UploadedFile::fake()->createWithContent("photo{$i}.png", $pngBytes);
        }

        $this->actingAs($creator)
            ->post('/stories', [
                'title' => 'Cerita Dengan Tujuh Foto',
                'content' => str_repeat('Konten cerita kuliner Bali yang cukup panjang untuk validasi. ', 3),
                'gallery_images' => $tooManyPhotos,
            ])
            ->assertSessionHasErrors('gallery_images');
    }

    public function test_dynamic_beranda_photo_of_the_day_and_about_expandable_cards(): void
    {
        $creator = User::factory()->create(['role' => 'user', 'name' => 'Made Karya']);
        $category = Category::create(['name' => 'Hidangan Utama', 'slug' => 'hidangan-utama']);

        Food::create([
            'category_id' => $category->id,
            'user_id' => $creator->id,
            'name' => 'Sate Lilit Klungkung',
            'slug' => 'sate-lilit-klungkung',
            'origin_area' => 'Klungkung',
            'short_description' => 'Sate lilit ikan laut khas Klungkung.',
            'thumbnail' => '/Assets/images/baliculinarylogo.png',
            'approval_status' => 'approved',
        ]);

        Food::create([
            'category_id' => $category->id,
            'user_id' => $creator->id,
            'name' => 'Makanan Pending Rahasia',
            'slug' => 'makanan-pending-rahasia',
            'origin_area' => 'Badung',
            'thumbnail' => '/Assets/images/baliculinarylogo.png',
            'approval_status' => 'pending',
        ]);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('baliculinarylogo.png')
            ->assertSee('Photo of the Day')
            ->assertSee('Sate Lilit Klungkung')
            ->assertDontSee('Makanan Pending Rahasia')
            ->assertDontSee('class="home-dynamic-section" data-reveal', false);

        $this->get('/photo-of-the-day')
            ->assertStatus(200)
            ->assertSee('Sate Lilit Klungkung')
            ->assertSee('Made Karya')
            ->assertDontSee('Makanan Pending Rahasia');

        $this->get('/about')
            ->assertStatus(200)
            ->assertSee('data-expand-card')
            ->assertSee('data-expand-close')
            ->assertSee('about-card-full')
            ->assertSee('Cerita di Balik Bali Culinary')
            ->assertSee('Visi &amp; Misi', false)
            ->assertSee('Mari lestarikan kuliner Bali bersama Bali Culinary');
    }

    public function test_beranda_still_renders_cleanly_when_database_is_empty(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Dari Rasa')
            ->assertSee('Photo of the Day')
            ->assertSee('Mari lestarikan kuliner Bali bersama Bali Culinary');
    }

    public function test_mobile_dashboard_capsule_drawer_and_canonical_logo_across_roles(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $helper = User::factory()->create(['role' => 'helper']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)
            ->get('/account')
            ->assertStatus(200)
            ->assertSee('mobile-dash-capsule-btn')
            ->assertSee('data-drawer-open')
            ->assertSee('baliculinarylogo.png');

        $this->actingAs($admin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('mobile-dash-capsule-btn')
            ->assertSee('data-drawer-open')
            ->assertSee('baliculinarylogo.png');

        $this->actingAs($helper)
            ->get('/admin/stories')
            ->assertStatus(200)
            ->assertSee('mobile-dash-capsule-btn')
            ->assertSee('data-drawer-open')
            ->assertSee('baliculinarylogo.png');
    }

    public function test_only_owner_or_admin_can_delete_recipe_and_story_submissions(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $helper = User::factory()->create(['role' => 'helper']);
        $owner = User::factory()->create([
            'role' => 'user',
            'can_submit_recipes' => true,
            'contributor_level' => 4,
        ]);
        $otherContributor = User::factory()->create([
            'role' => 'user',
            'can_submit_recipes' => true,
            'contributor_level' => 5,
        ]);

        $category = Category::create(['name' => 'Hidangan Utama', 'slug' => 'hidangan-utama']);
        $food = Food::create([
            'category_id' => $category->id,
            'name' => 'Bebek Betutu',
            'slug' => 'bebek-betutu',
            'origin_area' => 'Gianyar',
            'approval_status' => 'approved',
        ]);

        $recipeByOwner = Recipe::create([
            'food_id' => $food->id,
            'user_id' => $owner->id,
            'title' => 'Resep Bebek Betutu Milik Owner',
            'difficulty' => 'sedang',
            'approval_status' => 'pending',
        ]);

        $recipeForAdmin = Recipe::create([
            'food_id' => $food->id,
            'user_id' => $owner->id,
            'title' => 'Resep Untuk Dihapus Admin',
            'difficulty' => 'mudah',
            'approval_status' => 'approved',
        ]);

        $storyByOwner = CulinaryStory::create([
            'food_id' => $food->id,
            'user_id' => $owner->id,
            'title' => 'Cerita Bebek Betutu Owner',
            'slug' => 'cerita-bebek-betutu-owner',
            'content' => str_repeat('Kisah memasak bebek betutu di dapur tradisional Bali. ', 3),
            'approval_status' => 'pending',
        ]);

        $storyForAdmin = CulinaryStory::create([
            'food_id' => $food->id,
            'user_id' => $owner->id,
            'title' => 'Cerita Untuk Dihapus Admin',
            'slug' => 'cerita-untuk-dihapus-admin',
            'content' => str_repeat('Kisah kuliner Bali untuk pengujian hapus oleh admin. ', 3),
            'approval_status' => 'approved',
        ]);

        // Another contributor CANNOT delete owner's recipe or story
        $this->actingAs($otherContributor)->delete("/recipes/{$recipeByOwner->id}")->assertStatus(403);
        $this->actingAs($otherContributor)->delete("/stories/{$storyByOwner->id}")->assertStatus(403);

        // Helper CANNOT delete other user's recipe or story
        $this->actingAs($helper)->delete("/recipes/{$recipeByOwner->id}")->assertStatus(403);
        $this->actingAs($helper)->delete("/stories/{$storyByOwner->id}")->assertStatus(403);

        $this->assertDatabaseHas('recipes', ['id' => $recipeByOwner->id]);
        $this->assertDatabaseHas('culinary_stories', ['id' => $storyByOwner->id]);

        // Owner CAN delete their own recipe and story
        $this->actingAs($owner)->delete("/recipes/{$recipeByOwner->id}")->assertRedirect();
        $this->actingAs($owner)->delete("/stories/{$storyByOwner->id}")->assertRedirect();
        $this->assertDatabaseMissing('recipes', ['id' => $recipeByOwner->id]);
        $this->assertDatabaseMissing('culinary_stories', ['id' => $storyByOwner->id]);

        // Admin CAN delete any user's recipe and story
        $this->actingAs($admin)->delete("/recipes/{$recipeForAdmin->id}")->assertRedirect();
        $this->actingAs($admin)->delete("/stories/{$storyForAdmin->id}")->assertRedirect();
        $this->assertDatabaseMissing('recipes', ['id' => $recipeForAdmin->id]);
        $this->assertDatabaseMissing('culinary_stories', ['id' => $storyForAdmin->id]);
    }

    public function test_food_detail_rating_synchronization_low_rating_feedback_and_edit_delete_reviews(): void
    {
        $user1 = User::factory()->create(['role' => 'user', 'name' => 'Putu Sari']);
        $user2 = User::factory()->create(['role' => 'user', 'name' => 'Kadek Yoga']);
        $user3 = User::factory()->create(['role' => 'user', 'name' => 'Komang Budi']);

        $category = Category::create(['name' => 'Hidangan Utama', 'slug' => 'hidangan-utama']);
        $food = Food::create([
            'category_id' => $category->id,
            'name' => 'Nasi Campur Bali',
            'slug' => 'nasi-campur-bali',
            'origin_area' => 'Denpasar',
            'short_description' => 'Nasi campur khas Bali lengkap dengan sate lilit dan lawar.',
            'approval_status' => 'approved',
        ]);

        // Initial state: 0 reviews -> shows 0.0 (never dummy 4.8), no separate "Beri Rating" form, no <select name="rating">
        $this->get('/food-detail/nasi-campur-bali')
            ->assertStatus(200)
            ->assertSee('0.0')
            ->assertSee('0 ulasan')
            ->assertDontSee('4.8')
            ->assertDontSee('Beri Rating')
            ->assertDontSee('<select name="rating"', false);

        // Scenario 3: Rating 2 without reason -> fails backend validation
        $this->actingAs($user1)
            ->post('/foods/nasi-campur-bali/reviews', [
                'rating' => 2,
                'comment' => 'Kurang cocok di lidah saya.',
            ])
            ->assertSessionHasErrors('feedback_reasons');
        $this->assertSame(0, Review::where('food_id', $food->id)->count());

        // Scenario 5a: Rating 1 with "Lainnya" but empty feedback_other -> fails backend validation
        $this->actingAs($user1)
            ->post('/foods/nasi-campur-bali/reviews', [
                'rating' => 1,
                'feedback_reasons' => ['Lainnya'],
                'feedback_other' => '   ',
            ])
            ->assertSessionHasErrors('feedback_other');

        // Scenario 5b: Rating 1 with "Lainnya" + explanation -> succeeds & syncs top + review summary to 1.0 / 5 (1 ulasan)
        $this->actingAs($user1)
            ->post('/foods/nasi-campur-bali/reviews', [
                'rating' => 1,
                'feedback_reasons' => ['Lainnya'],
                'feedback_other' => 'Bumbu terlalu asin saat mengikuti takaran garam.',
                'comment' => 'Mohon diperbaiki takarannya.',
            ])
            ->assertRedirect();

        $review1 = Review::where('food_id', $food->id)->where('user_id', $user1->id)->firstOrFail();
        $this->assertSame(1, $review1->rating);
        $this->assertSame(['Lainnya'], $review1->feedback_reasons);
        $this->assertSame('Bumbu terlalu asin saat mengikuti takaran garam.', $review1->feedback_other);

        $this->actingAs($user1)
            ->get('/food-detail/nasi-campur-bali')
            ->assertStatus(200)
            ->assertSee('1.0')
            ->assertSee('1 ulasan')
            ->assertDontSee('4.8')
            ->assertSee('Edit Ulasan')
            ->assertSee('Hapus Ulasan');

        // Scenario 4: Rating 2 with valid reason succeeds
        $this->actingAs($user2)
            ->post('/foods/nasi-campur-bali/reviews', [
                'rating' => 2,
                'feedback_reasons' => ['Langkah memasak kurang jelas'],
            ])
            ->assertRedirect();
        $this->assertSame(2, Review::where('food_id', $food->id)->count());

        // Scenario 1 & 2: Rating 3 and 5 without reason succeed
        $this->actingAs($user3)
            ->post('/foods/nasi-campur-bali/reviews', [
                'rating' => 3,
                'comment' => 'Cukup enak.',
            ])
            ->assertRedirect();

        // Security: user2 CANNOT edit or delete user1's review (403 Forbidden)
        $this->actingAs($user2)
            ->put("/reviews/{$review1->id}", ['rating' => 5, 'comment' => 'Diubah orang lain'])
            ->assertStatus(403);
        $this->actingAs($user2)
            ->delete("/reviews/{$review1->id}")
            ->assertStatus(403);

        // Owner edits review1 from 1 -> 5 (updates same record, clears low-rating reasons, no duplicate!)
        $this->actingAs($user1)
            ->put("/reviews/{$review1->id}", [
                'rating' => 5,
                'comment' => 'Setelah dicoba ulang ternyata enak sekali!',
            ])
            ->assertRedirect();

        $review1->refresh();
        $this->assertSame(5, $review1->rating);
        $this->assertNull($review1->feedback_reasons);
        $this->assertNull($review1->feedback_other);
        $this->assertSame(3, Review::where('food_id', $food->id)->count());

        // Delete user2 and user3 reviews, then add user2 as 4/5 -> average of 5 and 4 = 4.5 (2 ulasan)
        $review2 = Review::where('food_id', $food->id)->where('user_id', $user2->id)->firstOrFail();
        $review3 = Review::where('food_id', $food->id)->where('user_id', $user3->id)->firstOrFail();

        $this->actingAs($user3)->delete("/reviews/{$review3->id}")->assertRedirect();
        $this->assertDatabaseMissing('reviews', ['id' => $review3->id]);

        $this->actingAs($user2)
            ->put("/reviews/{$review2->id}", ['rating' => 4, 'comment' => 'Mantap!'])
            ->assertRedirect();

        $this->get('/food-detail/nasi-campur-bali')
            ->assertStatus(200)
            ->assertSee('4.5')
            ->assertSee('2 ulasan');
    }

    public function test_explore_asymmetric_featured_showcase_daily_rotation_filters_add_recipe_and_food_edit(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $regularUser = User::factory()->create(['role' => 'user', 'can_submit_recipes' => false]);
        $contributor = User::factory()->create(['role' => 'contributor', 'can_submit_recipes' => true]);

        $catMain = Category::create(['name' => 'Hidangan Utama', 'slug' => 'hidangan-utama']);
        $catSnack = Category::create(['name' => 'Jajanan Tradisional', 'slug' => 'jajanan-tradisional']);

        // 1 review of 5.0 (below 2-review threshold)
        $singleReviewFood = Food::create([
            'category_id' => $catMain->id,
            'name' => 'Sate Kakul',
            'slug' => 'sate-kakul',
            'origin_area' => 'Ubud',
            'short_description' => 'Sate kakul bumbu rempah khas Ubud.',
            'approval_status' => 'approved',
        ]);
        Review::create(['user_id' => $regularUser->id, 'food_id' => $singleReviewFood->id, 'rating' => 5]);

        // 2 reviews of 5 & 4 => avg 4.5 (meets 2-review threshold -> must win Highest Rated!)
        $topQualifiedFood = Food::create([
            'category_id' => $catMain->id,
            'name' => 'Ayam Betutu Juara',
            'slug' => 'ayam-betutu-juara',
            'origin_area' => 'Gilimanuk',
            'short_description' => 'Ayam betutu rempah lengkap khas Gilimanuk.',
            'approval_status' => 'approved',
        ]);
        Recipe::create([
            'food_id' => $topQualifiedFood->id,
            'user_id' => $admin->id,
            'title' => 'Resep Ayam Betutu Juara',
            'cook_time_minutes' => 90,
            'difficulty' => 'sulit',
            'approval_status' => 'approved',
        ]);
        Review::create(['user_id' => $regularUser->id, 'food_id' => $topQualifiedFood->id, 'rating' => 5]);
        Review::create(['user_id' => $contributor->id, 'food_id' => $topQualifiedFood->id, 'rating' => 4]);

        // 2 reviews of 4 & 4 => avg 4.0
        $secondQualifiedFood = Food::create([
            'category_id' => $catMain->id,
            'name' => 'Tipat Blayag Buleleng',
            'slug' => 'tipat-blayag-buleleng',
            'origin_area' => 'Buleleng',
            'short_description' => 'Tipat blayag kuah kuning gurih khas Buleleng.',
            'approval_status' => 'approved',
        ]);
        Review::create(['user_id' => $regularUser->id, 'food_id' => $secondQualifiedFood->id, 'rating' => 4]);
        Review::create(['user_id' => $contributor->id, 'food_id' => $secondQualifiedFood->id, 'rating' => 4]);

        // 0 reviews, fast cook time (20m), Mudah
        $quickSnackFood = Food::create([
            'category_id' => $catSnack->id,
            'name' => 'Jaje Laklak Tabanan',
            'slug' => 'jaje-laklak-tabanan',
            'origin_area' => 'Tabanan',
            'short_description' => 'Kue tradisional tepung beras dengan kelapa dan gula aren.',
            'approval_status' => 'approved',
        ]);
        Recipe::create([
            'food_id' => $quickSnackFood->id,
            'user_id' => $admin->id,
            'title' => 'Resep Jaje Laklak',
            'cook_time_minutes' => 20,
            'difficulty' => 'mudah',
            'approval_status' => 'approved',
        ]);

        // Pending food with three 5-star reviews -> MUST NEVER appear in Highest Rated, Random Featured, or Catalogue
        $pendingFood = Food::create([
            'category_id' => $catMain->id,
            'name' => 'Resep Rahasia Pending',
            'slug' => 'resep-rahasia-pending',
            'origin_area' => 'Badung',
            'short_description' => 'Belum disetujui admin.',
            'approval_status' => 'pending',
        ]);
        Review::create(['user_id' => $admin->id, 'food_id' => $pendingFood->id, 'rating' => 5]);
        Review::create(['user_id' => $regularUser->id, 'food_id' => $pendingFood->id, 'rating' => 5]);
        Review::create(['user_id' => $contributor->id, 'food_id' => $pendingFood->id, 'rating' => 5]);

        // Guest visit: sees Highest Rated + 2 unique Random Featured + Explore All Recipes, NO "+ Tambah Resep"
        $res1 = $this->get('/explore');
        $res1->assertStatus(200)
            ->assertSee('HIGHEST RATED')
            ->assertSee('FEATURED PICK')
            ->assertSee('Explore All Recipes')
            ->assertSee('Ayam Betutu Juara')
            ->assertDontSee('Resep Rahasia Pending')
            ->assertDontSee('+ Tambah Resep');

        $highest = $res1->viewData('highestRatedRecipe');
        $randoms1 = $res1->viewData('randomFeaturedRecipes');
        $catalogueFoods = $res1->viewData('foods');

        $this->assertSame('ayam-betutu-juara', $highest['slug']);
        $this->assertSame(4.5, $highest['rating']);
        $this->assertSame(2, $highest['reviews_count']);
        $this->assertCount(2, $randoms1);
        $this->assertNotSame($randoms1[0]['slug'], $randoms1[1]['slug']);
        $this->assertNotContains('ayam-betutu-juara', array_column($randoms1, 'slug'));
        $this->assertNotContains('resep-rahasia-pending', array_column($randoms1, 'slug'));
        $this->assertCount(4, $catalogueFoods);

        // Second refresh on same day keeps the exact same 2 Random Featured recipes
        $res2 = $this->get('/explore');
        $randoms2 = $res2->viewData('randomFeaturedRecipes');
        $this->assertSame(array_column($randoms1, 'slug'), array_column($randoms2, 'slug'));

        // Permission check for "+ Tambah Resep"
        $this->actingAs($regularUser)->get('/explore')->assertDontSee('+ Tambah Resep');
        $this->actingAs($contributor)->get('/explore')->assertSee('+ Tambah Resep')->assertSee(route('recipe.create'), false);

        // Search, category, difficulty, and cooking-time filters operate on the full catalogue
        $this->get('/explore?search=Laklak')
            ->assertStatus(200)
            ->assertViewHas('totalFilteredCount', 1);

        $this->get('/explore?category=Jajanan+Tradisional&difficulty=Mudah&cook_time=fast')
            ->assertStatus(200)
            ->assertViewHas('totalFilteredCount', 1);

        // Admin Food Management Edit form loads & updates cleanly
        $this->actingAs($admin)
            ->get("/foods/{$quickSnackFood->id}/edit")
            ->assertStatus(200)
            ->assertSee('Detail Katalog Makanan')
            ->assertSee('Perbarui Makanan')
            ->assertSee('Batal');

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
        $this->actingAs($admin)
            ->put("/foods/{$quickSnackFood->id}", [
                'name' => 'Jaje Laklak Pandan Asli',
                'category_id' => $catSnack->id,
                'origin_area' => 'Tabanan',
                'short_description' => 'Jaje laklak pandan tradisional khas Tabanan dengan sirup gula aren.',
                'thumbnail' => UploadedFile::fake()->createWithContent('laklak.png', $pngBytes),
            ])
            ->assertRedirect(route('foods.index'));

        $quickSnackFood->refresh();
        $this->assertSame('Jaje Laklak Pandan Asli', $quickSnackFood->name);
        $this->assertNotNull($quickSnackFood->thumbnail);
    }

    public function test_selective_bottom_to_top_page_transition_applies_only_to_five_main_sections(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $helper = User::factory()->create(['role' => 'helper']);
        $user = User::factory()->create(['role' => 'user', 'can_submit_recipes' => true]);
        $category = Category::create(['name' => 'Hidangan Utama', 'slug' => 'hidangan-utama']);
        Food::create([
            'category_id' => $category->id,
            'name' => 'Lawar Klungah',
            'slug' => 'lawar-klungah',
            'origin_area' => 'Klungkung',
            'approval_status' => 'approved',
        ]);

        // 1-4. Public main sections MUST include the selective bottom-to-top transition class
        foreach (['/', '/explore', '/recipe', '/stories', '/about'] as $includedPath) {
            $this->get($includedPath)
                ->assertStatus(200)
                ->assertSee('page-rise-section', false)
                ->assertSee('data-page-rise', false);
        }

        // Excluded guest pages (Login, Register, Change Password) MUST NOT include page-rise-section
        foreach (['/login', '/register', '/change-password'] as $authPath) {
            $this->get($authPath)
                ->assertStatus(200)
                ->assertDontSee('page-rise-section', false);
        }

        // 5. User Profile (/account) MUST include the selective bottom-to-top transition class
        $this->actingAs($user)
            ->get('/account')
            ->assertStatus(200)
            ->assertSee('page-rise-section', false)
            ->assertSee('data-page-rise', false);

        // Excluded secondary/sub-pages MUST NOT include page-rise-section
        foreach (['/photo-of-the-day', '/food-detail/lawar-klungah', '/favorites', '/my-submissions', '/account/edit'] as $excludedUserPath) {
            $this->actingAs($user)
                ->get($excludedUserPath)
                ->assertStatus(200)
                ->assertDontSee('page-rise-section', false);
        }

        // /recipe/create requires Contributor/Helper/Admin and also excludes page-rise-section
        $this->actingAs($helper)
            ->get('/recipe/create')
            ->assertStatus(200)
            ->assertDontSee('page-rise-section', false);

        // Excluded Admin & Helper management pages MUST NOT include page-rise-section
        foreach (['/admin', '/foods', '/admin/users', '/admin/stories', '/admin/recipe-approvals'] as $adminPath) {
            $this->actingAs($admin)
                ->get($adminPath)
                ->assertStatus(200)
                ->assertDontSee('page-rise-section', false);
        }

        $this->actingAs($helper)
            ->get('/admin/recipe-approvals')
            ->assertStatus(200)
            ->assertDontSee('page-rise-section', false);
    }

    public function test_final_bug_fixes_about_contribution_profile_edit_helper_navigation_and_edit_recipe(): void
    {
        $helper = User::factory()->create(['role' => 'helper']);
        $user = User::factory()->create(['role' => 'user', 'can_submit_recipes' => true]);
        $category = Category::create(['name' => 'Hidangan Utama', 'slug' => 'hidangan-utama']);
        $food = Food::create([
            'category_id' => $category->id,
            'name' => 'Sate Kakul',
            'slug' => 'sate-kakul',
            'origin_area' => 'Ubud',
            'approval_status' => 'approved',
        ]);
        $recipe = Recipe::create([
            'food_id' => $food->id,
            'user_id' => $user->id,
            'title' => 'Resep Sate Kakul Ubud',
            'difficulty' => 'sedang',
            'approval_status' => 'pending',
        ]);

        // 1. About Us contribution guide button & guest login prompt
        $this->get('/about')
            ->assertStatus(200)
            ->assertSee('about-card-hint-btn')
            ->assertSee('Klik untuk cara berkontribusi')
            ->assertSee('Masuk untuk Berkontribusi');

        // 2. Edit Profile button spacing container
        $this->actingAs($user)
            ->get('/account/edit')
            ->assertStatus(200)
            ->assertSee('profile-edit-actions')
            ->assertSee('Simpan Perubahan')
            ->assertSee('Batal');

        // 3 & 4. Helper Edit Resep back button returns to Persetujuan Resep (not /recipes) + refined UI
        $this->actingAs($helper)
            ->get("/recipes/{$recipe->id}/edit")
            ->assertStatus(200)
            ->assertSee('Kembali ke Persetujuan Resep')
            ->assertSee(route('admin.recipes.approvals'), false)
            ->assertSee('Simpan Perubahan Resep')
            ->assertSee('recipe-edit-actions');

        // 5, 6, 7. Helper Dashboard includes Beranda & Profil Saya, loads animations.js for Menu Dashboard, hides Admin-only links
        $this->actingAs($helper)
            ->get('/admin/recipe-approvals')
            ->assertStatus(200)
            ->assertSee('Beranda')
            ->assertSee('Profil Saya')
            ->assertSee('animations.js')
            ->assertDontSee('User Management')
            ->assertDontSee('Food Management');
    }

    public function test_homepage_uses_official_banner_beranda_consistently(): void
    {
        for ($attempt = 1; $attempt <= 3; $attempt++) {
            $this->get('/')
                ->assertStatus(200)
                ->assertSee('Assets/images/banner-beranda.png', false)
                ->assertSee('fetchpriority="high"', false)
                ->assertDontSee('banner-home.png', false)
                ->assertDontSee('hero-fixed-bg', false);
        }
    }

    public function test_centralized_my_activity_page_and_profile_navigation(): void
    {
        $user = User::factory()->create(['role' => 'user', 'name' => 'Kadek Pembaca']);
        $freshUser = User::factory()->create(['role' => 'user', 'name' => 'Komang Baru']);

        $category = Category::create(['name' => 'Hidangan Utama', 'slug' => 'hidangan-utama']);
        $food = Food::create([
            'category_id' => $category->id,
            'name' => 'Tipat Cantok Badung',
            'slug' => 'tipat-cantok-badung',
            'origin_area' => 'Badung',
            'short_description' => 'Tipat sayur rebus dengan bumbu kacang ulek segar khas Bali.',
            'approval_status' => 'approved',
        ]);
        Recipe::create([
            'food_id' => $food->id,
            'user_id' => $user->id,
            'title' => 'Resep Tipat Cantok Badung',
            'difficulty' => 'mudah',
            'approval_status' => 'approved',
        ]);

        // Visit detail page, toggle favorite, and write review
        $this->actingAs($user)->get('/food-detail/tipat-cantok-badung')->assertStatus(200);
        $this->actingAs($user)->post('/favorites/toggle/tipat-cantok-badung')->assertRedirect();
        $this->actingAs($user)->post('/foods/tipat-cantok-badung/reviews', [
            'rating' => 5,
            'comment' => 'Bumbu kacangnya terasa kencur segar dan pas.',
        ])->assertRedirect();

        // Profile connects all three sections to centralized Aktivitas Saya page
        $this->actingAs($user)
            ->get('/account')
            ->assertStatus(200)
            ->assertSee('Favorit Saya')
            ->assertSee('Ulasan Saya')
            ->assertSee('Terakhir Dilihat')
            ->assertSee(route('activity.index', ['tab' => 'favorites']), false)
            ->assertSee(route('activity.index', ['tab' => 'reviews']), false)
            ->assertSee(route('activity.index', ['tab' => 'recent']), false);

        // Centralized Aktivitas Saya displays real Favorites, Reviews, and Recently Viewed
        $this->actingAs($user)
            ->get('/my-activity?tab=favorites')
            ->assertStatus(200)
            ->assertSee('Aktivitas')
            ->assertSee('Favorit Saya')
            ->assertSee('Ulasan Saya')
            ->assertSee('Terakhir Dilihat')
            ->assertSee('Tipat Cantok Badung')
            ->assertSee('Bumbu kacangnya terasa kencur segar dan pas.');

        // Fresh user sees honest empty states with zero fabricated entries
        $this->actingAs($freshUser)
            ->get('/my-activity')
            ->assertStatus(200)
            ->assertSee('Belum ada makanan favorit')
            ->assertSee('Belum ada ulasan')
            ->assertSee('Belum ada riwayat kunjungan')
            ->assertDontSee('Tipat Cantok Badung');
    }

    public function test_helper_profile_dasbor_saya_and_strict_own_content_visit_chart(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Admin Utama']);
        $helperA = User::factory()->create(['role' => 'helper', 'name' => 'Wayan Helper']);
        $helperB = User::factory()->create(['role' => 'helper', 'name' => 'Nyoman Helper Lain']);
        $regularUser = User::factory()->create(['role' => 'user', 'name' => 'Putu Biasa']);

        // Regular user and Admin cannot open Helper-only /helper/dashboard
        $this->actingAs($regularUser)->get('/helper/dashboard')->assertStatus(403);
        $this->actingAs($admin)->get('/helper/dashboard')->assertStatus(403);

        // Helper Profile shows single Dasbor Saya entry instead of separate moderation links
        $this->actingAs($helperA)
            ->get('/account')
            ->assertStatus(200)
            ->assertSee('Dasbor Saya')
            ->assertSee(route('helper.dashboard'), false)
            ->assertDontSee('Persetujuan Resep')
            ->assertDontSee('Manajemen Cerita')
            ->assertDontSee('Admin Dashboard');

        // Admin logo links back to Admin Dashboard & admin subpages load animations.js + Indonesian tabs
        $this->actingAs($admin)
            ->get('/admin/contributors')
            ->assertStatus(200)
            ->assertSee('href="'.route('admin.dashboard').'"', false)
            ->assertSee('animations.js')
            ->assertSee('Semua')
            ->assertSee('Menunggu')
            ->assertSee('Disetujui')
            ->assertSee('Ditolak');

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertStatus(200)
            ->assertSee('Manajemen Pengguna')
            ->assertSee('animations.js');

        $category = Category::create(['name' => 'Hidangan Utama', 'slug' => 'hidangan-utama']);

        // Helper A published food + recipe + story
        $foodA = Food::create([
            'category_id' => $category->id,
            'user_id' => $helperA->id,
            'name' => 'Lawar Gurita Karangasem',
            'slug' => 'lawar-gurita-karangasem',
            'origin_area' => 'Karangasem',
            'approval_status' => 'approved',
        ]);
        Recipe::create([
            'food_id' => $foodA->id,
            'user_id' => $helperA->id,
            'title' => 'Resep Lawar Gurita Karangasem',
            'difficulty' => 'sedang',
            'approval_status' => 'approved',
        ]);
        $storyA = CulinaryStory::create([
            'food_id' => $foodA->id,
            'user_id' => $helperA->id,
            'title' => 'Tradisi Lawar Pesisir Karangasem',
            'slug' => 'tradisi-lawar-pesisir-karangasem',
            'content' => str_repeat('Catatan tradisi nelayan Karangasem mengolah gurita segar dengan bumbu Bali. ', 3),
            'approval_status' => 'approved',
        ]);

        // Helper A unpublished food & story (must NOT count in published visit chart)
        $pendingFoodA = Food::create([
            'category_id' => $category->id,
            'user_id' => $helperA->id,
            'name' => 'Jukut Undis Pending',
            'slug' => 'jukut-undis-pending',
            'origin_area' => 'Buleleng',
            'approval_status' => 'pending',
        ]);
        CulinaryStory::create([
            'food_id' => $pendingFoodA->id,
            'user_id' => $helperA->id,
            'title' => 'Cerita Undis Belum Disetujui',
            'slug' => 'cerita-undis-belum-disetujui',
            'content' => str_repeat('Cerita kuliner yang masih menunggu persetujuan tim. ', 3),
            'approval_status' => 'pending',
        ]);

        // Helper B published food & story (must NOT leak into Helper A's chart)
        $foodB = Food::create([
            'category_id' => $category->id,
            'user_id' => $helperB->id,
            'name' => 'Serombotan Klungkung',
            'slug' => 'serombotan-klungkung',
            'origin_area' => 'Klungkung',
            'approval_status' => 'approved',
        ]);
        Recipe::create([
            'food_id' => $foodB->id,
            'user_id' => $helperB->id,
            'title' => 'Resep Serombotan Klungkung',
            'difficulty' => 'mudah',
            'approval_status' => 'approved',
        ]);
        $storyB = CulinaryStory::create([
            'food_id' => $foodB->id,
            'user_id' => $helperB->id,
            'title' => 'Cerita Serombotan Pasar Klungkung',
            'slug' => 'cerita-serombotan-pasar-klungkung',
            'content' => str_repeat('Kisah pedagang serombotan di Klungkung sejak pagi hari. ', 3),
            'approval_status' => 'approved',
        ]);

        // Record real site visits:
        // - 2 today on Helper A food, 1 fifteen days ago on Helper A food
        // - 1 today on Helper A story, 2 twenty days ago on Helper A story
        // - Visits on Helper B content, unpublished paths, and general pages (must all be excluded)
        SiteVisit::create(['visit_date' => now()->toDateString(), 'path' => '/food-detail/'.$foodA->slug]);
        SiteVisit::create(['visit_date' => now()->toDateString(), 'path' => '/food-detail/'.$foodA->slug]);
        SiteVisit::create(['visit_date' => now()->subDays(15)->toDateString(), 'path' => '/food-detail/'.$foodA->slug]);

        SiteVisit::create(['visit_date' => now()->toDateString(), 'path' => '/stories/'.$storyA->slug]);
        SiteVisit::create(['visit_date' => now()->subDays(20)->toDateString(), 'path' => '/stories/'.$storyA->slug]);
        SiteVisit::create(['visit_date' => now()->subDays(20)->toDateString(), 'path' => '/stories/'.$storyA->slug]);

        SiteVisit::create(['visit_date' => now()->toDateString(), 'path' => '/food-detail/'.$pendingFoodA->slug]);
        SiteVisit::create(['visit_date' => now()->toDateString(), 'path' => '/stories/cerita-undis-belum-disetujui']);
        SiteVisit::create(['visit_date' => now()->toDateString(), 'path' => '/food-detail/'.$foodB->slug]);
        SiteVisit::create(['visit_date' => now()->toDateString(), 'path' => '/stories/'.$storyB->slug]);
        SiteVisit::create(['visit_date' => now()->toDateString(), 'path' => '/']);
        SiteVisit::create(['visit_date' => now()->toDateString(), 'path' => '/explore']);

        // 7-day range: strictly 2 food visits + 1 story visit = 3 total visits
        $resp7d = $this->actingAs($helperA)
            ->get('/helper/dashboard?range=7d')
            ->assertStatus(200)
            ->assertSee('Selamat Datang, Wayan Helper!')
            ->assertSee('Pengajuan Menunggu')
            ->assertSee('Resep Disetujui')
            ->assertSee('Resep Ditolak')
            ->assertSee('Kiriman Saya')
            ->assertSee('Statistik Kunjungan Konten Saya')
            ->assertSee('7 hari terakhir')
            ->assertSee('30 hari terakhir')
            ->assertSee('Persetujuan Resep')
            ->assertSee('Manajemen Cerita')
            ->assertSee('href="'.route('helper.dashboard').'"', false)
            ->assertDontSee('User Management')
            ->assertDontSee('Food Management');

        $chart7d = $resp7d->viewData('visitChart');
        $this->assertSame(3, $chart7d['total_visits']);
        $this->assertSame(2, $chart7d['total_food_visits']);
        $this->assertSame(1, $chart7d['total_story_visits']);

        // 30-day range: strictly 3 food visits + 3 story visits = 6 total visits
        $resp30d = $this->actingAs($helperA)
            ->get('/helper/dashboard?range=30d')
            ->assertStatus(200);

        $chart30d = $resp30d->viewData('visitChart');
        $this->assertSame(6, $chart30d['total_visits']);
        $this->assertSame(3, $chart30d['total_food_visits']);
        $this->assertSame(3, $chart30d['total_story_visits']);
    }

    public function test_end_to_end_helper_submission_moderation_and_activity_workflow(): void
    {
        Storage::fake('public');

        $helper = User::factory()->create([
            'role' => 'helper',
            'name' => 'Ketut Kurator',
            'can_submit_recipes' => true,
            'contributor_level' => 4,
        ]);

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');

        // 1. Helper submits recipe #1 with photo -> starts as Menunggu -> Helper approves -> becomes public
        $this->actingAs($helper)
            ->post('/recipe', [
                'name' => 'Ayam Guling Gianyar Uji',
                'region' => 'Gianyar',
                'difficulty' => 'Sedang',
                'category' => 'Makanan',
                'cook_time' => '90 menit',
                'servings' => '6 porsi',
                'description' => 'Ayam utuh berbumbu base genep yang dipanggang perlahan hingga kulitnya renyah.',
                'ingredients' => "1 ekor ayam kampung\n4 sdm base genep\n2 batang serai",
                'steps' => [
                    'Lumuri ayam kampung dengan base genep dan air asam.',
                    'Panggang perlahan sambil dioles santan berbumbu hingga matang.',
                ],
                'photo' => UploadedFile::fake()->createWithContent('ayam-guling.png', $pngBytes),
            ])
            ->assertRedirect(route('submissions.index'));

        $approvedRecipe = Recipe::where('title', 'Ayam Guling Gianyar Uji')->firstOrFail();
        $this->assertSame('pending', $approvedRecipe->approval_status);
        $this->assertNotEmpty($approvedRecipe->food?->thumbnail);

        // Before approval, not visible on public Explore
        $this->get('/explore')->assertDontSee('Ayam Guling Gianyar Uji');

        // Helper approves recipe #1 via Persetujuan Resep
        $this->actingAs($helper)
            ->get('/admin/recipe-approvals?status=pending')
            ->assertStatus(200)
            ->assertSee('Ayam Guling Gianyar Uji')
            ->assertSee('Menunggu');

        $this->actingAs($helper)
            ->patch("/recipes/{$approvedRecipe->id}/approve")
            ->assertRedirect();

        // Publicly visible after approval
        $this->get('/explore')->assertStatus(200)->assertSee('Ayam Guling Gianyar Uji');
        $this->get('/food-detail/'.$approvedRecipe->food->slug)->assertStatus(200)->assertSee('Ayam Guling Gianyar Uji');

        // 2. Helper submits recipe #2 -> rejects it -> stays hidden from public
        $this->actingAs($helper)
            ->post('/recipe', [
                'name' => 'Bubuh Mengguh Uji Tolak',
                'region' => 'Buleleng',
                'difficulty' => 'Mudah',
                'category' => 'Makanan',
                'cook_time' => '40 menit',
                'description' => 'Bubur beras gurih khas Buleleng dengan kuah ayam berbumbu.',
                'ingredients' => "200 g beras\n150 g suwiran ayam",
                'steps' => ['Masak beras bersama santan hingga lembut.'],
            ])
            ->assertRedirect(route('submissions.index'));

        $rejectedRecipe = Recipe::where('title', 'Bubuh Mengguh Uji Tolak')->firstOrFail();
        $this->actingAs($helper)
            ->patch("/recipes/{$rejectedRecipe->id}/reject", [
                'rejection_reason' => 'Takaran bumbu kuah ayam belum dicantumkan.',
            ])
            ->assertRedirect();

        $this->get('/explore')->assertDontSee('Bubuh Mengguh Uji Tolak');
        $this->actingAs($helper)
            ->get('/my-submissions')
            ->assertStatus(200)
            ->assertSee('Kiriman')
            ->assertSee('Ditolak')
            ->assertSee('Takaran bumbu kuah ayam belum dicantumkan.');

        // 3. Helper submits story #1 -> approves -> becomes public
        $this->actingAs($helper)
            ->post('/stories', [
                'food_id' => $approvedRecipe->food_id,
                'title' => 'Jejak Dapur Ayam Guling Gianyar',
                'content' => str_repeat('Tradisi memanggang ayam berbumbu lengkap untuk acara keluarga di Gianyar. ', 3),
                'thumbnail' => UploadedFile::fake()->createWithContent('story-main.png', $pngBytes),
                'gallery_images' => [
                    UploadedFile::fake()->createWithContent('story-gal-1.png', $pngBytes),
                ],
            ])
            ->assertRedirect(route('submissions.index'));

        $approvedStory = CulinaryStory::where('title', 'Jejak Dapur Ayam Guling Gianyar')->firstOrFail();
        $this->actingAs($helper)
            ->get('/my-submissions')
            ->assertStatus(200)
            ->assertSee('Jejak Dapur Ayam Guling Gianyar');

        $this->get('/stories')->assertDontSee('Jejak Dapur Ayam Guling Gianyar');

        $this->actingAs($helper)
            ->get('/admin/stories?status=pending')
            ->assertStatus(200)
            ->assertSee('Manajemen Cerita')
            ->assertSee('Jejak Dapur Ayam Guling Gianyar');

        $this->actingAs($helper)
            ->patch("/admin/stories/{$approvedStory->id}/approve")
            ->assertRedirect();

        $this->get('/stories')->assertStatus(200)->assertSee('Jejak Dapur Ayam Guling Gianyar');
        $this->get('/stories/'.$approvedStory->slug)->assertStatus(200)->assertSee('Jejak Dapur Ayam Guling Gianyar');

        // 4. Helper submits story #2 -> rejects -> stays hidden from public
        $this->actingAs($helper)
            ->post('/stories', [
                'title' => 'Cerita Uji Tolak Tabanan',
                'content' => str_repeat('Naskah cerita uji penolakan untuk memastikan moderasi berjalan akurat. ', 3),
            ])
            ->assertRedirect(route('submissions.index'));

        $rejectedStory = CulinaryStory::where('title', 'Cerita Uji Tolak Tabanan')->firstOrFail();
        $this->actingAs($helper)
            ->patch("/admin/stories/{$rejectedStory->id}/reject", [
                'rejection_reason' => 'Mohon lengkapi foto dokumentasi lapangan.',
            ])
            ->assertRedirect();

        $this->actingAs($helper)
            ->get('/my-submissions')
            ->assertStatus(200)
            ->assertSee('Mohon lengkapi foto dokumentasi lapangan.');

        $this->get('/stories')->assertDontSee('Cerita Uji Tolak Tabanan');

        // 5. Verify Helper Dashboard visit stats reflect the public visits to approved content above
        $dashResp = $this->actingAs($helper)
            ->get('/helper/dashboard')
            ->assertStatus(200)
            ->assertSee('Selamat Datang, Ketut Kurator!');

        $visitData = $dashResp->viewData('visitChart');
        $this->assertGreaterThanOrEqual(1, $visitData['total_food_visits']);
        $this->assertGreaterThanOrEqual(1, $visitData['total_story_visits']);
    }

    public function test_helper_cannot_reject_or_reapprove_already_approved_items_and_profile_shows_review_image(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Admin Utama']);
        $helper = User::factory()->create(['role' => 'helper', 'name' => 'Helper Kurator']);
        $user = User::factory()->create(['role' => 'user', 'name' => 'User Biasa']);

        $category = Category::firstOrCreate(['name' => 'Makanan'], ['slug' => 'makanan']);

        $food = Food::create([
            'name' => 'Tipat Blayag Uji',
            'slug' => 'tipat-blayag-uji',
            'category_id' => $category->id,
            'origin_area' => 'Buleleng',
            'short_description' => 'Tipat Blayag khas Buleleng dengan kuah kuning kental.',
            'thumbnail' => 'Assets/images/foods/tipat.jpg',
            'approval_status' => 'approved',
        ]);

        $recipe = Recipe::create([
            'food_id' => $food->id,
            'user_id' => $user->id,
            'title' => 'Resep Tipat Blayag Uji',
            'prep_time_minutes' => 30,
            'cook_time_minutes' => 120,
            'servings' => 4,
            'difficulty' => 'Menengah',
            'approval_status' => 'approved',
        ]);

        $story = CulinaryStory::create([
            'user_id' => $user->id,
            'food_id' => $food->id,
            'title' => 'Cerita Tipat Blayag Uji',
            'slug' => 'cerita-tipat-blayag-uji',
            'content' => 'Kisah tradisi kuliner beras dan janur di Bali Utara yang autentik.',
            'thumbnail' => 'Assets/images/foods/tipat1.jpg',
            'approval_status' => 'approved',
        ]);

        // 1. Helper viewing approved recipes list does NOT see Reject (Tolak) or Approve buttons
        $recipeApprovalsHtml = $this->actingAs($helper)
            ->get('/admin/recipe-approvals?status=approved')
            ->assertStatus(200)
            ->assertSee('Resep Tipat Blayag Uji')
            ->getContent();

        $this->assertStringNotContainsString('Alasan tolak...', $recipeApprovalsHtml);
        $this->assertStringNotContainsString('action-btn reject', $recipeApprovalsHtml);

        // 2. Helper attempting to reject or approve an ALREADY APPROVED recipe receives 403 Forbidden
        $this->actingAs($helper)
            ->patch("/recipes/{$recipe->id}/reject", ['rejection_reason' => 'Coba tolak resep approved'])
            ->assertStatus(403);

        $this->actingAs($helper)
            ->patch("/recipes/{$recipe->id}/approve")
            ->assertStatus(403);

        // 3. Helper viewing approved stories list does NOT see Reject (Tolak) or Approve buttons
        $storiesHtml = $this->actingAs($helper)
            ->get('/admin/stories?status=approved')
            ->assertStatus(200)
            ->assertSee('Cerita Tipat Blayag Uji')
            ->getContent();

        $this->assertStringNotContainsString('Alasan penolakan...', $storiesHtml);

        // 4. Helper attempting to reject or approve an ALREADY APPROVED story receives 403 Forbidden
        $this->actingAs($helper)
            ->patch("/admin/stories/{$story->id}/reject", ['rejection_reason' => 'Coba tolak cerita approved'])
            ->assertStatus(403);

        $this->actingAs($helper)
            ->patch("/admin/stories/{$story->id}/approve")
            ->assertStatus(403);

        // 5. Admin CAN reject an already approved recipe if necessary
        $this->actingAs($admin)
            ->patch("/recipes/{$recipe->id}/reject", ['rejection_reason' => 'Perlu revisi ulang oleh Admin'])
            ->assertRedirect();

        $this->assertSame('rejected', $recipe->fresh()->approval_status);

        // 6. Profile review preview shows the actual food thumbnail image for Tipat Blayag
        Review::create([
            'user_id' => $user->id,
            'food_id' => $food->id,
            'rating' => 4,
            'comment' => 'Enak dan kuahnya gurih kental.',
        ]);

        $this->actingAs($user)
            ->get('/account')
            ->assertStatus(200)
            ->assertSee('Tipat Blayag Uji')
            ->assertSee('Assets/images/foods/tipat.jpg')
            ->assertSee('<img', false);
    }

    public function test_final_five_level_role_hierarchy_contributor_dashboard_and_helper_moderation(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Admin Bali']);
        $helper = User::factory()->create(['role' => 'helper', 'name' => 'Helper Moderator']);
        $applicantForHelper = User::factory()->create(['role' => 'user', 'name' => 'Calon Contributor A']);
        $applicantForAdmin = User::factory()->create(['role' => 'user', 'name' => 'Calon Contributor B']);
        $applicantRejected = User::factory()->create(['role' => 'user', 'name' => 'Calon Ditolak']);

        $validReason = str_repeat('Saya memiliki pengalaman panjang memasak kuliner tradisional Bali dan ingin berbagi resep autentik keluarga. ', 3);

        // Scenario 1: User submits Contributor application & duplicate pending application is prevented
        $this->actingAs($applicantForHelper)
            ->post('/contributor/apply', [
                'specialty' => 'Kuliner Gianyar',
                'reason' => $validReason,
            ])
            ->assertRedirect('/my-submissions');

        $this->actingAs($applicantForHelper)
            ->post('/contributor/apply', [
                'specialty' => 'Duplikat',
                'reason' => $validReason,
            ])
            ->assertRedirect();

        $this->assertSame(1, ContributorRequest::where('user_id', $applicantForHelper->id)->where('status', 'pending')->count());

        // Scenario 2 & 3 & 12: Helper reviews & approves Contributor application -> role becomes 'contributor', NEVER 'helper'
        $reqA = ContributorRequest::where('user_id', $applicantForHelper->id)->firstOrFail();

        $this->actingAs($helper)
            ->get('/admin/contributors')
            ->assertStatus(200)
            ->assertSee('Calon Contributor A');

        $this->actingAs($helper)
            ->post("/admin/contributor-requests/{$reqA->id}/status", ['status' => 'approved'])
            ->assertRedirect();

        $applicantForHelper->refresh();
        $this->assertSame('contributor', $applicantForHelper->role);
        $this->assertNotSame('helper', $applicantForHelper->role);
        $this->assertSame('approved', $reqA->fresh()->status);

        // Scenario 4: Admin can also approve a Contributor application -> becomes 'contributor'
        $this->actingAs($applicantForAdmin)
            ->post('/contributor/apply', [
                'specialty' => 'Jajanan Pasar Bali',
                'reason' => $validReason,
            ])
            ->assertRedirect('/my-submissions');

        $reqB = ContributorRequest::where('user_id', $applicantForAdmin->id)->firstOrFail();
        $this->actingAs($admin)
            ->post("/admin/contributor-requests/{$reqB->id}/status", ['status' => 'approved'])
            ->assertRedirect();

        $applicantForAdmin->refresh();
        $this->assertSame('contributor', $applicantForAdmin->role);

        // Scenario 5: Rejected application stores rejection_reason & does NOT grant Contributor role
        $this->actingAs($applicantRejected)
            ->post('/contributor/apply', [
                'specialty' => 'Minuman Bali',
                'reason' => $validReason,
            ])
            ->assertRedirect('/my-submissions');

        $reqRejected = ContributorRequest::where('user_id', $applicantRejected->id)->firstOrFail();
        $this->actingAs($helper)
            ->post("/admin/contributor-requests/{$reqRejected->id}/status", [
                'status' => 'rejected',
                'rejection_reason' => 'Mohon jelaskan rencana resep lebih rinci.',
            ])
            ->assertRedirect();

        $applicantRejected->refresh();
        $reqRejected->refresh();
        $this->assertSame('user', $applicantRejected->role);
        $this->assertSame('rejected', $reqRejected->status);
        $this->assertSame('Mohon jelaskan rencana resep lebih rinci.', $reqRejected->rejection_reason);
        $this->actingAs($applicantRejected)->get('/contributor/dashboard')->assertStatus(403);
        $this->actingAs($applicantRejected)->get('/recipe/create')->assertStatus(403);

        // Scenario 6: Contributor submits recipes & stories according to level restrictions
        $contributorA = $applicantForHelper;
        $contributorB = $applicantForAdmin;
        $contributorA->update(['contributor_level' => 1]);
        $contributorB->update(['contributor_level' => 3]);

        // Level 1 cannot access story creation
        $this->actingAs($contributorA)->get('/stories/create')->assertStatus(403);
        // Level 3 CAN access story creation
        $this->actingAs($contributorB)->get('/stories/create')->assertStatus(200);

        $category = Category::firstOrCreate(['name' => 'Hidangan Utama'], ['slug' => 'hidangan-utama']);

        $foodA = Food::create([
            'category_id' => $category->id,
            'user_id' => $contributorA->id,
            'name' => 'Sate Lilit Kontributor A',
            'slug' => 'sate-lilit-kontributor-a',
            'origin_area' => 'Klungkung',
            'approval_status' => 'approved',
        ]);
        $recipeAApproved = Recipe::create([
            'food_id' => $foodA->id,
            'user_id' => $contributorA->id,
            'title' => 'Resep Sate Lilit Kontributor A',
            'prep_time_minutes' => 20,
            'cook_time_minutes' => 30,
            'servings' => 4,
            'difficulty' => 'sedang',
            'approval_status' => 'approved',
        ]);
        $recipeAPending = Recipe::create([
            'food_id' => $foodA->id,
            'user_id' => $contributorA->id,
            'title' => 'Resep Pending Kontributor A',
            'prep_time_minutes' => 15,
            'cook_time_minutes' => 20,
            'servings' => 2,
            'difficulty' => 'mudah',
            'approval_status' => 'pending',
        ]);
        $storyAApproved = CulinaryStory::create([
            'user_id' => $contributorA->id,
            'food_id' => $foodA->id,
            'title' => 'Cerita Sate Lilit Kontributor A',
            'slug' => 'cerita-sate-lilit-kontributor-a',
            'content' => str_repeat('Kisah kuliner autentik dari Klungkung oleh Kontributor A. ', 3),
            'approval_status' => 'approved',
        ]);

        // Contributor B private & published items (must NEVER appear in Contributor A's dashboard or analytics)
        $foodB = Food::create([
            'category_id' => $category->id,
            'user_id' => $contributorB->id,
            'name' => 'Lawar Rahasia Kontributor B',
            'slug' => 'lawar-rahasia-kontributor-b',
            'origin_area' => 'Badung',
            'approval_status' => 'approved',
        ]);
        $recipeBPrivate = Recipe::create([
            'food_id' => $foodB->id,
            'user_id' => $contributorB->id,
            'title' => 'Resep Rahasia Kontributor B',
            'prep_time_minutes' => 25,
            'cook_time_minutes' => 40,
            'servings' => 4,
            'difficulty' => 'sedang',
            'approval_status' => 'pending',
        ]);
        $storyBApproved = CulinaryStory::create([
            'user_id' => $contributorB->id,
            'food_id' => $foodB->id,
            'title' => 'Cerita Publik Kontributor B',
            'slug' => 'cerita-publik-kontributor-b',
            'content' => str_repeat('Kisah kuliner dari Badung oleh Kontributor B. ', 3),
            'approval_status' => 'approved',
        ]);

        // Scenario 8 & 9: Contributor CANNOT approve/reject or access Helper/Admin pages
        $this->actingAs($contributorA)->patch("/recipes/{$recipeAPending->id}/approve")->assertStatus(403);
        $this->actingAs($contributorA)->patch("/recipes/{$recipeAPending->id}/reject", ['rejection_reason' => 'Test'])->assertStatus(403);
        $this->actingAs($contributorA)->patch("/admin/stories/{$storyAApproved->id}/approve")->assertStatus(403);
        $this->actingAs($contributorA)->patch("/admin/stories/{$storyAApproved->id}/reject", ['rejection_reason' => 'Test'])->assertStatus(403);
        $this->actingAs($contributorA)->post("/admin/contributor-requests/{$reqB->id}/status", ['status' => 'approved'])->assertStatus(403);
        $this->actingAs($contributorA)->get('/helper/dashboard')->assertStatus(403);
        $this->actingAs($contributorA)->get('/admin')->assertStatus(403);
        $this->actingAs($contributorA)->get('/admin/users')->assertStatus(403);
        $this->actingAs($contributorA)->get('/admin/recipe-approvals')->assertStatus(403);
        $this->actingAs($contributorA)->get('/admin/stories')->assertStatus(403);
        $this->actingAs($contributorA)->get('/admin/contributors')->assertStatus(403);
        $this->actingAs($contributorA)->get('/foods')->assertStatus(403);

        // Scenario 7: Contributor A cannot edit Contributor B's recipe or view Contributor B's private submissions
        $this->actingAs($contributorA)->get("/recipes/{$recipeBPrivate->id}/edit")->assertStatus(403);

        // Scenario 10, 11, 13: Helper can approve/reject pending recipes & stories, sees Helper Dashboard, CANNOT access Admin-only or Contributor Dashboard
        $this->actingAs($helper)->get('/helper/dashboard')->assertStatus(200)->assertSee('Pengajuan Contributor');
        $this->actingAs($helper)->get('/contributor/dashboard')->assertStatus(403);
        $this->actingAs($helper)->get('/admin')->assertStatus(403);
        $this->actingAs($helper)->get('/admin/users')->assertStatus(403);
        $this->actingAs($helper)->get('/foods')->assertStatus(403);

        $this->actingAs($helper)
            ->patch("/recipes/{$recipeAPending->id}/reject", ['rejection_reason' => 'Tambahkan detail waktu marinasi.'])
            ->assertRedirect();
        $this->assertSame('rejected', $recipeAPending->fresh()->approval_status);

        $pendingStoryForHelper = CulinaryStory::create([
            'user_id' => $contributorB->id,
            'title' => 'Cerita Menunggu Moderasi Helper',
            'slug' => 'cerita-menunggu-moderasi-helper',
            'content' => str_repeat('Kisah kuliner menunggu moderasi dari Helper Bali Culinary Guide. ', 3),
            'approval_status' => 'pending',
        ]);
        $this->actingAs($helper)->patch("/admin/stories/{$pendingStoryForHelper->id}/approve")->assertRedirect();
        $this->assertSame('approved', $pendingStoryForHelper->fresh()->approval_status);

        // Scenario 14: Admin retains full authority & cannot accidentally access Contributor-only dashboard
        $this->actingAs($admin)->get('/admin')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/users')->assertStatus(200)->assertSee('Contributor');
        $this->actingAs($admin)->get('/foods')->assertStatus(200);
        $this->actingAs($admin)->get('/contributor/dashboard')->assertStatus(403);

        // Scenario 15: Dedicated Contributor Dashboard & strict visit analytics isolation
        $today = now()->toDateString();
        $fifteenDaysAgo = now()->subDays(15)->toDateString();

        // Visits on Contributor A's published content: 2 today on food/recipe, 1 today on story, 1 fifteen days ago on story
        SiteVisit::create(['visit_date' => $today, 'path' => '/food-detail/sate-lilit-kontributor-a']);
        SiteVisit::create(['visit_date' => $today, 'path' => '/recipes/'.$recipeAApproved->id]);
        SiteVisit::create(['visit_date' => $today, 'path' => '/stories/cerita-sate-lilit-kontributor-a']);
        SiteVisit::create(['visit_date' => $fifteenDaysAgo, 'path' => '/stories/cerita-sate-lilit-kontributor-a']);
        // Visits on Contributor B's content & general pages (MUST be excluded from Contributor A!)
        SiteVisit::create(['visit_date' => $today, 'path' => '/food-detail/lawar-rahasia-kontributor-b']);
        SiteVisit::create(['visit_date' => $today, 'path' => '/stories/cerita-publik-kontributor-b']);
        SiteVisit::create(['visit_date' => $today, 'path' => '/']);

        $dash7d = $this->actingAs($contributorA)
            ->get('/contributor/dashboard?range=7d')
            ->assertStatus(200)
            ->assertSee('Dasbor Contributor, Calon Contributor A!')
            ->assertSee('Total Resep Dikirim')
            ->assertSee('Total Cerita Dikirim')
            ->assertSee('Resep Disetujui')
            ->assertSee('Cerita Disetujui')
            ->assertSee('Statistik Kunjungan Konten Saya')
            ->assertSee('Resep Sate Lilit Kontributor A')
            ->assertSee('Tambahkan detail waktu marinasi.')
            ->assertDontSee('Resep Rahasia Kontributor B')
            ->assertDontSee('User Management')
            ->assertDontSee('Food Management')
            ->assertDontSee('Persetujuan Resep');

        $chart7d = $dash7d->viewData('visitChart');
        $this->assertSame(2, $chart7d['total_food_visits']);
        $this->assertSame(1, $chart7d['total_story_visits']);
        $this->assertSame(3, $chart7d['total_visits']);

        $dash30d = $this->actingAs($contributorA)
            ->get('/contributor/dashboard?range=30d')
            ->assertStatus(200);
        $chart30d = $dash30d->viewData('visitChart');
        $this->assertSame(2, $chart30d['total_food_visits']);
        $this->assertSame(2, $chart30d['total_story_visits']);
        $this->assertSame(4, $chart30d['total_visits']);

        // Scenario 16: Existing User features (favorites, reviews, activity, profile) still work for Contributor & User
        $this->actingAs($contributorA)->post("/favorites/toggle/{$foodA->slug}")->assertRedirect();
        $this->actingAs($contributorA)->get('/my-activity?tab=favorites')->assertStatus(200)->assertSee('Sate Lilit Kontributor A');
        $this->actingAs($contributorA)->get('/account')->assertStatus(200)->assertSee('Dasbor Saya')->assertSee(route('contributor.dashboard'), false);
        $this->actingAs($applicantRejected)->get('/account')->assertStatus(200)->assertSee('Ajukan Jadi Contributor');
    }
}
