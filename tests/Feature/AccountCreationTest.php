<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesOjtData;
use Tests\TestCase;

/** Only the Superadmin may create coordinator / supervisor accounts. */
class AccountCreationTest extends TestCase
{
    use RefreshDatabase, MakesOjtData;

    public function test_superadmin_can_create_a_supervisor(): void
    {
        $company = $this->makeCompany();

        $this->actingAs($this->makeUser('superadmin'))->post('/accounts', [
            'role' => 'supervisor', 'name' => 'Mr. Boss', 'email' => 'boss@test.local', 'password' => 'password123',
            'company_id' => $company->id, 'position' => 'IT Manager', 'contact_no' => '0917123456',
        ])->assertSessionHas('ok');

        $this->assertDatabaseHas('users', ['email' => 'boss@test.local', 'role' => 'supervisor']);
        $this->assertDatabaseHas('supervisor_profiles', ['company_id' => $company->id, 'position' => 'IT Manager']);
    }

    public function test_superadmin_can_create_a_coordinator(): void
    {
        $this->actingAs($this->makeUser('superadmin'))->post('/accounts', [
            'role' => 'coordinator', 'name' => 'Dr. Coord', 'email' => 'coord@test.local', 'password' => 'password123',
            'employee_no' => 'EMP-777', 'department' => 'CCS',
        ])->assertSessionHas('ok');

        $this->assertDatabaseHas('users', ['email' => 'coord@test.local', 'role' => 'coordinator']);
        $this->assertDatabaseHas('coordinator_profiles', ['employee_no' => 'EMP-777']);
    }

    public function test_a_second_superadmin_cannot_be_created_through_the_form(): void
    {
        $this->actingAs($this->makeUser('superadmin'))->post('/accounts', [
            'role' => 'superadmin', 'name' => 'Evil', 'email' => 'evil@test.local', 'password' => 'password123',
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'evil@test.local']);
    }

    public function test_role_specific_fields_are_required(): void
    {
        $this->actingAs($this->makeUser('superadmin'))->post('/accounts', [
            'role' => 'supervisor', 'name' => 'No Details', 'email' => 'x@test.local', 'password' => 'password123',
        ])->assertSessionHasErrors(['company_id', 'position', 'contact_no']);
    }

    public function test_the_other_roles_cannot_create_accounts(): void
    {
        foreach ([$this->makeStudent(), $this->makeSupervisor(), $this->makeCoordinator()] as $user) {
            $this->actingAs($user)->post('/accounts', ['role' => 'coordinator', 'name' => 'X', 'email' => 'y@test.local', 'password' => 'password123'])
                ->assertForbidden();
        }
        $this->assertDatabaseMissing('users', ['email' => 'y@test.local']);
    }
}
