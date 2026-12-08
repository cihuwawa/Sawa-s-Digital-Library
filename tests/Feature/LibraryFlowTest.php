<?php
namespace Tests\Feature;
use App\Models\{Book,Category,Loan,User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class LibraryFlowTest extends TestCase { use RefreshDatabase;
 public function test_member_can_sign_in_and_submit_a_borrow_request(): void {$c=Category::create(['name'=>'Fiksi']);$u=User::create(['name'=>'Rina','username'=>'rina','email'=>'rina@example.test','password'=>'password','role'=>'member','status'=>'active']);$b=Book::create(['category_id'=>$c->id,'title'=>'Buku Uji','author'=>'Penulis','language'=>'Indonesia','stock'=>1]);$this->post('/login',['email'=>$u->email,'username'=>$u->username,'password'=>'password'])->assertRedirect('/');$this->post('/peminjaman',['book_id'=>$b->id,'duration'=>'14'])->assertSessionHas('success');$this->assertDatabaseHas('loans',['user_id'=>$u->id,'book_id'=>$b->id,'status'=>'pending']);}
 public function test_pending_members_cannot_sign_in(): void {$u=User::create(['name'=>'Pending','username'=>'pending','email'=>'pending@example.test','password'=>'password','role'=>'member','status'=>'pending']);$this->post('/login',['email'=>$u->email,'username'=>$u->username,'password'=>'password'])->assertSessionHasErrors();$this->assertGuest();}
 public function test_only_admin_can_manage_catalog_and_admin_can_create_book(): void {$c=Category::create(['name'=>'Fiksi']);$member=User::create(['name'=>'Anggota','username'=>'anggota','email'=>'member@example.test','password'=>'password','role'=>'member','status'=>'active']);$this->actingAs($member)->get('/admin?tab=books')->assertForbidden();$admin=User::create(['name'=>'Admin','username'=>'admin','email'=>'admin@example.test','password'=>'password','role'=>'admin','status'=>'active']);$this->actingAs($admin)->post('/admin/buku',['title'=>'Buku Admin','author'=>'Penulis','category_id'=>$c->id,'language'=>'Indonesia','stock'=>2])->assertSessionHas('success');$this->assertDatabaseHas('books',['title'=>'Buku Admin']);}
 public function test_admin_can_update_loan_status(): void {$u=User::create(['name'=>'Anggota','username'=>'anggota','email'=>'m@example.test','password'=>'password','role'=>'member','status'=>'active']);$b=Book::create(['title'=>'Buku','author'=>'Penulis','language'=>'Indonesia','stock'=>1]);$loan=Loan::create(['user_id'=>$u->id,'book_id'=>$b->id,'status'=>'pending']);$a=User::create(['name'=>'Admin','username'=>'admin','email'=>'a@example.test','password'=>'password','role'=>'admin','status'=>'active']);$this->actingAs($a)->put('/admin/peminjaman/'.$loan->id,['status'=>'borrowed'])->assertSessionHas('success');$this->assertDatabaseHas('loans',['id'=>$loan->id,'status'=>'borrowed']);}
 public function test_member_views_and_admin_management_tabs_render(): void {$m=User::create(['name'=>'Rina','username'=>'rina','email'=>'rina@example.test','password'=>'password','role'=>'member','status'=>'active']);$this->actingAs($m)->get('/')->assertOk()->assertSee('Beranda');$this->get('/rak-buku')->assertOk()->assertSee('Rak Buku');$this->get('/peminjaman')->assertOk()->assertSee('Formulir Peminjaman Buku');$this->get('/profil')->assertOk()->assertSee('Total aktivitas membaca');$a=User::create(['name'=>'Admin','username'=>'admin','email'=>'admin@example.test','password'=>'password','role'=>'admin','status'=>'active']);$this->actingAs($a);foreach(['dashboard','books','categories','members','loans'] as $tab)$this->get('/admin?tab='.$tab)->assertOk();}

 public function test_admin_can_manage_categories_books_and_members(): void
 {
  $admin=User::create(['name'=>'Admin','username'=>'admin','email'=>'admin@example.test','password'=>'password','role'=>'admin','status'=>'active']);
  $this->actingAs($admin);
  $this->post('/admin/kategori',['name'=>'Fiksi'])->assertSessionHas('success');
  $category=Category::where('name','Fiksi')->firstOrFail();
  $this->put('/admin/kategori/'.$category->id,['name'=>'Fiksi Baru'])->assertSessionHas('success');
  $this->post('/admin/buku',['title'=>'Buku CRUD','author'=>'Penulis','category_id'=>$category->id,'language'=>'Indonesia','stock'=>2,'published_year'=>2020,'description'=>'Catatan','cover_color'=>'pop-blue'])->assertSessionHas('success');
  $book=Book::where('title','Buku CRUD')->firstOrFail();
  $this->put('/admin/buku/'.$book->id,['title'=>'Buku Diperbarui','author'=>'Penulis','category_id'=>$category->id,'language'=>'Indonesia','stock'=>3,'published_year'=>2021,'description'=>'Catatan baru','cover_color'=>'pop-yellow'])->assertSessionHas('success');
  $this->delete('/admin/buku/'.$book->id)->assertSessionHas('success');
  $this->post('/admin/anggota',['name'=>'Anggota CRUD','member_code'=>'ANG-CRUD-001','email'=>'crud@example.test','phone'=>'0812345678','password'=>'password'])->assertSessionHas('success');
  $member=User::where('email','crud@example.test')->firstOrFail();
  $this->put('/admin/anggota/'.$member->id,['name'=>'Anggota Diperbarui','member_code'=>'ANG-CRUD-002','email'=>'crud@example.test','phone'=>'0812345678'])->assertSessionHas('success');
  $this->delete('/admin/anggota/'.$member->id)->assertSessionHas('success');
  $this->delete('/admin/kategori/'.$category->id)->assertSessionHas('success');
 }

 public function test_pending_loan_requires_approval_and_only_borrowed_loan_can_be_returned(): void
 {
  $member=User::create(['name'=>'Rina','username'=>'rina','email'=>'rina@example.test','password'=>'password','role'=>'member','status'=>'active']);
  $admin=User::create(['name'=>'Admin','username'=>'admin','email'=>'admin@example.test','password'=>'password','role'=>'admin','status'=>'active']);
  $book=Book::create(['title'=>'Buku Alur','author'=>'Penulis','language'=>'Indonesia','stock'=>1]);
  $loan=Loan::create(['user_id'=>$member->id,'book_id'=>$book->id,'status'=>'pending']);

  $this->assertFalse($book->fresh()->available);
  $this->actingAs($member)->get('/rak-buku')->assertOk()->assertSee('"status":"Tersedia"',false);
  $this->actingAs($admin)->put('/admin/peminjaman/'.$loan->id,['status'=>'returned'])->assertUnprocessable();
  $this->put('/admin/peminjaman/'.$loan->id,['status'=>'borrowed'])->assertSessionHas('success');
  $this->assertFalse($book->fresh()->available);
  $this->assertDatabaseHas('loans',['id'=>$loan->id,'status'=>'borrowed']);

  $this->actingAs($member)->get('/rak-buku')->assertOk()->assertSee('Sedang Dipinjam');
  $this->get('/profil')->assertOk()->assertSee('Sedang Dipinjam');
  $this->actingAs($admin)->put('/admin/peminjaman/'.$loan->id,['status'=>'returned'])->assertSessionHas('success');
  $this->assertDatabaseHas('loans',['id'=>$loan->id,'status'=>'returned']);
 }

 public function test_admin_can_reject_pending_request_and_member_sees_the_rejection(): void
 {
  $member=User::create(['name'=>'Rina','username'=>'rina','email'=>'rina@example.test','password'=>'password','role'=>'member','status'=>'active']);
  $admin=User::create(['name'=>'Admin','username'=>'admin','email'=>'admin@example.test','password'=>'password','role'=>'admin','status'=>'active']);
  $book=Book::create(['title'=>'Buku Ditolak','author'=>'Penulis','language'=>'Indonesia','stock'=>1]);
  $loan=Loan::create(['user_id'=>$member->id,'book_id'=>$book->id,'status'=>'pending']);
  $this->actingAs($admin)->put('/admin/peminjaman/'.$loan->id,['status'=>'rejected'])->assertSessionHas('success');
  $this->assertDatabaseHas('loans',['id'=>$loan->id,'status'=>'rejected']);
  $this->actingAs($member)->get('/profil')->assertOk()->assertSee('Ditolak');
 }

 public function test_logout_ends_the_session_and_role_routes_are_protected(): void
 {
  $member=User::create(['name'=>'Rina','username'=>'rina','email'=>'rina@example.test','password'=>'password','role'=>'member','status'=>'active']);
  $this->get('/peminjaman')->assertRedirect('/login');
  $this->actingAs($member)->get('/admin')->assertForbidden();
  $this->post('/logout')->assertRedirect('/login');
  $this->get('/profil')->assertRedirect('/login');

  $admin=User::create(['name'=>'Admin','username'=>'admin','email'=>'admin@example.test','password'=>'password','role'=>'admin','status'=>'active']);
  $this->actingAs($admin)->get('/peminjaman')->assertForbidden();
 }
}

