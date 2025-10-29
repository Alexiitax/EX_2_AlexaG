<?php

namespace alexagotseva\pc;

abstract class Componente {

    public string $nombre;
    public float $precio;

    abstract public function __toString() : string;

}