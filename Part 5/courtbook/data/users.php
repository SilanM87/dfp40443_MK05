<?php
/*
 * CourtBook - DFP40443 Practical Work 1
 * File: data/users.php
 * Description: Demo accounts. Passwords are stored as bcrypt hashes, never as plain text.
 */
declare(strict_types=1);

// Demo accounts. Passwords are stored as bcrypt hashes, never as plain text.
// ali@example.com  -> Password123!
// siti@example.com -> Courtbook456!
return [
    'ali@example.com' => [
        'name' => 'Ali bin Ahmad',
        'passwordHash' => '$2y$12$d6cbfbJXNrVfL9fAvkUBheVJeBQRfKxO1NtvGXzs7uGuQOljzRt92',
    ],
    'siti@example.com' => [
        'name' => 'Siti binti Hassan',
        'passwordHash' => '$2y$12$fu8gfiuxqPCqzHUxj6SiNufDiqbfuQlmsj6z5qpOxpF7RppBYwTIO',
    ],
];
