<?php

namespace App\Services;

use App\Models\Sample;

/**
 * Generates an authentic A4 PDF 1.4 laboratory certificate with embedded logo,
 * scannable QR code (cached), vector lab seal, PCR methodology, and clickable verification link.
 */
class CertificatePdfService
{
    private const PAGE_WIDTH = 595.28;
    private const PAGE_HEIGHT = 841.89;

    public function build(Sample $sample): string
    {
        $sample->loadMissing(['species', 'user', 'result.biologist']);

        $speciesName = $sample->custom_species_name ?: ($sample->species->name ?? 'Espèce non spécifiée');
        $speciesFamily = $sample->species->family ?? 'Non spécifiée';
        $primerSet = $sample->species->primer_set ?: 'CHD1 Universel';
        $analysisLabel = match ($sample->analysis_type ?? 'sexage') {
            'pathogens' => 'Bilan Pathogènes (PCR)',
            'parentage' => 'Test de Parenté ADN',
            default => 'Sexage Moléculaire Aviaire (PCR)',
        };
        $sampleTypeLabel = match ($sample->sample_type) {
            'feather' => 'Plume',
            'blood' => 'Sang',
            'eggshell' => 'Coquille',
            default => ucfirst((string) $sample->sample_type),
        };
        $result = $sample->result;

        $verdictText = match (optional($result)->sex_result) {
            'Male' => 'MÂLE  (ZZ)',
            'Female' => 'FEMELLE  (ZW)',
            default => 'NON CONCLUANT',
        };
        $verdictSub = match (optional($result)->sex_result) {
            'Male' => 'Profil homogamétique ZZ — 1 bande CHD1-Z amplifiée',
            'Female' => 'Profil hétérogamétique ZW — 2 bandes CHD1-Z & CHD1-W amplifiées',
            default => 'Amplification insuffisante ou profil ambigu — Nouveau prélèvement conseillé',
        };
        $verdictRgb = match (optional($result)->sex_result) {
            'Male' => [0.18, 0.24, 0.78],
            'Female' => [0.78, 0.12, 0.45],
            default => [0.42, 0.45, 0.52],
        };
        $verdictBgRgb = match (optional($result)->sex_result) {
            'Male' => [0.94, 0.96, 1.00],
            'Female' => [1.00, 0.94, 0.97],
            default => [0.96, 0.97, 0.98],
        };

        $qualityLabel = optional($result)->quality_check === 'Good' ? 'Optimale (ADN net)' : 'Dégradée / Insuffisante';
        $confidence = (int) (optional($result)->confidence_score ?? 0);
        $biologistName = optional(optional($result)->biologist)->name ?? 'Biologiste GenDer Lab';
        $reportDate = optional($result)->updated_at?->format('d/m/Y') ?? now()->format('d/m/Y');
        $refCode = 'GL-' . date('Y') . '-' . str_pad((string) $sample->id, 5, '0', STR_PAD_LEFT);
        $checksum = strtoupper(substr(hash('sha256', $sample->id . '|' . $sample->qr_code), 0, 16));
        $comment = trim((string) (optional($result)->comment ?: 'Amplification PCR conforme aux standards qualité du laboratoire GenDer Lab.'));
        $ringOrNote = trim((string) ($sample->notes ?: 'Aucune bague / référence renseignée'));
        $verifyUrl = route('verify.qr', $sample->qr_code);

        // Prepare embedded JPEG images (logo, optional QR code, optional electrophoresis gel)
        $images = [];
        $logoPath = public_path('images/logo.png');
        if (is_file($logoPath) && ($logoImg = $this->toJpeg($logoPath))) {
            $images['Im1'] = $logoImg;
        }

        if ($qrImg = $this->fetchCachedQrJpeg($verifyUrl, $sample->qr_code)) {
            $images['Im3'] = $qrImg;
        }

        if (optional($result)->gel_image_path) {
            foreach ([
                public_path('storage/' . $result->gel_image_path),
                storage_path('app/public/' . $result->gel_image_path),
            ] as $cand) {
                if (is_file($cand) && ($gelImg = $this->toJpeg($cand))) {
                    $images['Im2'] = $gelImg;
                    break;
                }
            }
        }

        $stream = '';

        // Subtle outer page frame
        $stream .= $this->rect(20, 20, self::PAGE_WIDTH - 40, self::PAGE_HEIGHT - 40, null, [0.88, 0.91, 0.95], 0.7);

        // Top Navy Header Banner
        $stream .= $this->rect(20, 20, self::PAGE_WIDTH - 40, 96, [0.04, 0.08, 0.18]);
        $stream .= $this->rect(20, 116, self::PAGE_WIDTH - 40, 3.5, [0.02, 0.71, 0.83]);

        if (isset($images['Im1'])) {
            $stream .= $this->rect(38, 38, 56, 56, [1, 1, 1]);
            $stream .= $this->drawImage('Im1', 42, 42, 48, 48, $images['Im1']['w'], $images['Im1']['h']);
            $titleX = 108;
        } else {
            $titleX = 40;
        }

        $stream .= $this->text($titleX, 58, 'GenDer Lab', 22, 'F2', [1, 1, 1]);
        $stream .= $this->text($titleX, 76, 'Laboratoire de Sexage Moléculaire & Diagnostic Aviaire', 9.5, 'F1', [0.65, 0.86, 0.97]);
        $stream .= $this->text($titleX, 92, 'Algérie  •  info.genderlab.dz@gmail.com  •  06 69 08 47 02', 8.5, 'F1', [0.75, 0.80, 0.88]);

        $stream .= $this->text(412, 54, 'CERTIFICAT ' . $refCode, 11.5, 'F2', [0.40, 0.90, 0.98]);
        $stream .= $this->text(412, 71, 'Dossier N° : #' . $sample->id . '   •   Émis le ' . $reportDate, 8.5, 'F1', [0.88, 0.92, 0.97]);
        $stream .= $this->text(412, 86, 'Empreinte : ' . $checksum, 8, 'F1', [0.64, 0.72, 0.82]);

        // Document Title Ribbon (mathematically centered)
        $stream .= $this->rect(38, 134, 519, 32, [0.95, 0.97, 1.0], [0.82, 0.87, 0.95], 0.8);
        $stream .= $this->centerText(38, 519, 155, 'CERTIFICAT OFFICIEL D\'ANALYSE GÉNÉTIQUE', 13, 'F2', [0.06, 0.12, 0.28]);

        // Left Card: Breeder Info
        $stream .= $this->rect(38, 180, 250, 128, [0.99, 0.99, 1.0], [0.88, 0.91, 0.95], 0.7);
        $stream .= $this->rect(38, 180, 250, 4, [0.29, 0.33, 0.82]);
        $stream .= $this->text(52, 202, 'DEMANDEUR / ÉLEVEUR', 8.5, 'F2', [0.29, 0.33, 0.82]);
        $stream .= $this->text(52, 222, $this->truncate($sample->user->name ?? '-', 30), 11.5, 'F2', [0.07, 0.10, 0.16]);
        $stream .= $this->text(52, 240, 'Email : ' . $this->truncate($sample->user->email ?? '-', 34), 8.5, 'F1', [0.30, 0.35, 0.43]);
        $stream .= $this->text(52, 256, 'Affixe / ID : ' . ($sample->user->breeder_id ?: 'Non renseigné'), 8.5, 'F1', [0.30, 0.35, 0.43]);
        $stream .= $this->text(52, 272, 'Téléphone : ' . ($sample->user->phone ?: 'Non renseigné'), 8.5, 'F1', [0.30, 0.35, 0.43]);
        $stream .= $this->text(52, 288, 'Date d\'enregistrement : ' . $sample->created_at->format('d/m/Y'), 8.5, 'F1', [0.30, 0.35, 0.43]);

        // Right Card: Specimen & PCR Protocol
        $stream .= $this->rect(307, 180, 250, 128, [0.99, 0.99, 1.0], [0.88, 0.91, 0.95], 0.7);
        $stream .= $this->rect(307, 180, 250, 4, [0.02, 0.71, 0.83]);
        $stream .= $this->text(321, 202, 'SPÉCIMEN & PROTOCOLE PCR', 8.5, 'F2', [0.02, 0.50, 0.65]);
        $stream .= $this->text(321, 222, $this->truncate($speciesName, 32), 11.5, 'F3', [0.07, 0.10, 0.16]);
        $stream .= $this->text(321, 240, 'Famille : ' . $this->truncate($speciesFamily, 28) . '  •  Amorce : ' . $primerSet, 8.5, 'F1', [0.30, 0.35, 0.43]);
        $stream .= $this->text(321, 256, 'Analyse : ' . $this->truncate($analysisLabel, 32), 8.5, 'F1', [0.30, 0.35, 0.43]);
        $stream .= $this->text(321, 272, 'Support : ' . $sampleTypeLabel . ' (x' . ($sample->quantity ?? 1) . ')  •  ADN : ' . $qualityLabel, 8.5, 'F1', [0.30, 0.35, 0.43]);
        $stream .= $this->text(321, 288, 'Bague / Réf. : ' . $this->truncate($ringOrNote, 32), 8.5, 'F1', [0.30, 0.35, 0.43]);

        // Main Verdict Box (mathematically centered)
        $stream .= $this->rect(38, 324, 519, 118, $verdictBgRgb, $verdictRgb, 1.2);
        $stream .= $this->centerText(38, 519, 348, 'RÉSULTAT BIOLOGIQUE CERTIFIÉ', 9, 'F2', [0.32, 0.36, 0.46]);
        $stream .= $this->centerText(38, 519, 386, $verdictText, 27, 'F2', $verdictRgb);
        $stream .= $this->centerText(38, 519, 408, $verdictSub, 9, 'F3', [0.25, 0.30, 0.38]);
        $stream .= $this->centerText(38, 519, 428, 'Indice de confiance validé : ' . $confidence . '%   •   Statut laboratoire : CERTIFIÉ', 9.5, 'F2', [0.06, 0.46, 0.30]);

        // Methodology & Protocol Strip
        $stream .= $this->rect(38, 456, 519, 64, [0.97, 0.98, 0.99], [0.88, 0.91, 0.95], 0.7);
        $stream .= $this->text(52, 474, 'MÉTHODE ANALYTIQUE & CONTRÔLE MOLÉCULAIRE', 8.5, 'F2', [0.15, 0.22, 0.36]);
        $stream .= $this->text(52, 490, 'Extraction de l\'ADN génomique suivie d\'une amplification PCR du gène conservé CHD1 (chromosomes sexuels Z et W aviaires)', 8.2, 'F1', [0.30, 0.35, 0.43]);
        $stream .= $this->text(52, 504, 'et séparation par électrophorèse sur gel d\'agarose. Témoin positif et contrôle négatif validés lors de la série analytique.', 8.2, 'F1', [0.30, 0.35, 0.43]);

        // Observations + Optional Electrophoresis Gel
        $cursorY = 534;
        if (isset($images['Im2'])) {
            $stream .= $this->rect(38, $cursorY, 519, 128, [0.99, 0.99, 1.0], [0.88, 0.91, 0.95], 0.7);
            $stream .= $this->text(52, $cursorY + 19, 'CLICHÉ D\'ÉLECTROPHORÈSE PCR & OBSERVATIONS', 8.5, 'F2', [0.29, 0.33, 0.82]);
            $stream .= $this->drawImage('Im2', 52, $cursorY + 28, 148, 88, $images['Im2']['w'], $images['Im2']['h']);

            $stream .= $this->text(215, $cursorY + 38, 'Interprétation du biologiste :', 9, 'F2', [0.10, 0.14, 0.22]);
            $lines = $this->wrapText($comment, 60, 5);
            foreach ($lines as $idx => $line) {
                $stream .= $this->text(215, $cursorY + 54 + ($idx * 14), $line, 9, 'F3', [0.24, 0.29, 0.37]);
            }
            $cursorY += 140;
        } else {
            $stream .= $this->rect(38, $cursorY, 519, 86, [0.99, 0.99, 1.0], [0.88, 0.91, 0.95], 0.7);
            $stream .= $this->text(52, $cursorY + 20, 'OBSERVATIONS DU BIOLOGISTE', 8.5, 'F2', [0.29, 0.33, 0.82]);
            $lines = $this->wrapText($comment, 88, 4);
            foreach ($lines as $idx => $line) {
                $stream .= $this->text(52, $cursorY + 38 + ($idx * 14), $line, 9.2, 'F3', [0.20, 0.25, 0.33]);
            }
            $cursorY += 100;
        }

        // Authentication QR + Vector Stamp + Biologist Signature Block
        $authY = max($cursorY + 10, 676);
        $stream .= $this->rect(38, $authY, 519, 1.0, [0.84, 0.88, 0.94]);

        if (isset($images['Im3'])) {
            $stream .= $this->rect(38, $authY + 14, 82, 82, [1, 1, 1], [0.82, 0.86, 0.92], 0.7);
            $stream .= $this->drawImage('Im3', 43, $authY + 19, 72, 72, $images['Im3']['w'], $images['Im3']['h']);
            $verifX = 132;
        } else {
            $verifX = 38;
        }

        $stream .= $this->text($verifX, $authY + 30, 'AUTHENTIFICATION EN LIGNE (SCANNER OU CLIQUER)', 8.5, 'F2', [0.12, 0.18, 0.30]);
        $stream .= $this->text($verifX, $authY + 46, $this->truncate($verifyUrl, 52), 8, 'F1', [0.18, 0.28, 0.78]);
        $stream .= $this->text($verifX, $authY + 62, 'UUID BioTag : ' . $sample->qr_code, 7.8, 'F1', [0.38, 0.43, 0.52]);
        $stream .= $this->text($verifX, $authY + 76, 'Contrôle d\'intégrité SHA-256 : ' . $checksum, 7.8, 'F1', [0.38, 0.43, 0.52]);

        // Signature Box (right)
        $stream .= $this->rect(372, $authY + 14, 185, 82, [0.96, 0.98, 1.0], [0.76, 0.82, 0.92], 0.8);
        $stream .= $this->text(384, $authY + 32, 'VALIDÉ PAR LE LABORATOIRE', 8, 'F2', [0.29, 0.33, 0.82]);
        $stream .= $this->text(384, $authY + 52, $this->truncate($biologistName, 24), 11.5, 'F2', [0.06, 0.10, 0.18]);
        $stream .= $this->text(384, $authY + 68, 'Signature numérique certifiée', 8, 'F3', [0.38, 0.44, 0.53]);
        $stream .= $this->text(384, $authY + 82, 'Le ' . $reportDate . ' • GenDer Lab DZ', 7.8, 'F1', [0.38, 0.44, 0.53]);

        // Vector Circular Official Lab Stamp overlapping top-right corner of signature box
        $stream .= $this->drawSeal(532, $authY + 32, 'GENDER LAB', date('Y'));

        // Page Footer
        $stream .= $this->text(38, 808, 'GenDer Lab Algérie  •  Document certifié électroniquement — Vérifiez toujours l\'authenticité via le QR BioTag ci-dessus.', 7.8, 'F1', [0.46, 0.51, 0.58]);

        return $this->assemblePdf($stream, $images, $verifyUrl, [$verifX, $authY + 36, 230, 18]);
    }

