<?php

namespace Tests\Feature\Notifications;

use App\Models\AppointmentBooking;
use App\Models\AppointmentSlot;
use App\Models\ContactMessage;
use App\Models\User;
use App\Support\AvailabilityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Symfony\Component\Mime\Email;
use Tests\TestCase;

class ContactAndBookingNotificationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'mail.default' => 'array',
            'brightshell.contact_recipient' => 'pro@brightshell.test',
            'brightshell.notify_copy' => ['perso@example.com'],
        ]);
    }

    /** @return Collection<int, Email> */
    private function sentEmails(): Collection
    {
        return collect(app('mail.manager')->mailer('array')->getSymfonyTransport()->messages())
            ->map(fn ($sent) => $sent->getOriginalMessage());
    }

    /** @return list<string> */
    private function recipientsOf(Email $email): array
    {
        return array_map(fn ($address) => $address->getAddress(), $email->getTo());
    }

    private function admin(): User
    {
        return User::factory()->create(['email_verified_at' => now(), 'is_admin' => true]);
    }

    private function futureSlot(): AppointmentSlot
    {
        return AppointmentSlot::create([
            'starts_at' => now()->addDays(3)->setTime(10, 0),
            'ends_at' => now()->addDays(3)->setTime(10, 30),
            'status' => AppointmentSlot::STATUS_OPEN,
        ]);
    }

    public function test_contact_message_is_stored_and_sent_to_pro_and_personal_addresses(): void
    {
        $this->post('https://contact.brightshell.test/', [
            'type' => ContactMessage::TYPE_GENERAL,
            'first_name' => 'Jeanne',
            'last_name' => 'Martin',
            'email' => 'jeanne@example.com',
            'body' => 'Bonjour, une question sur vos applications.',
        ])->assertRedirect();

        $this->assertDatabaseHas('contact_messages', ['email' => 'jeanne@example.com', 'status' => ContactMessage::STATUS_OPEN]);

        $emails = $this->sentEmails();
        $this->assertCount(2, $emails);
        $this->assertEqualsCanonicalizing(
            ['pro@brightshell.test', 'perso@example.com'],
            $emails->flatMap(fn (Email $e) => $this->recipientsOf($e))->all(),
        );
        $this->assertStringContainsString('Jeanne Martin', (string) $emails->first()->getHtmlBody());
    }

    public function test_booking_request_notifies_pro_and_personal_addresses(): void
    {
        $halfDay = app(AvailabilityService::class)->halfDays()[0];

        $this->post('https://agenda.brightshell.test/reserver', [
            'half_days' => [$halfDay['key']],
            'first_name' => 'Paul',
            'last_name' => 'Durand',
            'email' => 'paul@example.com',
            'message' => 'Parler d’un site.',
        ])->assertRedirect();

        $booking = AppointmentBooking::query()->where('email', 'paul@example.com')->first();
        $this->assertNotNull($booking);
        $this->assertSame(AppointmentBooking::STATUS_PENDING, $booking->status);
        $this->assertNull($booking->appointment_slot_id);
        $this->assertSame($halfDay['date'], $booking->half_days[0]['date']);
        $this->assertSame($halfDay['period'], $booking->half_days[0]['period']);
        $this->assertSame(0, AppointmentSlot::query()->count());

        $emails = $this->sentEmails();
        $this->assertCount(2, $emails);
        $this->assertStringStartsWith('[RDV]', (string) $emails->first()->getSubject());
        $this->assertStringContainsString($halfDay['periodLabel'], (string) $emails->first()->getHtmlBody());
    }

    public function test_admin_sees_pending_requests_in_menu_and_list(): void
    {
        $slot = $this->futureSlot();
        AppointmentBooking::create([
            'appointment_slot_id' => $slot->id,
            'half_days' => [[
                'date' => $slot->starts_at->toDateString(),
                'period' => AppointmentBooking::PERIOD_MORNING,
            ]],
            'status' => AppointmentBooking::STATUS_PENDING,
            'first_name' => 'Paul',
            'last_name' => 'Durand',
            'email' => 'paul@example.com',
        ]);
        $slot->update(['status' => AppointmentSlot::STATUS_BOOKED]);

        $admin = $this->admin();

        $this->actingAs($admin)
            ->getOnHost('admin.brightshell.test', '/')
            ->assertOk()
            ->assertSee('1 demande(s) de rendez-vous');

        $this->actingAs($admin)
            ->getOnHost('admin.brightshell.test', '/agenda/demandes')
            ->assertOk()
            ->assertSee('Paul Durand')
            ->assertSee('Matin')
            ->assertSee('Demandes de RDV')
            ->assertSee('1 à traiter', false);
    }

    public function test_confirming_a_booking_emails_the_visitor(): void
    {
        $slot = $this->futureSlot();
        $booking = AppointmentBooking::create([
            'appointment_slot_id' => $slot->id,
            'status' => AppointmentBooking::STATUS_PENDING,
            'first_name' => 'Paul',
            'last_name' => 'Durand',
            'email' => 'paul@example.com',
        ]);
        $slot->update(['status' => AppointmentSlot::STATUS_BOOKED]);

        $this->actingAs($this->admin())
            ->patch('https://admin.brightshell.test/agenda/demandes/'.$booking->id, [
                'status' => AppointmentBooking::STATUS_CONFIRMED,
                'note' => 'Je vous appelle.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(AppointmentBooking::STATUS_CONFIRMED, $booking->fresh()->status);

        $email = $this->sentEmails()->sole();
        $this->assertSame(['paul@example.com'], $this->recipientsOf($email));
        $this->assertStringContainsString('confirmé', (string) $email->getSubject());
        $this->assertStringContainsString('Je vous appelle.', (string) $email->getHtmlBody());
    }

    public function test_cancelling_a_booking_frees_the_slot_and_emails_the_visitor(): void
    {
        $slot = $this->futureSlot();
        $booking = AppointmentBooking::create([
            'appointment_slot_id' => $slot->id,
            'status' => AppointmentBooking::STATUS_PENDING,
            'first_name' => 'Paul',
            'last_name' => 'Durand',
            'email' => 'paul@example.com',
        ]);
        $slot->update(['status' => AppointmentSlot::STATUS_BOOKED]);

        $this->actingAs($this->admin())
            ->patch('https://admin.brightshell.test/agenda/demandes/'.$booking->id, [
                'status' => AppointmentBooking::STATUS_CANCELLED,
            ])
            ->assertRedirect();

        $this->assertSame(AppointmentBooking::STATUS_CANCELLED, $booking->fresh()->status);
        $this->assertSame(AppointmentSlot::STATUS_OPEN, $slot->fresh()->status);
        $email = $this->sentEmails()->sole();
        $this->assertStringContainsString('annulé', (string) $email->getSubject());
        $this->assertStringNotContainsString('Choisir un autre créneau', (string) $email->getHtmlBody());
    }
}
