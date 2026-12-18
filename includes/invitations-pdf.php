<?php
declare(strict_types=1);

function ri_download_rsvp_pdf(PDOStatement $registrations, array $statistics, string $trip = 'all'): never
{
    $library = __DIR__ . '/vendor/tfpdf/';
    // Lire directement les fontes et désactiver le cache d’écriture de tFPDF.
    define('FPDF_FONTPATH', $library . 'metrics/');
    define('_SYSTEM_TTFONTS', $library . 'font/unifont/');
    require_once $library . 'font/unifont/ttfonts.php';
    require_once $library . 'tfpdf.php';

    $pdf = new class extends tFPDF {
        public array $statistics;
        public string $reportTitle = 'Royal Impact · Inscriptions RADAH';
        public string $tripLabel = '';
        public bool $combinedTransport = false;

        public function Header()
        {
            $this->SetFillColor(16, 27, 54);
            $this->Rect(0, 0, 210, $this->tripLabel === '' ? 38 : 45, 'F');
            $this->SetXY(14, 9);
            $this->SetTextColor(255, 255, 255);
            $this->SetFont('DejaVu', 'B', 17);
            $this->Cell(182, 9, $this->reportTitle, 0, 1);
            $this->SetFont('DejaVu', '', 10);
            $totalLabel = $this->combinedTransport ? ' réservation(s) au total' : ' inscription(s)';
            $this->Cell(182, 8, array_sum($this->statistics) . $totalLabel . ' · ' . $this->statistics['confirmed'] . ' confirmée(s) · '
                         . $this->statistics['tentative'] . ' hésitante(s) · Confidentiel', 0, 1);
            if ($this->tripLabel !== '') {
                $this->Cell(182, 7, 'Transport · ' . $this->tripLabel, 0, 1);
            }
            $this->SetY($this->tripLabel === '' ? 47 : 54);
        }

        public function Footer()
        {
            $this->SetY(-15);
            $this->SetTextColor(80, 96, 121);
            $this->SetFont('DejaVu', '', 9);
            $this->Cell(182, 8, 'Royal Impact · ' . date('d/m/Y') . ' · Page ' . $this->PageNo() . '/{nb}');
        }
    };

    $transportReport = $trip === 'transport' || in_array($trip, RI_RADAH_PAID_TRIPS, true);
    $pdf->statistics = $statistics;
    $pdf->combinedTransport = $trip === 'transport';
    $pdf->tripLabel = $trip === 'all' ? '' : RI_RADAH_TRIP_FILTERS[$trip];
    if ($transportReport) {
        $pdf->reportTitle = 'Royal Impact · Fiche de transport RADAH';
    }
    $pdf->SetTitle($transportReport ? 'Fiche de transport RADAH - Royal Impact' : 'Inscriptions RADAH - Royal Impact');
    $pdf->SetAuthor('Royal Impact');
    $pdf->SetMargins(14, 12, 14);
    $pdf->SetAutoPageBreak(false);
    $pdf->AliasNbPages();
    $pdf->AddFont('DejaVu', '', 'DejaVuSans.ttf', true);
    $pdf->AddFont('DejaVu', 'B', 'DejaVuSans-Bold.ttf', true);
    if (!$pdf->combinedTransport) {
        $pdf->AddPage();
    }

    $currentTrip = null;
    $number = 0;
    $hasRows = false;
    while ($row = $registrations->fetch()) {
        $hasRows = true;
        if ($pdf->combinedTransport) {
            $group = match ($row['transport_option']) {
                'aller-simple' => 'aller-simple',
                'retour-simple' => 'retour-simple',
                default => 'aller-retour',
            };
            if ($group !== $currentTrip) {
                $currentTrip = $group;
                $pdf->tripLabel = RI_RADAH_TRIP_FILTERS[$group];
                $pdf->AddPage();
                $number = 0;
            }
        }

        if ($pdf->GetY() > 200) {
            $pdf->AddPage();
        }
        $pdf->SetTextColor(16, 27, 54);
        $pdf->SetFont('DejaVu', 'B', 11);
        $prefix = $transportReport ? ++$number . '. ' : '';
        $pdf->MultiCell(182, 6, $prefix . $row['first_name'] . ' ' . $row['last_name']);
        $pdf->SetFont('DejaVu', '', 10);
        $pdf->MultiCell(182, 5, 'Contact  ' . $row['contact']);
        $pdf->MultiCell(182, 5, 'Résidence  ' . $row['residence']);
        $pdf->MultiCell(182, 5, 'Transport  ' . ri_rsvp_transport_label($row['transport_option']));
        $pdf->SetTextColor(80, 96, 121);
        $status = $row['contacted_at'] ? 'Contacté' : 'À contacter';
        $pdf->Cell(182, 6, ri_date($row['registered_at']) . ' · ' . ri_rsvp_attendance_label($row['attendance']) . ' · ' . $status, 'B', 1);
        $pdf->Ln(3);
    }

    if (!$hasRows) {
        if ($pdf->PageNo() === 0) {
            $pdf->AddPage();
        }
        $pdf->SetFont('DejaVu', '', 11);
        $pdf->Cell(182, 9, match ($trip) {
            'all' => 'Aucune inscription pour le moment.',
            'transport' => 'Aucune réservation de transport enregistrée.',
            default => 'Aucun participant pour ce type de trajet.',
        });
    }

    $content = $pdf->Output('S');
    header('Cache-Control: private, no-store');
    header('Content-Type: application/pdf');
    $filename = $transportReport
        ? 'fiche-transport-radah' . ($trip === 'transport' ? '' : '-' . $trip) . '.pdf'
        : 'inscriptions-radah' . ($trip === 'all' ? '' : '-' . $trip) . '.pdf';
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    echo $content;
    exit;
}
