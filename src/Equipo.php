<?php

class Equipo {

    public string $nombre;
    //Valores nulos hasta que se añaden.
    public $placa = null;
    public $cpu = null;
    public $ram = null;

    public function __construct(string $nombre) {
        $this->nombre = $nombre;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getPlaca() {
        return $this->placa;
    }

    public function setPlaca($placa) {
        $this->placa = $placa;
    }

    public function getCpu() {
        return $this->cpu;
    }

    public function setCpu($cpu) {
        $this->cpu = $cpu;
    }

    public function getRam() {
        return $this->ram;
    }

    public function setRam($ram) {
        $this->ram = $ram;
    }

    function compatibilidad($placa, $cpu, $ram): bool {
    if ($placa === $cpu) {
        return true;
    } else if ($placa === $ram) {
        return true;
    } else if ($cpu === $placa) {
        return true;
    } else if ($cpu === $ram) {
        return true;
    } else if ($ram === $placa) {
        return true;
    } else if ($ram === $cpu) {
        return true;
    } else {
        return false;
    }

    // $esCompatible = compatibilidad('1.0', '1.0'); // este devuelve true
    // echo $esCompatible;

    // $noEsCompatible = compatibilidad('1.1', '1.0'); // este devuelve false
    // echo $noEsCompatible;

    }

    function price($datos) {
        $total = 0;
        if (is_array($datos)) {
            foreach ($datos as $dato) {
                if(is_numeric($dato)) {
                    $total += $dato;
                }
            }
        }
        return $total;
    }

}

?>