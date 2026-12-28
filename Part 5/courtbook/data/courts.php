<?php
/*
 * CourtBook - DFP40443 Practical Work 1
 * File: data/courts.php
 * Description: Test court data in a plain array; no database is used.
 */
declare(strict_types=1);

// Court data is kept in a plain array: no database is used in PW1.
return [
    1 => ['name' => 'Gelanggang Badminton A', 'type' => 'Badminton', 'ratePerHour' => 15.00],
    2 => ['name' => 'Gelanggang Badminton B', 'type' => 'Badminton', 'ratePerHour' => 15.00],
    3 => ['name' => 'Gelanggang Futsal', 'type' => 'Futsal', 'ratePerHour' => 40.00],
    4 => ['name' => 'Gelanggang Sepak Takraw', 'type' => 'Sepak Takraw', 'ratePerHour' => 20.00],
];
