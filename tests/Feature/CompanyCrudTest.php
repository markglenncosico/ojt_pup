<?php
namespace Tests\Feature;

use App\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesOjtData;
use Tests\TestCase;

/** CRUD for core entity #1: Company (coordinator only). */
class CompanyCrudTest extends TestCase
{
    use RefreshDatabase, MakesOjtData;

    public function test_coordinator_can_create_a_company(): void
    {
        $coordinator = $this->makeCoordinator();

        $this->actingAs($coordinator)->post('/companies', ['name' => 'Acme Corp', 'address' => 'Quezon City'])
            ->assertSessionHas('ok');

        $this->assertDatabaseHas('companies', ['name' => 'Acme Corp', 'created_by' => $coordinator->id]);
    }

    public function test_created_by_cannot_be_forged_through_mass_assignment(): void
    {
        $coordinator = $this->makeCoordinator();

        $this->actingAs($coordinator)->post('/companies', ['name' => 'Acme Corp', 'created_by' => 99999]);

        $this->assertSame($coordinator->id, Company::where('name', 'Acme Corp')->value('created_by'));
    }

    public function test_coordinator_sees_companies_on_the_dashboard(): void
    {
        $this->makeCompany('Visible Corp');

        $this->actingAs($this->makeCoordinator())->get('/dashboard')->assertOk()->assertSee('Visible Corp');
    }

    public function test_coordinator_can_update_a_company(): void
    {
        $company = $this->makeCompany('Old Name');

        $this->actingAs($this->makeCoordinator())->put("/companies/{$company->id}", ['name' => 'New Name', 'address' => 'Taguig'])
            ->assertSessionHas('ok');

        $this->assertDatabaseHas('companies', ['id' => $company->id, 'name' => 'New Name', 'address' => 'Taguig']);
    }

    public function test_updating_a_company_with_its_own_name_is_allowed(): void
    {
        $company = $this->makeCompany('Same Name');

        $this->actingAs($this->makeCoordinator())->put("/companies/{$company->id}", ['name' => 'Same Name', 'address' => 'Pasig'])
            ->assertSessionDoesntHaveErrors();
    }

    public function test_duplicate_or_missing_name_is_rejected(): void
    {
        $this->makeCompany('Taken');
        $coordinator = $this->makeCoordinator();

        $this->actingAs($coordinator)->post('/companies', ['name' => 'Taken'])->assertSessionHasErrors('name');
        $this->actingAs($coordinator)->post('/companies', ['name' => ''])->assertSessionHasErrors('name');
        $this->assertSame(1, Company::where('name', 'Taken')->count());
    }

    public function test_coordinator_can_delete_an_unused_company(): void
    {
        $company = $this->makeCompany();

        $this->actingAs($this->makeCoordinator())->delete("/companies/{$company->id}")->assertSessionHas('ok');

        $this->assertDatabaseMissing('companies', ['id' => $company->id]);
    }

    public function test_a_company_with_users_cannot_be_deleted(): void
    {
        $company = $this->makeCompany();
        $this->makeSupervisor($company);

        $this->actingAs($this->makeCoordinator())->delete("/companies/{$company->id}")->assertSessionHasErrors('company');

        $this->assertDatabaseHas('companies', ['id' => $company->id]);
    }

    public function test_other_roles_get_403(): void
    {
        foreach ([$this->makeStudent(), $this->makeSupervisor(), $this->makeUser('superadmin')] as $user) {
            $this->actingAs($user)->post('/companies', ['name' => 'Hacked Inc'])->assertForbidden();
        }
        $this->assertDatabaseMissing('companies', ['name' => 'Hacked Inc']);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->post('/companies', ['name' => 'Hacked Inc'])->assertRedirect(route('login'));
    }
}