    private function assemblePdf(string $contentStream, array $images, string $verifyUrl, array $linkBox): string
    {
        $objects = [];
        $xObjectEntries = [];
        $nextId = 9; // 8 is reserved for /Annot Link
        $imageObjs = [];

        foreach ($images as $name => $img) {
            $id = $nextId++;
            $xObjectEntries[] = "/{$name} {$id} 0 R";
            $len = strlen($img['bytes']);
            $imageObjs[$id] = "<< /Type /XObject /Subtype /Image /Width {$img['w']} /Height {$img['h']} /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length {$len} >>\nstream\n{$img['bytes']}\nendstream";
        }

        $xObjectDict = empty($xObjectEntries) ? '' : ' /XObject << ' . implode(' ', $xObjectEntries) . ' >>';
        $linkPdfY1 = self::PAGE_HEIGHT - $linkBox[1] - $linkBox[3];
        $linkPdfY2 = self::PAGE_HEIGHT - $linkBox[1];
        $linkRect = sprintf('%.2F %.2F %.2F %.2F', $linkBox[0], $linkPdfY1, $linkBox[0] + $linkBox[2], $linkPdfY2);
        $safeUri = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $verifyUrl);

        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[2] = '<< /Type /Pages /Kids [3 0 R] /Count 1 >>';
        $objects[3] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595.28 841.89] /Annots [8 0 R] /Resources << /Font << /F1 4 0 R /F2 5 0 R /F3 6 0 R >>' . $xObjectDict . ' >> /Contents 7 0 R >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objects[5] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';
        $objects[6] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Oblique /Encoding /WinAnsiEncoding >>';
        $objects[7] = '<< /Length ' . strlen($contentStream) . " >>\nstream\n" . $contentStream . "\nendstream";
        $objects[8] = "<< /Type /Annot /Subtype /Link /Rect [{$linkRect}] /Border [0 0 0] /A << /S /URI /URI ({$safeUri}) >> >>";

        foreach ($imageObjs as $id => $body) {
            $objects[$id] = $body;
        }

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [0 => 0];
        ksort($objects);

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n0000000000 65535 f \n";
        for ($i = 1; $i < $count; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF\n";

        return $pdf;
    }

    private function rect(float $x, float $topY, float $w, float $h, ?array $fillRgb = null, ?array $strokeRgb = null, float $lineWidth = 0.8): string
    {
        $pdfY = self::PAGE_HEIGHT - $topY - $h;
        $out = '';
        if ($fillRgb) {
            $out .= sprintf("%.3F %.3F %.3F rg\n", $fillRgb[0], $fillRgb[1], $fillRgb[2]);
        }
        if ($strokeRgb) {
            $out .= sprintf("%.3F %.3F %.3F RG %.2F w\n", $strokeRgb[0], $strokeRgb[1], $strokeRgb[2], $lineWidth);
        }
        $op = $fillRgb && $strokeRgb ? 'B' : ($fillRgb ? 'f' : 'S');
        $out .= sprintf("%.2F %.2F %.2F %.2F re %s\n", $x, $pdfY, $w, $h, $op);

        return $out;
    }

    private function drawSeal(float $cx, float $topCy, string $label, string $year): string
    {
        $cy = self::PAGE_HEIGHT - $topCy;
        $out = "q 0.14 0.30 0.72 RG 1.2 w\n";
        $out .= $this->circlePath($cx, $cy, 24) . " S\n";
        $out .= "0.6 w\n" . $this->circlePath($cx, $cy, 19.5) . " S\n";
        $out .= "Q\n";
        $out .= $this->text($cx - 17, $topCy - 2, 'CERTIFIE', 5.8, 'F2', [0.14, 0.30, 0.72]);
        $out .= $this->text($cx - 19, $topCy + 5, $label, 5.5, 'F2', [0.14, 0.30, 0.72]);
        $out .= $this->text($cx - 7, $topCy + 12, $year, 5.5, 'F1', [0.14, 0.30, 0.72]);

        return $out;
    }

    private function circlePath(float $cx, float $cy, float $r): string
    {
        $k = 0.55228475 * $r;

        return sprintf(
            "%.2F %.2F m %.2F %.2F %.2F %.2F %.2F %.2F c %.2F %.2F %.2F %.2F %.2F %.2F c %.2F %.2F %.2F %.2F %.2F %.2F c %.2F %.2F %.2F %.2F %.2F %.2F c",
            $cx + $r, $cy,
            $cx + $r, $cy + $k, $cx + $k, $cy + $r, $cx, $cy + $r,
            $cx - $k, $cy + $r, $cx - $r, $cy + $k, $cx - $r, $cy,
            $cx - $r, $cy - $k, $cx - $k, $cy - $r, $cx, $cy - $r,
            $cx + $k, $cy - $r, $cx + $r, $cy - $k, $cx + $r, $cy
        );
    }

    private function centerText(float $boxX, float $boxW, float $topY, string $str, float $size, string $font, array $rgb): string
    {
        $approxW = $this->approxWidth($str, $font, $size);
        $x = max($boxX + 6, $boxX + ($boxW - $approxW) / 2);

        return $this->text($x, $topY, $str, $size, $font, $rgb);
    }

    private function approxWidth(string $str, string $font, float $size): float
    {
        $len = mb_strlen($str, 'UTF-8');
        $factor = $font === 'F2' ? 0.56 : 0.50;

        return $len * $size * $factor;
    }

    private function text(float $x, float $topY, string $str, float $size, string $font, array $rgb): string
    {
        $pdfY = self::PAGE_HEIGHT - $topY;
        $escaped = $this->encodePdfText($str);

        return sprintf(
            "BT /%s %.1F Tf %.3F %.3F %.3F rg %.2F %.2F Td (%s) Tj ET\n",
            $font,
            $size,
            $rgb[0],
            $rgb[1],
            $rgb[2],
            $x,
            $pdfY,
            $escaped
        );
    }

    private function drawImage(string $name, float $x, float $topY, float $boxW, float $boxH, int $pxW, int $pxH): string
    {
        $scale = min($boxW / max(1, $pxW), $boxH / max(1, $pxH));
        $drawW = $pxW * $scale;
        $drawH = $pxH * $scale;
        $dx = $x + ($boxW - $drawW) / 2;
        $dy = self::PAGE_HEIGHT - $topY - $boxH + ($boxH - $drawH) / 2;

        return sprintf("q %.2F 0 0 %.2F %.2F %.2F cm /%s Do Q\n", $drawW, $drawH, $dx, $dy, $name);
    }

    private function encodePdfText(string $text): string
    {
        $win = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);
        if ($win === false) {
            $win = preg_replace('/[^\x20-\x7E]/', ' ', $text) ?? '';
        }

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $win);
    }

    private function truncate(string $text, int $maxLen): string
    {
        return mb_strlen($text, 'UTF-8') > $maxLen
            ? mb_substr($text, 0, $maxLen - 3, 'UTF-8') . '...'
            : $text;
    }

    private function wrapText(string $text, int $lineLen, int $maxLines): array
    {
        $wrapped = wordwrap(preg_replace('/\s+/', ' ', $text) ?? '', $lineLen, "\n", true);
        $lines = explode("\n", $wrapped);
        if (count($lines) > $maxLines) {
            $lines = array_slice($lines, 0, $maxLines);
            $lines[$maxLines - 1] = $this->truncate($lines[$maxLines - 1], $lineLen);
        }

        return $lines;
    }

    private function fetchCachedQrJpeg(string $verifyUrl, string $qrCode): ?array
    {
        $cacheDir = storage_path('app/public/qr_cache');
        if (!file_exists($cacheDir)) {
            @mkdir($cacheDir, 0755, true);
        }
        $cacheFile = $cacheDir . DIRECTORY_SEPARATOR . md5($qrCode) . '.png';

        if (!is_file($cacheFile) || filesize($cacheFile) < 100) {
            $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=160x160&margin=4&data=' . urlencode($verifyUrl);
            $ctx = stream_context_create(['http' => ['timeout' => 2.5]]);
            $png = @file_get_contents($qrUrl, false, $ctx);
            if ($png && strlen($png) > 100) {
                @file_put_contents($cacheFile, $png);
            }
        }

        return is_file($cacheFile) ? $this->toJpeg($cacheFile) : null;
    }

    private function toJpeg(string $path): ?array
    {
        if (!function_exists('imagecreatefromstring')) {
            return null;
        }
        $raw = @file_get_contents($path);
        if (!$raw) {
            return null;
        }
        $src = @imagecreatefromstring($raw);
        if (!$src) {
            return null;
        }

        $w = imagesx($src);
        $h = imagesy($src);
        $dst = imagecreatetruecolor($w, $h);
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $white);
        imagecopy($dst, $src, 0, 0, 0, 0, $w, $h);

        ob_start();
        imagejpeg($dst, null, 90);
        $jpegBytes = ob_get_clean();

        imagedestroy($src);
        imagedestroy($dst);

        if (!$jpegBytes) {
            return null;
        }

        return ['bytes' => $jpegBytes, 'w' => $w, 'h' => $h];
    }
}
