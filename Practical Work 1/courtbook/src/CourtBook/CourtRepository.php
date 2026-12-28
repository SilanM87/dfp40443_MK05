<?php
/*
 * CourtBook - DFP40443 Practical Work 1
 * File: src/CourtBook/CourtRepository.php
 * Description: Finds courts by id.
 */

namespace CourtBook;

class CourtRepository
{
    private $courts;

    public function __construct($courts)
    {
        $this->courts = $courts;
    }

    // Return every court.
    public function all()
    {
        return $this->courts;
    }

    // Return one court, or null if the id is unknown.
    public function find($id)
    {
        if (isset($this->courts[$id])) {
            return $this->courts[$id];
        }
        return null;
    }
}
