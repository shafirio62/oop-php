<?php
namespace Project7;

class GuessPin {
    private $pinList;

    public function __construct($pinList) {
        $this->pinList = $pinList;
    }

    public function checkGuess($guess) {
        foreach ($this->pinList->getPins() as $pin) {
            if ($pin->getPin() === $guess->getPin() && $pin->getColor() === $guess->getColor()) {
                return true; 
            }
        }
        return false; 
    }
}
