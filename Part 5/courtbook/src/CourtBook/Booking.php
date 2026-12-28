<?php
/*
 * CourtBook - DFP40443 Practical Work 1
 * File: src/CourtBook/Booking.php
 * Description: Booking validation and fee calculation.
 */

namespace CourtBook;

class Booking
{
    // Check the booking form. Returns the errors and the values to show again.
    public static function validate($input, $courts)
    {
        $errors = [];

        $courtId = filter_input(INPUT_POST, 'courtId', FILTER_VALIDATE_INT);
        if ($courtId === false || $courtId === null || $courts->find($courtId) === null) {
            $errors[] = 'Pilih gelanggang yang sah.';
        }

        $date = trim((string) filter_input(INPUT_POST, 'date'));
        $startTime = (string) filter_input(INPUT_POST, 'startTime');
        $hours = filter_input(INPUT_POST, 'hours', FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 8],
        ]);

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || strtotime($date) === false) {
            $errors[] = 'Masukkan tarikh yang sah (YYYY-MM-DD).';
        } elseif ($date < date('Y-m-d')) {
            $errors[] = 'Tarikh tempahan tidak boleh pada masa lalu.';
        }

        if ($startTime < '08:00' || $startTime > '22:00') {
            $errors[] = 'Masa mula mesti antara 08:00 hingga 22:00 (setiap jam penuh).';
        }

        if ($hours === false || $hours === null) {
            $errors[] = 'Bilangan jam mesti nombor bulat dari 1 hingga 8.';
        } elseif ((int) substr($startTime, 0, 2) + $hours > 23) {
            $errors[] = 'Tempahan melebihi waktu operasi (tamat 23:00).';
        }

        return [
            'errors' => $errors,
            'values' => [
                'courtId' => $courtId === false || $courtId === null ? 0 : $courtId,
                'date' => $date,
                'startTime' => $startTime,
                'hours' => $hours === false || $hours === null ? 0 : $hours,
            ],
        ];
    }

    // Fee = rate per hour x number of hours.
    public static function fee($court, $hours)
    {
        return $court['ratePerHour'] * $hours;
    }
}
