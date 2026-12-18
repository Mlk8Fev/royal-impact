<?php
declare(strict_types=1);

const RI_INVITATION_PATH = 'inscription-radah';
const RI_RADAH_TRANSPORT_OPEN = false;
const RI_RADAH_PAID_TRIPS = ['aller-retour', 'aller-simple', 'retour-simple'];
const RI_RADAH_TRIP_FILTERS = [
    'all' => 'Tous les participants',
    'transport' => 'Tous les trajets réservés',
    'aller-simple' => 'Aller simple',
    'aller-retour' => 'Aller-retour',
    'retour-simple' => 'Retour simple',
    'sans-transport' => 'Sans réservation',
];
const RI_RADAH_TRANSPORT = [
    'feh-kesse' => ['Feh Kessé', 'Aller-retour', 2500],
    'palmeraie' => ['Palmeraie, après barrage', 'Aller-retour', 2000],
    'cocody' => ['Cocody, à la vie', 'Aller-retour', 2000],
    'koumassi' => ['Koumassi Camp Commando', 'Aller-retour', 1500],
    'retour-simple' => ['Toutes destinations', 'Retour simple', 1500],
];

function ri_rsvp_transport_ready(PDO $db): bool
{
    try {
        $db->query('SELECT transport_option FROM event_rsvps LIMIT 0');
        return true;
    } catch (PDOException $error) {
        if (in_array($error->getCode(), ['42S02', '42S22'], true)) {
            return false;
        }
        throw $error;
    }
}

function ri_rsvp_transport_label(?string $key): string
{
    if ($key === null || $key === 'none') {
        return 'Sans réservation';
    }
    if ($key === 'aller-simple') {
        return 'Aller simple';
    }
    if (!isset(RI_RADAH_TRANSPORT[$key])) {
        return 'Trajet non renseigné';
    }
    [$departure, $trip, $amount] = RI_RADAH_TRANSPORT[$key];
    return $departure . ' · ' . $trip . ' · ' . number_format($amount, 0, ',', ' ') . ' FCFA';
}

function ri_rsvp_ready(PDO $db): bool
{
    try {
        $db->query('SELECT attendance FROM event_rsvps LIMIT 0');
        return true;
    } catch (PDOException $error) {
        if (in_array($error->getCode(), ['42S02', '42S22'], true)) {
            return false;
        }
        throw $error;
    }
}

function ri_rsvp_contact(string $contact): string
{
    if (filter_var($contact, FILTER_VALIDATE_EMAIL)) {
        return strtolower($contact);
    }

    $number = preg_replace('/[ .()-]+/', '', $contact);
    if (str_starts_with($number, '00')) {
        $number = '+' . substr($number, 2);
    }
    if (!preg_match('/\A\+?[0-9]{7,15}\z/', $number)) {
        throw new DomainException('Indique un numéro de téléphone ou une adresse e-mail valide.');
    }
    return $number;
}

function ri_rsvp_text(string $field, int $limit, string $error): string
{
    $value = trim(preg_replace('/\p{Z}+/u', ' ', ri_field($field)));
    if ($value === '' || mb_strlen($value) > $limit || preg_match('/\p{C}/u', $value)) {
        throw new DomainException($error);
    }
    return $value;
}

function ri_rsvp_register(PDO $db, int $eventId, bool $transportReady): void
{
    $last = ri_rsvp_text('last_name', 80, 'Indique ton nom (80 caractères maximum).');
    $first = ri_rsvp_text('first_name', 80, 'Indique ton prénom (80 caractères maximum).');
    $contact = ri_rsvp_contact(ri_rsvp_text('contact', 150, 'Indique un contact valide.'));
    $residence = ri_rsvp_text('residence', 120, 'Indique ton lieu de résidence (120 caractères maximum).');
    $attendance = ri_field('attendance');
    if (!in_array($attendance, ['confirmed', 'tentative'], true)) {
        throw new DomainException('Choisis si ta présence est confirmée ou encore incertaine.');
    }
    $key = hash('sha256', mb_strtolower($last) . "\0" . mb_strtolower($first) . "\0" . $contact);

    $parameters = [$eventId, $last, $first, $contact, $residence, $attendance, $key];
    $updateParameters = [$attendance, 'confirmed', 'confirmed'];
    $transportColumn = $transportValue = $transportUpdate = '';
    if ($transportReady) {
        $choice = ri_field('transport');
        if (!in_array($choice, ['yes', 'no'], true)) {
            throw new DomainException('Indique si tu souhaites réserver le transport.');
        }
        $option = $choice === 'yes' ? ri_field('transport_option') : 'none';
        if ($choice === 'yes' && !isset(RI_RADAH_TRANSPORT[$option])) {
            throw new DomainException('Choisis ton point de départ ou le retour simple.');
        }
        $transportColumn = ', transport_option';
        $transportValue = ', ?';
        // Un nouveau trajet payant doit revenir dans le suivi, même si l’inscrit a déjà été contacté.
        $transportUpdate = ', contacted_at = IF(transport_option IS NULL AND ? <> ?, NULL, contacted_at),'
                           . ' transport_option = COALESCE(transport_option, ?)';
        $parameters[] = $option;
        array_push($updateParameters, $option, 'none', $option);
    }

    $query = $db->prepare(
        'INSERT INTO event_rsvps (post_id, last_name, first_name, contact, residence, attendance, registration_key, registered_at'
        . $transportColumn . ')
         VALUES (?, ?, ?, ?, ?, ?, ?, UTC_TIMESTAMP()' . $transportValue . ')
         ON DUPLICATE KEY UPDATE attendance = IF(? = ?, ?, attendance)' . $transportUpdate
    );
    $query->execute([...$parameters, ...$updateParameters]);
}

function ri_rsvp_attendance_label(string $status): string
{
    return $status === 'confirmed' ? 'Confirmé à 100 %' : 'Hésitant';
}
