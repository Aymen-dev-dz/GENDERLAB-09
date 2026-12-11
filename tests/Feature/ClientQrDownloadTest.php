<?php

namespace Tests\Feature;

use App\Models\Sample;
use App\Models\Species;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class ClientQrDownloadTest extends TestCase
{
    use RefreshDatabase;

    private function createSampleForUser(User $user): Sample
    {
        $species = Species::create([
            'name' => 'Amazona aestiva',
            'family' => 'Psittacidae',
            'description' => 'Perroquet',
        ]);

        return Sample::create([
            'user_id' => $user->id,
            'species_id' => $species->id,
            'analysis_type' => 'sexage',
            'sample_type' => 'feather',
            'quantity' => 3,
            'delivery_method' => 'courier',
            'qr_code' => Str::uuid()->toString(),
            'status' => 'Pending',
            'is_paid' => false,
            'estimated_price' => 4500,
            'payment_required' => false,
        ]);
    }

    public function test_client_can_download_own_sample_qr_code(): void
    {
        $user = User::factory()->create();
        $sample = $this->createSampleForUser($user);
        $fakePng = "\x89PNG\r\n\x1a\nFAKEPNGDATA";

        Http::fake([
            'api.qrserver.com/*' => Http::response($fakePng, 200, ['Content-Type' => 'image/png']),
        ]);

        $response = $this->actingAs($user)->get(route('client.sample.qr', $sample->id));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/png');
        $response->assertHeader('Content-Disposition', 'attachment; filename="QR_BioTag_GenDerLab_' . $sample->id . '.png"');
        $this->assertSame($fakePng, $response->getContent());
    }

    public function test_client_cannot_download_another_users_sample_qr_code(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $sample = $this->createSampleForUser($owner);

        $response = $this->actingAs($otherUser)->get(route('client.sample.qr', $sample->id));

        $response->assertNotFound();
    }

    public function test_client_sample_show_displays_qr_download_button(): void
    {
        $user = User::factory()->create();
        $sample = $this->createSampleForUser($user);

        $response = $this->actingAs($user)->get(route('client.sample.show', $sample->id));

        $response->assertOk();
        $response->assertSee(route('client.sample.qr', $sample->id), false);
        $response->assertSee('Télécharger le Code QR');
    }

    public function test_failed_qr_generation_redirects_back_with_error(): void
    {
        $user = User::factory()->create();
        $sample = $this->createSampleForUser($user);

        Http::fake([
            'api.qrserver.com/*' => Http::response('', 500),
        ]);

        $response = $this->actingAs($user)
            ->from(route('client.sample.show', $sample->id))
            ->get(route('client.sample.qr', $sample->id));

        $response->assertRedirect(route('client.sample.show', $sample->id));
        $response->assertSessionHas('error');
    }
}
