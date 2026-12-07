<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class PdfGenerator
{
    public function generateFromHtml(string $html, string $filename): ?string
    {
        try {
            $pdf = Pdf::loadHTML($html);
            $pdf->setPaper('A4', 'portrait');
            
            $path = 'pdfs/metadata/' . $filename;
            Storage::disk('public')->put($path, $pdf->output());
            
            return $path;
        } catch (\Throwable $e) {
            \Log::error('PDF generation failed', [
                'filename' => $filename,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    public function generateMetadataPdf($element, array $subElements): ?string
    {
        $html = $this->buildMetadataHtml($element, $subElements);
        $filename = 'metadata-' . $element->kode . '-' . time() . '.pdf';
        
        return $this->generateFromHtml($html, $filename);
    }

    public function generateSubElementMetadataPdf($subElement): ?string
    {
        $html = $this->buildSubElementMetadataHtml($subElement);
        $filename = 'subelement-meta-' . $subElement->kode . '-' . time() . '.pdf';
        
        return $this->generateFromHtml($html, $filename);
    }

    private function buildMetadataHtml($element, array $subElements): string
    {
        $subElementsHtml = '';
        foreach ($subElements as $index => $subElement) {
            $subElementsHtml .= '
            <tr>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($index + 1) . '</td>
                <td style="border: 1px solid #ddd; padding: 8px;">' . e($subElement->kode) . '</td>
                <td style="border: 1px solid #ddd; padding: 8px;">' . e($subElement->nama) . '</td>
                <td style="border: 1px solid #ddd; padding: 8px;">' . e($subElement->satuan ?: '-') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px;">' . e($subElement->keterangan ?: '-') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px;">' . e($subElement->meta_data ?: '-') . '</td>
            </tr>';
        }

        return '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: DejaVu Sans, sans-serif; font-size: 11px; margin: 20px; }
                h1 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
                h2 { color: #34495e; margin-top: 30px; }
                table { width: 100%; border-collapse: collapse; margin-top: 15px; }
                th { background-color: #3498db; color: white; padding: 10px; text-align: left; border: 1px solid #ddd; }
                .info-row { margin-bottom: 8px; }
                .info-label { font-weight: bold; display: inline-block; width: 200px; }
            </style>
        </head>
        <body>
            <h1>Metadata Element: ' . e($element->nama) . '</h1>
            
            <div class="info-row"><span class="info-label">Kode:</span> ' . e($element->kode ?? '-') . '</div>
            <div class="info-row"><span class="info-label">Unit:</span> ' . e($element->unit ?? '-') . '</div>
            <div class="info-row"><span class="info-label">Group:</span> ' . e($element->group ?? '-') . '</div>
            <div class="info-row"><span class="info-label">Jenis Data:</span> ' . e($element->jenis_data ?? '-') . '</div>
            <div class="info-row"><span class="info-label">Keterangan:</span> ' . e($element->keterangan ?: '-') . '</div>
            <div class="info-row"><span class="info-label">Dokumentasi:</span> ' . e($element->dokumentasi ?: '-') . '</div>
            <div class="info-row"><span class="info-label">Tanggal Generate:</span> ' . now()->format('d F Y H:i') . '</div>

            <h2>Sub-Element (' . count($subElements) . ' item)</h2>
            <table>
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 10%;">Kode</th>
                        <th style="width: 25%;">Nama</th>
                        <th style="width: 10%;">Satuan</th>
                        <th style="width: 25%;">Keterangan</th>
                        <th style="width: 25%;">Meta Data</th>
                    </tr>
                </thead>
                <tbody>
                    ' . $subElementsHtml . '
                </tbody>
            </table>
        </body>
        </html>';
    }

    private function buildSubElementMetadataHtml($subElement): string
    {
        return '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: DejaVu Sans, sans-serif; font-size: 11px; margin: 20px; }
                h1 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
                .info-row { margin-bottom: 12px; }
                .info-label { font-weight: bold; display: inline-block; width: 180px; }
                .meta-content { white-space: pre-wrap; background: #f8f9fa; padding: 15px; border-radius: 4px; border: 1px solid #ddd; }
            </style>
        </head>
        <body>
            <h1>Metadata Sub-Element: ' . e($subElement->nama) . '</h1>
            
            <div class="info-row"><span class="info-label">Kode:</span> ' . e($subElement->kode) . '</div>
            <div class="info-row"><span class="info-label">Satuan:</span> ' . e($subElement->satuan ?: '-') . '</div>
            <div class="info-row"><span class="info-label">Element Induk:</span> ' . e($subElement->element->nama ?? '-') . '</div>
            <div class="info-row"><span class="info-label">Keterangan:</span> ' . e($subElement->keterangan ?: '-') . '</div>
            <div class="info-row"><span class="info-label">Sumber Data:</span> ' . e($subElement->sumber_data ?: '-') . '</div>
            <div class="info-row"><span class="info-label">Metode Perhitungan:</span> ' . e($subElement->metode_perhitungan ?: '-') . '</div>
            <div class="info-row"><span class="info-label">Tanggal Generate:</span> ' . now()->format('d F Y H:i') . '</div>

            <h2>Meta Data</h2>
            <div class="meta-content">' . e($subElement->meta_data ?: 'Belum ada meta data') . '</div>
        </body>
        </html>';
    }
}