<?php
namespace Project7;

class Guess {
    private $guessPin;
    private $guessColor;

    public function __construct($guessPin, $guessColor) {
        $this->guessPin = $guessPin;
        $this->guessColor = $guessColor;
    }

    public function getPin() {
        return $this->guessPin;
    }

    public function getColor() {
        return $this->guessColor;
    }
}