<?php
declare(strict_types=1);
namespace RipleysNest\HouseplantDli;
final class Estimator {
    public static function potCompostLitres(float $diameterCm): float {
        $r = max(2.5, $diameterCm / 2.0);
        $h = $diameterCm * 0.9;
        return round((M_PI * $r * $r * $h) / 1000.0, 2);
    }
}
