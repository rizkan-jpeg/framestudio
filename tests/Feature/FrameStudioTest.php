<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Package;
use App\Models\Photographer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrameStudioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function client(): User
    {
        return User::factory()->create(['role' => 'user']);
    }

    private function admin(): User
    {
        return User::firstWhere('email', 'admin@demo.test');
    }

    private function pkg(string $name = 'Portrait Editorial'): Package
    {
        return Package::firstWhere('name', $name);
    }

    private function book(User $u, array $over = [], ?Package $p = null)
    {
        return $this->actingAs($u)->post(route('bookings.store', $p ?? $this->pkg()), $over + ['date' => today()->addDays(30)->toDateString(), 'start' => '10:00', 'location' => 'Studio FrameStudio']);
    }

    public function test_public_pages_render(): void
    {
        $this->get('/')->assertOk()->assertSee('Paket')->assertSee('Raka Aditya');
        $this->get('/paket?kategori=product')->assertOk()->assertSee('Product Catalog')->assertDontSee('Wedding Signature');
        $this->get(route('packages.show', $this->pkg()))->assertOk()->assertSee('Masuk untuk booking');
    }

    public function test_inactive_package_is_hidden(): void
    {
        $p = $this->pkg('Studio Express');
        $p->update(['active' => false]);
        $this->get('/paket')->assertDontSee('Studio Express');
        $this->get(route('packages.show', $p))->assertNotFound();
    }

    public function test_roles_are_enforced(): void
    {
        $this->get('/booking')->assertRedirect('/login');
        $this->actingAs($this->client())->get('/admin')->assertForbidden();
        $this->actingAs($this->admin())->get('/dashboard')->assertForbidden();
    }

    public function test_client_books_and_gets_a_free_photographer(): void
    {
        $u = $this->client();
        $this->book($u)->assertRedirect();
        $b = $u->bookings()->first();
        $this->assertSame('pending', $b->status);
        $this->assertSame('12:00', $b->end);
        $this->assertSame(1_750_000, $b->total);
        $this->assertSame(875_000, $b->dp_amount);
        $this->assertMatchesRegularExpression('/^FS-\d{4}-\d{3}$/', $b->code);
    }

    public function test_booking_validation(): void
    {
        $u = $this->client();
        $this->book($u, ['date' => today()->addDay()->toDateString()])->assertSessionHasErrors('date');
        $this->book($u, ['date' => today()->addDays(120)->toDateString()])->assertSessionHasErrors('date');
        $this->book($u, ['start' => '09:30'])->assertSessionHasErrors('start');
        $this->book($u, ['start' => '17:00'], $this->pkg('Wedding Signature'))->assertSessionHasErrors('start'); // 8h would end at 01:00
        $this->book($u, ['location' => ''])->assertSessionHasErrors('location');
        $this->assertSame(0, $u->bookings()->count());
    }

    public function test_chosen_photographer_conflict_is_rejected(): void
    {
        $laras = Photographer::firstWhere('name', 'Laras Kinanti');
        $this->book($this->client(), ['photographer_id' => $laras->id, 'start' => '10:00'])->assertSessionHasNoErrors();
        // Overlap: 08:00–10:00 family (2h) does not overlap; 08:00 with a 3h product package would.
        $this->book($this->client(), ['photographer_id' => $laras->id, 'start' => '08:00'], $this->pkg('Product Catalog'))->assertSessionHasErrors('start');
        $this->book($this->client(), ['photographer_id' => $laras->id, 'start' => '08:00'], $this->pkg('Family Session'))->assertSessionHasNoErrors();
    }

    public function test_slot_closes_when_every_photographer_is_busy(): void
    {
        $date = today()->addDays(40)->toDateString();
        for ($i = 0; $i < Photographer::count(); $i++) {
            $this->book($this->client(), ['date' => $date, 'start' => '13:00'])->assertSessionHasNoErrors();
        }
        $this->assertSame(Photographer::count(), Booking::whereDate('date', $date)->distinct()->count('photographer_id'));
        $this->book($this->client(), ['date' => $date, 'start' => '13:00'])->assertSessionHasErrors('start');
        $this->get(route('packages.show', [$this->pkg(), 'tanggal' => $date]))->assertSee('penuh');
    }

    public function test_payment_flow_and_ownership(): void
    {
        $u = $this->client();
        $this->book($u);
        $b = $u->bookings()->first();
        $this->actingAs($this->client())->get(route('bookings.show', $b))->assertNotFound();
        $this->actingAs($u)->post(route('bookings.payoff', $b))->assertStatus(422); // DP first
        $this->actingAs($u)->post(route('bookings.dp', $b))->assertSessionHas('ok');
        $this->assertSame('confirmed', $b->fresh()->status);
        $this->actingAs($u)->post(route('bookings.dp', $b))->assertStatus(422);
        $this->actingAs($u)->post(route('bookings.payoff', $b));
        $this->assertSame(0, $b->fresh()->balance());
    }

    public function test_cancel_only_until_three_days_before(): void
    {
        $u = $this->client();
        $this->book($u);
        $b = $u->bookings()->first();
        $this->actingAs($u)->post(route('bookings.cancel', $b))->assertSessionHas('ok');
        $this->assertSame('cancelled', $b->fresh()->status);

        $soon = Booking::where('status', 'confirmed')->whereDate('date', '<=', today()->addDays(2))->first();
        $this->actingAs($soon->user)->post(route('bookings.cancel', $soon))->assertSessionHas('error');
        $this->assertSame('confirmed', $soon->fresh()->status);
    }

    public function test_admin_status_flow_rules(): void
    {
        $admin = $this->admin();
        $future = Booking::where('status', 'confirmed')->whereDate('date', '>', today())->first();
        $this->actingAs($admin)->patch(route('admin.bookings.update', $future), ['status' => 'shot'])->assertSessionHas('error');
        $this->actingAs($admin)->patch(route('admin.bookings.update', $future), ['status' => 'delivered'])->assertSessionHas('error');

        $unpaid = Booking::where('status', 'shot')->whereNull('paid_off_at')->first();
        $this->actingAs($admin)->patch(route('admin.bookings.update', $unpaid), ['status' => 'delivered', 'gallery_url' => 'https://galeri.contoh.test/x'])->assertSessionHas('error');
        $this->assertSame('shot', $unpaid->fresh()->status);

        $paid = Booking::where('status', 'shot')->whereNotNull('paid_off_at')->first();
        $this->actingAs($admin)->patch(route('admin.bookings.update', $paid), ['status' => 'delivered'])->assertSessionHas('error'); // no link
        $this->actingAs($admin)->patch(route('admin.bookings.update', $paid), ['status' => 'delivered', 'gallery_url' => 'http://insecure.test'])->assertSessionHasErrors('gallery_url');
        $this->actingAs($admin)->patch(route('admin.bookings.update', $paid), ['status' => 'delivered', 'gallery_url' => 'https://galeri.contoh.test/abc'])->assertSessionHas('ok');
        $this->assertSame('delivered', $paid->fresh()->status);
    }

    public function test_cancelled_booking_frees_the_slot(): void
    {
        $laras = Photographer::firstWhere('name', 'Laras Kinanti');
        $u = $this->client();
        $this->book($u, ['photographer_id' => $laras->id]);
        $this->assertFalse($laras->isFree(today()->addDays(30)->toDateString(), '10:00', '12:00'));
        $this->actingAs($u)->post(route('bookings.cancel', $u->bookings()->first()));
        $this->assertTrue($laras->isFree(today()->addDays(30)->toDateString(), '10:00', '12:00'));
    }

    public function test_admin_package_crud(): void
    {
        $admin = $this->admin();
        $data = ['name' => 'Maternity Session', 'category' => 'portrait', 'tagline' => 'Menyambut si kecil', 'description' => 'Sesi studio.', 'hours' => 2, 'price' => 2_100_000, 'edited_photos' => 30, 'includes_text' => "30 foto edit\n2 busana", 'photos_text' => '1544005313-94ddf0286df2', 'active' => '1'];
        $this->actingAs($admin)->post('/admin/packages', $data)->assertRedirect('/admin/packages');
        $p = Package::firstWhere('name', 'Maternity Session');
        $this->assertSame(['30 foto edit', '2 busana'], $p->includes);
        $this->actingAs($admin)->put(route('admin.packages.update', $p), ['price' => 2_300_000] + $data)->assertRedirect();
        $this->assertSame(2_300_000, $p->fresh()->price);
        $this->actingAs($admin)->delete(route('admin.packages.destroy', $p->fresh()));
        $this->assertModelMissing($p);

        $used = $this->pkg();
        $this->actingAs($admin)->delete(route('admin.packages.destroy', $used));
        $this->assertFalse($used->fresh()->active); // has bookings: deactivated, not deleted

        $this->actingAs($admin)->post('/admin/packages', ['photos_text' => 'not-an-id'] + $data)->assertSessionHasErrors('photos.0');
    }

    public function test_admin_manages_photographers(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post('/admin/photographers', ['name' => 'Gilang Ramadhan', 'specialty' => 'Event', 'bio' => 'Fotografer acara.'])->assertSessionHas('ok');
        $g = Photographer::firstWhere('name', 'Gilang Ramadhan');
        $this->actingAs($admin)->patch(route('admin.photographers.update', $g), ['name' => 'Gilang Ramadhan', 'specialty' => 'Event', 'bio' => 'Fotografer acara.'])->assertSessionHas('ok');
        $this->assertFalse($g->fresh()->active);
        $this->book($this->client(), ['photographer_id' => $g->id])->assertSessionHasErrors('photographer_id');
    }

    public function test_dashboards_render(): void
    {
        $this->actingAs($this->admin())->get('/admin')->assertOk()->assertSee('Jadwal fotografer');
        $this->actingAs($this->admin())->get('/admin/bookings')->assertOk();
        $this->actingAs($this->admin())->get(route('admin.bookings.show', Booking::first()))->assertOk();
        $this->actingAs(User::firstWhere('email', 'user@demo.test'))->get('/dashboard')->assertOk()->assertSee('Sesi berikutnya');
    }
}
