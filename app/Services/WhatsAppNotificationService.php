<?php

namespace App\Services;

use App\Models\Sample;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppNotificationService
{
    /**
     * Send a silent server-side WhatsApp notification to the lab admin
     * when a client submits a new sample. Never throws or blocks submission.
     */
    public function notifyNewSample(Sample $sample): void
    {
        $config = config('services.whatsapp', []);

        if (empty($config['enabled']) || empty($config['admin_phone'])) {
            return;
        }

        $sample->loadMissing(['user', 'species']);
        $message = $this->formatSampleMessage($sample);
        $driver = strtolower((string) ($config['driver'] ?? 'callmebot'));

        try {
            match ($driver) {
                'ultramsg' => $this->sendViaUltraMsg($config, $message),
                'meta' => $this->sendViaMetaCloud($config, $message),
                default => $this->sendViaCallMeBot($config, $message),
            };
        } catch (\Throwable $e) {
            Log::warning('WhatsApp notification failed: ' . $e->getMessage(), [
                'sample_id' => $sample->id,
                'driver' => $driver,
            ]);
        }
    }

    private function formatSampleMessage(Sample $sample): string
    {
        $analysisLabels = [
            'sexage' => 'Sexage ADN (PCR)',
            'parentage' => 'Test de Parenté',
            'pathogens' => 'Bilan Pathogènes (PCR)',
        ];

        $sampleLabels = [
            'feather' => 'Plume',
            'blood' => 'Sang',
            'eggshell' => 'Coquille',
        ];

        $deliveryLabels = [
            'courier' => 'Envoi postal / Transporteur',
            'dropoff' => 'Dépôt au laboratoire',
        ];

        $clientName = $sample->user->name ?? 'Client';
        $clientPhone = $sample->user->phone ?: ($sample->user->email ?? 'Non renseigné');
        $speciesName = $sample->custom_species_name ?: ($sample->species->name ?? 'Non spécifiée');
        $analysis = $analysisLabels[$sample->analysis_type] ?? $sample->analysis_type;
        $support = $sampleLabels[$sample->sample_type] ?? $sample->sample_type;
        $delivery = $deliveryLabels[$sample->delivery_method] ?? $sample->delivery_method;
        $price = number_format((int) $sample->estimated_price, 0, ',', ' ') . ' DA';

        $lines = [
            "🧬 *Nouvelle demande GenDer Lab (#{$sample->id})*",
            "• *Client* : {$clientName} ({$clientPhone})",
            "• *Analyse* : {$analysis}",
            "• *Espèce* : {$speciesName}",
            "• *Prélèvement* : {$support} × {$sample->quantity}",
            "• *Acheminement* : {$delivery}",
            "• *Montant estimé* : {$price}",
        ];

        if (!empty($sample->notes)) {
            $lines[] = "• *Note* : {$sample->notes}";
        }

        return implode("\n", $lines);
    }

    private function sendViaCallMeBot(array $config, string $message): void
    {
        if (empty($config['api_key'])) {
            return;
        }

        $response = Http::timeout(5)->get('https://api.callmebot.com/whatsapp.php', [
            'phone' => $config['admin_phone'],
            'text' => $message,
            'apikey' => $config['api_key'],
        ]);

        if (!$response->successful()) {
            Log::warning('CallMeBot WhatsApp error', ['status' => $response->status()]);
        }
    }

    private function sendViaUltraMsg(array $config, string $message): void
    {
        if (empty($config['instance_id']) || empty($config['api_key'])) {
            return;
        }

        $instanceId = urlencode((string) $config['instance_id']);
        $response = Http::timeout(5)->asForm()->post("https://api.ultramsg.com/{$instanceId}/messages/chat", [
            'token' => $config['api_key'],
            'to' => $config['admin_phone'],
            'body' => $message,
        ]);

        if (!$response->successful()) {
            Log::warning('UltraMsg WhatsApp error', ['status' => $response->status()]);
        }
    }

    private function sendViaMetaCloud(array $config, string $message): void
    {
        if (empty($config['phone_number_id']) || empty($config['api_key'])) {
            return;
        }

        $phoneNumberId = urlencode((string) $config['phone_number_id']);
        $response = Http::timeout(5)
            ->withToken((string) $config['api_key'])
            ->post("https://graph.facebook.com/v20.0/{$phoneNumberId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => ltrim((string) $config['admin_phone'], '+'),
                'type' => 'text',
                'text' => ['body' => $message],
            ]);

        if (!$response->successful()) {
            Log::warning('Meta WhatsApp Cloud API error', ['status' => $response->status()]);
        }
    }
}
