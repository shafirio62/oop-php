<?php

namespace Project7;

class PinList
{
    private $pins = [];
    #private array $pinList = [];

    public function addPin($pin) {
        foreach ($this->pins as $existingPin) {
            if ($existingPin->getPin() === $pin->getPin()) {
                return false;
            }
        }
        $this->pins[] = $pin;
        return true;
    }

    public function getPins() {
        return $this->pins;
    }

}


