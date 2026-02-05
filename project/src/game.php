<?php

namespace Project7;

class Game
{
    private $maxAttempts;
    private $attempts;
    
    public function __construct($maxAttempts = 10) {
        $this->maxAttempts = $maxAttempts;
        $this->attempts = 0;

    }
    
    public function getMaxAttempts() {
        return $this->maxAttempts;
    }
    
    public function getAttempts() {
        return $this->attempts;
    }
   
}
