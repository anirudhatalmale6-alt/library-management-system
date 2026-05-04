<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function createKepala(): User
    {
        return User::create([
            'name' => 'Kepala Test',
            'email' => 'kepala@test.com',
            'password' => bcrypt('password'),
            'role' => 'kepala_perpustakaan',
            'no_telepon' => '08123456789',
            'alamat' => 'Jakarta',
        ]);
    }

    protected function createPetugas(): User
    {
        return User::create([
            'name' => 'Petugas Test',
            'email' => 'petugas@test.com',
            'password' => bcrypt('password'),
            'role' => 'petugas',
            'no_telepon' => '08123456780',
            'alamat' => 'Jakarta',
        ]);
    }

    protected function createUser(): User
    {
        return User::create([
            'name' => 'User Test',
            'email' => 'user@test.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'no_telepon' => '08123456781',
            'alamat' => 'Jakarta',
        ]);
    }

    public function test_guest_can_view_login_page(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_guest_can_view_register_page(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
    }

    public function test_user_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'New User',
            'email' => 'newuser@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'no_telepon' => '08111222333',
            'alamat' => 'Bandung',
        ]);

        $response->assertRedirect(route('user.home'));
        $this->assertDatabaseHas('users', [
            'email' => 'newuser@test.com',
            'role' => 'user',
        ]);
    }

    public function test_registration_requires_valid_email(): void
    {
        $response = $this->post('/register', [
            'name' => 'New User',
            'email' => 'invalid-email',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_registration_requires_unique_email(): void
    {
        $this->createUser();

        $response = $this->post('/register', [
            'name' => 'Another User',
            'email' => 'user@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_registration_requires_password_confirmation(): void
    {
        $response = $this->post('/register', [
            'name' => 'New User',
            'email' => 'newuser@test.com',
            'password' => 'password123',
            'password_confirmation' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_registration_requires_minimum_password_length(): void
    {
        $response = $this->post('/register', [
            'name' => 'New User',
            'email' => 'newuser@test.com',
            'password' => '123',
            'password_confirmation' => '123',
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_user_role_redirects_to_user_dashboard(): void
    {
        $user = $this->createUser();
        $response = $this->actingAs($user)->get('/dashboard/user');
        $response->assertStatus(200);
    }

    public function test_petugas_role_redirects_to_petugas_dashboard(): void
    {
        $petugas = $this->createPetugas();
        $response = $this->actingAs($petugas)->get('/dashboard/petugas');
        $response->assertStatus(200);
    }

    public function test_kepala_role_redirects_to_kepala_dashboard(): void
    {
        $kepala = $this->createKepala();
        $response = $this->actingAs($kepala)->get('/dashboard/kepala');
        $response->assertStatus(200);
    }

    public function test_user_cannot_access_petugas_dashboard(): void
    {
        $user = $this->createUser();
        $response = $this->actingAs($user)->get('/dashboard/petugas');
        $response->assertStatus(403);
    }

    public function test_user_cannot_access_kepala_dashboard(): void
    {
        $user = $this->createUser();
        $response = $this->actingAs($user)->get('/dashboard/kepala');
        $response->assertStatus(403);
    }

    public function test_petugas_can_create_member(): void
    {
        $petugas = $this->createPetugas();

        $response = $this->actingAs($petugas)->post(route('petugas.anggota.store'), [
            'name' => 'New Member',
            'email' => 'member@test.com',
            'password' => 'password123',
            'no_telepon' => '08111333444',
            'alamat' => 'Surabaya',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'email' => 'member@test.com',
            'role' => 'user',
        ]);
    }

    public function test_petugas_can_update_member(): void
    {
        $petugas = $this->createPetugas();
        $user = $this->createUser();

        $response = $this->actingAs($petugas)->put(route('petugas.anggota.update', $user->id), [
            'name' => 'Updated Name',
            'email' => 'user@test.com',
            'no_telepon' => '08999888777',
            'alamat' => 'Yogyakarta',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'alamat' => 'Yogyakarta',
        ]);
    }

    public function test_petugas_can_delete_member(): void
    {
        $petugas = $this->createPetugas();
        $user = $this->createUser();

        $response = $this->actingAs($petugas)->delete(route('petugas.anggota.delete', $user->id));

        $response->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_petugas_member_creation_requires_unique_email(): void
    {
        $petugas = $this->createPetugas();
        $this->createUser();

        $response = $this->actingAs($petugas)->post(route('petugas.anggota.store'), [
            'name' => 'Duplicate',
            'email' => 'user@test.com',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_kepala_can_create_petugas(): void
    {
        $kepala = $this->createKepala();

        $response = $this->actingAs($kepala)->post(route('kepala.petugas.store'), [
            'name' => 'New Staff',
            'email' => 'staff@test.com',
            'password' => 'password123',
            'no_telepon' => '08222333444',
            'alamat' => 'Semarang',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'email' => 'staff@test.com',
            'role' => 'petugas',
        ]);
    }

    public function test_kepala_can_update_petugas(): void
    {
        $kepala = $this->createKepala();
        $petugas = $this->createPetugas();

        $response = $this->actingAs($kepala)->put(route('kepala.petugas.update', $petugas->id), [
            'name' => 'Updated Staff',
            'email' => 'petugas@test.com',
            'no_telepon' => '08555666777',
            'alamat' => 'Medan',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id' => $petugas->id,
            'name' => 'Updated Staff',
        ]);
    }

    public function test_kepala_can_delete_petugas(): void
    {
        $kepala = $this->createKepala();
        $petugas = $this->createPetugas();

        $response = $this->actingAs($kepala)->delete(route('kepala.petugas.delete', $petugas->id));

        $response->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $petugas->id]);
    }

    public function test_user_can_update_profile(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)->post(route('user.profile.update'), [
            'name' => 'Updated Profile Name',
            'email' => 'user@test.com',
            'no_telepon' => '08777888999',
            'alamat' => 'Bali',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Profile Name',
        ]);
    }

    public function test_user_model_has_peminjamans_relationship(): void
    {
        $user = $this->createUser();
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $user->peminjamans());
    }

    public function test_user_role_check_methods(): void
    {
        $user = $this->createUser();
        $this->assertTrue($user->isUser());
        $this->assertFalse($user->isPetugas());
        $this->assertFalse($user->isKepala());

        $petugas = $this->createPetugas();
        $this->assertFalse($petugas->isUser());
        $this->assertTrue($petugas->isPetugas());

        $kepala = $this->createKepala();
        $this->assertTrue($kepala->isKepala());
    }

    public function test_user_get_role_label(): void
    {
        $user = $this->createUser();
        $this->assertEquals('User / Anggota', $user->getRoleLabel());

        $petugas = $this->createPetugas();
        $this->assertEquals('Petugas Perpustakaan', $petugas->getRoleLabel());

        $kepala = $this->createKepala();
        $this->assertEquals('Kepala Perpustakaan', $kepala->getRoleLabel());
    }
}
