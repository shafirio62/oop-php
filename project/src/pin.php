<?php

namespace Project7;

class Pin
{
    public string $pin;
    public string $color;

    public function __construct(string $pin, string $color)
    {
        $this->pin = $pin;
        $this->color = $color;
    }

    public function getPin() {
        return $this->pin;
    }

    public function getColor() {
        return $this->color;
    }
}
