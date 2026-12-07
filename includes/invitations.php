<?php
declare(strict_types=1);

const RI_INVITATION_PATH = 'inscription-radah';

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

function ri_rsvp_register(PDO $db, int $eventId): void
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

    $query = $db->prepare(
        'INSERT INTO event_rsvps (post_id, last_name, first_name, contact, residence, attendance, registration_key, registered_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, UTC_TIMESTAMP())
         ON DUPLICATE KEY UPDATE attendance = IF(? = ?, ?, attendance)'
    );
    $query->execute([$eventId, $last, $first, $contact, $residence, $attendance, $key, $attendance, 'confirmed', 'confirmed']);
}

function ri_rsvp_attendance_label(string $status): string
{
    return $status === 'confirmed' ? 'Confirmé à 100 %' : 'Hésitant';
}
