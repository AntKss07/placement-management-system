<?php
// ─────────────────────────────────────────────────────────
// PDF GENERATOR — TCPDF wrapper for reports
// ─────────────────────────────────────────────────────────
class PdfGenerator {

    public static function generateReport(array $data, string $title, string $filename, array $headers = []): void {
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->SetCreator(SystemSetting::get('site_name', 'Placement Portal'));
        $pdf->SetAuthor(SystemSetting::get('college_name', 'College'));
        $pdf->SetTitle($title);
        $pdf->SetMargins(15, 20, 15);
        $pdf->SetHeaderMargin(5);
        $pdf->SetFooterMargin(10);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(true);
        $pdf->AddPage();

        // Title
        $pdf->SetFont('helvetica', 'B', 16);
        $pdf->SetTextColor(37, 99, 235);
        $pdf->Cell(0, 12, $title, 0, 1, 'C');
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('helvetica', '', 9);
        $pdf->Cell(0, 6, 'Generated on: ' . date('d M Y, H:i'), 0, 1, 'C');
        $pdf->Ln(4);

        // Build HTML table
        $html = '<table border="1" cellpadding="5" cellspacing="0" style="font-size:9pt;">';
        if (!empty($headers)) {
            $html .= '<tr style="background-color:#2563EB;color:#ffffff;">';
            foreach ($headers as $h) $html .= '<th><b>' . htmlspecialchars((string)$h) . '</b></th>';
            $html .= '</tr>';
        }
        $odd = true;
        foreach ($data as $row) {
            $bg   = $odd ? '#f8fafc' : '#ffffff';
            $html .= "<tr style=\"background-color:{$bg};\">";
            foreach (array_values($row) as $cell) {
                $html .= '<td>' . htmlspecialchars((string)$cell) . '</td>';
            }
            $html .= '</tr>';
            $odd = !$odd;
        }
        $html .= '</table>';

        $pdf->writeHTML($html, true, false, false, false, '');

        // Send to browser for download
        $pdf->Output($filename . '.pdf', 'D');
        exit;
    }

    // Generate student offer letter PDF
    public static function generateOfferLetter(array $data, string $outputPath): void {
        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetMargins(20, 25, 20);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->AddPage();

        $pdf->SetFont('helvetica', 'B', 18);
        $pdf->SetTextColor(37, 99, 235);
        $pdf->Cell(0, 12, 'OFFER LETTER', 0, 1, 'C');
        $pdf->SetFont('helvetica', '', 11);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->Ln(5);

        $html = "
            <p>Date: " . date('d F Y') . "</p>
            <p>Dear <b>" . htmlspecialchars($data['student_name'] ?? '') . "</b>,</p>
            <p>We are pleased to offer you the position of <b>" . htmlspecialchars($data['job_title'] ?? '') . "</b>
               at <b>" . htmlspecialchars($data['company_name'] ?? '') . "</b>.</p>
            <p><b>Package:</b> ₹" . number_format((float)($data['package'] ?? 0), 2) . " per annum</p>
            <p><b>Joining Date:</b> " . htmlspecialchars($data['joining_date'] ?? 'To be confirmed') . "</p>
            <br/>
            <p>We look forward to welcoming you to our team.</p>
            <br/>
            <p>Regards,<br/><b>HR Department</b><br/>" . htmlspecialchars($data['company_name'] ?? '') . "</p>
        ";
        $pdf->writeHTML($html);
        $pdf->Output($outputPath, 'F');
    }
}
