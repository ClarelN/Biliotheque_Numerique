<?php

namespace App\Entrepot;

final readonly class Rapport
{
    public function __construct(
        public int $lignesDepots,
        public int $lignesConsultations,
        public float $dureeMs,
    ) {}
}
