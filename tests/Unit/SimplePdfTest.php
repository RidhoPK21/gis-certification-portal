<?php
namespace Tests\Unit;

use App\Support\SimplePdf;
use PHPUnit\Framework\TestCase;

class SimplePdfTest extends TestCase
{
    public function test_writer_creates_valid_pdf_signature_and_multiple_pages(): void
    {
        $pdf=new SimplePdf();$pdf->paragraph('TINJAUAN PERMOHONAN SERTIFIKASI',14,18,true);
        for($i=1;$i<=120;$i++)$pdf->paragraph("Baris kajian dokumen {$i} - Cukup / Memenuhi",9,12);
        $raw=$pdf->raw();
        $this->assertStringStartsWith('%PDF-1.4',$raw);
        preg_match('/\/Count (\d+)/', $raw, $match);
        $this->assertGreaterThan(1, (int) ($match[1] ?? 0));
        $this->assertStringEndsWith('%%EOF',$raw);
    }
    public function test_writer_embeds_official_jpeg_logo(): void
    {
        $pdf = new SimplePdf();
        $pdf->imageJpeg(dirname(__DIR__, 2).'/public/assets/gis-logo-pdf.jpg', 30, 30, 40, 41);
        $raw = $pdf->raw();

        $this->assertStringContainsString('/Subtype /Image', $raw);
        $this->assertStringContainsString('/Filter /DCTDecode', $raw);
        $this->assertStringContainsString('/Im1', $raw);
    }

}
