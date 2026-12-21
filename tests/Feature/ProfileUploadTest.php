<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\MakesOjtData;
use Tests\TestCase;

/** File upload (profile picture) + validation. Uses a fake disk, so nothing is written to storage/. */
class ProfileUploadTest extends TestCase
{
    use RefreshDatabase, MakesOjtData;

    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==';

    private function profileData($student, array $over = []): array
    {
        return $over + ['student_no' => $student->trainee->student_no, 'course' => 'BSIT', 'year_level' => 3];
    }

    public function test_profile_page_loads(): void
    {
        $this->actingAs($this->makeStudent())->get('/profile')->assertOk();
    }

    public function test_a_valid_image_is_stored_on_the_public_disk(): void
    {
        Storage::fake('public');
        $student = $this->makeStudent();
        $png = UploadedFile::fake()->createWithContent('me.png', base64_decode(self::PNG));

        $this->actingAs($student)->put('/profile', $this->profileData($student, ['avatar' => $png]))
            ->assertSessionHasNoErrors()->assertRedirect(route('profile.edit'));

        $path = $student->fresh()->avatar_path;
        $this->assertNotNull($path);
        Storage::disk('public')->assertExists($path);
    }

    public function test_non_image_files_are_rejected(): void
    {
        Storage::fake('public');
        $student = $this->makeStudent();

        foreach (['shell.php', 'notes.txt', 'doc.pdf'] as $name) {
            $this->actingAs($student)->put('/profile', $this->profileData($student, ['avatar' => UploadedFile::fake()->create($name, 10)]))
                ->assertSessionHasErrors('avatar');
        }
        $this->assertNull($student->fresh()->avatar_path);
    }

    public function test_images_larger_than_10_mb_are_rejected(): void
    {
        Storage::fake('public');
        $student = $this->makeStudent();

        $this->actingAs($student)->put('/profile', $this->profileData($student, ['avatar' => UploadedFile::fake()->create('big.png', 10241, 'image/png')]))
            ->assertSessionHasErrors('avatar');
    }

    public function test_profile_text_fields_are_validated(): void
    {
        $student = $this->makeStudent();

        $this->actingAs($student)->put('/profile', $this->profileData($student, ['bio' => str_repeat('a', 301), 'year_level' => 0]))
            ->assertSessionHasErrors(['bio', 'year_level']);
    }

    public function test_role_cannot_be_changed_through_the_profile_form(): void
    {
        $student = $this->makeStudent();

        $this->actingAs($student)->put('/profile', $this->profileData($student, ['role' => 'superadmin', 'nickname' => 'Mia']));

        $this->assertSame('student', $student->fresh()->role);
        $this->assertSame('Mia', $student->fresh()->nickname);
    }
}
