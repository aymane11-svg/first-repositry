<?php

namespace Tests\Feature;

use App\Models\Fournisseur;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierDeletionTest extends TestCase
{
    use RefreshDatabase;

    private function supplier(): Fournisseur
    {
        return Fournisseur::create(['nom' => 'Test Farm', 'telephone' => '0600000000', 'adresse' => 'Oujda']);
    }

    public function test_employee_cannot_delete_a_supplier(): void
    {
        $supplier = $this->supplier();
        $user = User::factory()->create(['role' => 'employee']);
        $this->withToken($user->createToken('test')->plainTextToken)
            ->deleteJson('/api/fournisseurs/'.$supplier->id)->assertForbidden();
        $this->assertModelExists($supplier);
    }

    public function test_admin_can_delete_a_supplier(): void
    {
        $supplier = $this->supplier();
        $user = User::factory()->create(['role' => 'admin']);
        $this->withToken($user->createToken('test')->plainTextToken)
            ->deleteJson('/api/fournisseurs/'.$supplier->id)->assertNoContent();
        $this->assertModelMissing($supplier);
    }
}
