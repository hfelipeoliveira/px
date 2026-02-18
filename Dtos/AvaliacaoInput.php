<?php

namespace Dtos;

readonly class AvaliacaoInput
{
    public function __construct(
        public string $operation_id,
        public string $origin,
        public string $destiny,
        public int $total_distance_km,
        public string $cargo_type,
        public float $total_cargo_value,
        public int $traffic_accident_year_history,
        public string $route_weather_forecast,
        public bool $has_insurance
    )
    {

    }
}