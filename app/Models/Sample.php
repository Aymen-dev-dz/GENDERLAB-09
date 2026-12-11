<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sample extends Model
{
    use HasFactory;

    protected $fillable = [
        'qr_code',
        'user_id',
        'species_id',
        'custom_species_name',
        'analysis_type',
        'sample_type',
        'quantity',
        'delivery_method',
        'status',
        'is_paid',
        'estimated_price',
        'payment_required',
        'client_access_granted',
        'notes',
        'pre_scan_image_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function species()
    {
        return $this->belongsTo(Species::class);
    }

    public function result()
    {
        return $this->hasOne(Result::class);
    }

    /**
     * Parse stored comma-separated analysis_type string into normalized keys.
     *
     * @return list<string>
     */
    public static function parseAnalysisTypes(?string $value): array
    {
        $parts = array_filter(array_map('trim', explode(',', (string) $value)));
        $valid = array_values(array_unique(array_intersect($parts, ['sexage', 'parentage', 'pathogens'])));

        return $valid ?: ['sexage'];
    }

    /**
     * Format one or multiple analysis types into a human-readable French label.
     */
    public static function formatAnalysisTypes(?string $value, bool $compact = false): string
    {
        $labels = $compact
            ? [
                'sexage' => 'Sexage ADN',
                'parentage' => 'Test Parenté',
                'pathogens' => 'Bilan Pathogènes',
            ]
            : [
                'sexage' => 'Sexage ADN (PCR)',
                'parentage' => 'Test de Parenté',
                'pathogens' => 'Bilan Pathogènes (PCR)',
            ];

        return implode(' + ', array_map(
            fn (string $type) => $labels[$type] ?? 'Sexage ADN (PCR)',
            self::parseAnalysisTypes($value)
        ));
    }
}
