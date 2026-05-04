<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookCatalogTest extends TestCase
{
    use RefreshDatabase;

    protected User $petugas;
    protected User $user;
    protected Kategori $kategori;

    protected function setUp(): void
    {
        parent::setUp();

        $this->petugas = User::create([
            'name' => 'Petugas',
            'email' => 'petugas@test.com',
            'password' => bcrypt('password'),
            'role' => 'petugas',
            'no_telepon' => '08123456789',
            'alamat' => 'Jakarta',
        ]);

        $this->user = User::create([
            'name' => 'User',
            'email' => 'user@test.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'no_telepon' => '08123456780',
            'alamat' => 'Jakarta',
        ]);

        $this->kategori = Kategori::create(['nama' => 'Teknologi']);
    }

    protected function createBook(array $overrides = []): Buku
    {
        return Buku::create(array_merge([
            'judul' => 'Belajar Laravel',
            'penulis' => 'John Doe',
            'penerbit' => 'Publisher',
            'tahun_terbit' => 2024,
            'kategori_id' => $this->kategori->id,
            'deskripsi' => 'A test book',
            'stok' => 5,
        ], $overrides));
    }

    public function test_petugas_can_view_book_list(): void
    {
        $this->createBook();

        $response = $this->actingAs($this->petugas)->get(route('petugas.buku'));

        $response->assertStatus(200);
        $response->assertSee('Belajar Laravel');
    }

    public function test_petugas_can_add_book(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->petugas)->post(route('petugas.buku.store'), [
            'judul' => 'New Book',
            'penulis' => 'Jane Doe',
            'stok' => 10,
            'kategori_id' => $this->kategori->id,
            'tahun_terbit' => 2024,
            'cover' => UploadedFile::fake()->image('cover.jpg'),
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('bukus', [
            'judul' => 'New Book',
            'penulis' => 'Jane Doe',
            'stok' => 10,
        ]);
    }

    public function test_petugas_can_update_book(): void
    {
        $buku = $this->createBook();

        $response = $this->actingAs($this->petugas)->put(route('petugas.buku.update', $buku->id), [
            'judul' => 'Updated Title',
            'penulis' => 'Updated Author',
            'stok' => 15,
            'kategori_id' => $this->kategori->id,
            'tahun_terbit' => 2025,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('bukus', [
            'id' => $buku->id,
            'judul' => 'Updated Title',
            'stok' => 15,
        ]);
    }

    public function test_petugas_can_soft_delete_book(): void
    {
        $buku = $this->createBook();

        $response = $this->actingAs($this->petugas)->delete(route('petugas.buku.delete', $buku->id));

        $response->assertRedirect();
        $this->assertSoftDeleted('bukus', ['id' => $buku->id]);
    }

    public function test_cannot_delete_book_with_active_loan(): void
    {
        $buku = $this->createBook();

        Peminjaman::create([
            'user_id' => $this->user->id,
            'buku_id' => $buku->id,
            'jumlah' => 1,
            'status' => 'dipinjam',
            'status_pengembalian' => 'belum',
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now()->addDays(7),
        ]);

        $response = $this->actingAs($this->petugas)->delete(route('petugas.buku.delete', $buku->id));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('bukus', ['id' => $buku->id]);
    }

    public function test_book_requires_valid_year(): void
    {
        $response = $this->actingAs($this->petugas)->post(route('petugas.buku.store'), [
            'judul' => 'Bad Year Book',
            'penulis' => 'Author',
            'stok' => 5,
            'kategori_id' => $this->kategori->id,
            'tahun_terbit' => 3000,
        ]);

        $response->assertSessionHasErrors('tahun_terbit');
    }

    public function test_book_requires_valid_kategori(): void
    {
        $response = $this->actingAs($this->petugas)->post(route('petugas.buku.store'), [
            'judul' => 'Bad Kategori Book',
            'penulis' => 'Author',
            'stok' => 5,
            'kategori_id' => 9999,
            'tahun_terbit' => 2024,
        ]);

        $response->assertSessionHasErrors('kategori_id');
    }

    public function test_book_stok_cannot_be_negative(): void
    {
        $response = $this->actingAs($this->petugas)->post(route('petugas.buku.store'), [
            'judul' => 'Negative Stock',
            'penulis' => 'Author',
            'stok' => -5,
            'kategori_id' => $this->kategori->id,
            'tahun_terbit' => 2024,
        ]);

        $response->assertSessionHasErrors('stok');
    }

    public function test_petugas_can_search_books(): void
    {
        $this->createBook(['judul' => 'Laravel Mastery']);
        $this->createBook(['judul' => 'Python Basics']);

        $response = $this->actingAs($this->petugas)->get(route('petugas.buku', ['search' => 'Laravel']));

        $response->assertStatus(200);
        $response->assertSee('Laravel Mastery');
    }

    public function test_petugas_can_add_category(): void
    {
        $response = $this->actingAs($this->petugas)->post(route('petugas.kategori.store'), [
            'nama' => 'Sains',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('kategoris', ['nama' => 'Sains']);
    }

    public function test_category_name_must_be_unique(): void
    {
        $response = $this->actingAs($this->petugas)->post(route('petugas.kategori.store'), [
            'nama' => 'Teknologi',
        ]);

        $response->assertSessionHasErrors('nama');
    }

    public function test_cannot_delete_category_with_books(): void
    {
        $this->createBook();

        $response = $this->actingAs($this->petugas)->delete(route('petugas.kategori.delete', $this->kategori->id));

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_can_delete_empty_category(): void
    {
        $empty = Kategori::create(['nama' => 'Empty Category']);

        $response = $this->actingAs($this->petugas)->delete(route('petugas.kategori.delete', $empty->id));

        $response->assertRedirect();
        $this->assertDatabaseMissing('kategoris', ['id' => $empty->id]);
    }

    public function test_user_can_browse_library(): void
    {
        $this->createBook();

        $response = $this->actingAs($this->user)->get(route('user.library'));

        $response->assertStatus(200);
        $response->assertSee('Belajar Laravel');
    }

    public function test_user_can_search_library(): void
    {
        $this->createBook(['judul' => 'Laravel Mastery']);
        $this->createBook(['judul' => 'Python Basics']);

        $response = $this->actingAs($this->user)->get(route('user.library', ['search' => 'Python']));

        $response->assertStatus(200);
        $response->assertSee('Python Basics');
    }

    public function test_user_can_filter_by_category(): void
    {
        $otherKategori = Kategori::create(['nama' => 'Sains']);
        $this->createBook(['judul' => 'Tech Book', 'kategori_id' => $this->kategori->id]);
        $this->createBook(['judul' => 'Science Book', 'kategori_id' => $otherKategori->id]);

        $response = $this->actingAs($this->user)->get(route('user.library', ['kategori' => $otherKategori->id]));

        $response->assertStatus(200);
        $response->assertSee('Science Book');
    }

    public function test_user_can_view_book_detail(): void
    {
        $buku = $this->createBook();

        $response = $this->actingAs($this->user)->get(route('user.buku.detail', $buku->id));

        $response->assertStatus(200);
        $response->assertSee('Belajar Laravel');
    }

    public function test_user_can_borrow_book(): void
    {
        $buku = $this->createBook(['stok' => 5]);

        $response = $this->actingAs($this->user)->post(route('user.pinjam', $buku->id), [
            'jumlah' => 1,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('peminjamans', [
            'user_id' => $this->user->id,
            'buku_id' => $buku->id,
            'status' => 'menunggu',
        ]);
        $this->assertEquals(4, $buku->fresh()->stok);
    }

    public function test_user_cannot_borrow_more_than_stock(): void
    {
        $buku = $this->createBook(['stok' => 2]);

        $response = $this->actingAs($this->user)->post(route('user.pinjam', $buku->id), [
            'jumlah' => 3,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_user_cannot_borrow_same_book_twice(): void
    {
        $buku = $this->createBook(['stok' => 5]);

        $this->actingAs($this->user)->post(route('user.pinjam', $buku->id), ['jumlah' => 1]);

        $response = $this->actingAs($this->user)->post(route('user.pinjam', $buku->id), ['jumlah' => 1]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_user_max_5_books_limit(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $buku = $this->createBook(['judul' => "Book $i", 'stok' => 5]);
            $this->actingAs($this->user)->post(route('user.pinjam', $buku->id), ['jumlah' => 1]);
        }

        $extraBook = $this->createBook(['judul' => 'Extra Book', 'stok' => 5]);
        $response = $this->actingAs($this->user)->post(route('user.pinjam', $extraBook->id), ['jumlah' => 1]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_petugas_can_approve_loan(): void
    {
        $buku = $this->createBook();
        $peminjaman = Peminjaman::create([
            'user_id' => $this->user->id,
            'buku_id' => $buku->id,
            'jumlah' => 1,
            'status' => 'menunggu',
            'status_pengembalian' => 'belum',
            'tanggal_pinjam' => now(),
        ]);

        $response = $this->actingAs($this->petugas)->post(route('petugas.peminjaman.approve', $peminjaman->id));

        $response->assertRedirect();
        $this->assertEquals('dipinjam', $peminjaman->fresh()->status);
        $this->assertNotNull($peminjaman->fresh()->tanggal_kembali);
    }

    public function test_petugas_can_reject_loan(): void
    {
        $buku = $this->createBook(['stok' => 4]);
        $peminjaman = Peminjaman::create([
            'user_id' => $this->user->id,
            'buku_id' => $buku->id,
            'jumlah' => 1,
            'status' => 'menunggu',
            'status_pengembalian' => 'belum',
            'tanggal_pinjam' => now(),
        ]);

        $response = $this->actingAs($this->petugas)->post(route('petugas.peminjaman.tolak', $peminjaman->id));

        $response->assertRedirect();
        $this->assertEquals('ditolak', $peminjaman->fresh()->status);
        $this->assertEquals(5, $buku->fresh()->stok);
    }

    public function test_book_model_relationships(): void
    {
        $buku = $this->createBook();

        $this->assertInstanceOf(\App\Models\Kategori::class, $buku->kategori);
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $buku->peminjamans());
    }

    public function test_kategori_model_relationships(): void
    {
        $this->createBook();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $this->kategori->bukus());
        $this->assertEquals(1, $this->kategori->bukus()->count());
    }

    public function test_buku_uses_soft_deletes(): void
    {
        $buku = $this->createBook();
        $buku->delete();

        $this->assertSoftDeleted('bukus', ['id' => $buku->id]);
        $this->assertNotNull(Buku::withTrashed()->find($buku->id));
    }
}
