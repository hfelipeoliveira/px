<?php

namespace Dtos;

readonly class AvaliacaoOutput
{
    public function __construct(
        public string $final_risk_score,
        public array $reasons,
        public array $recommendations
    )
    {

    }
}