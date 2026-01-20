<?php

namespace Coinflip;

class Coinflip
{
    /**
     * Performs multiple coin flips and returns an array of boolean results.
     *
     * @param int $times Number of times to flip
     * @return array<int, bool> Array of boolean results
     */
    public function flip(int $times): array
    {
        $results = [];
        for ($i = 0; $i < $times; $i++) {
            $results[] = $this->isLucky();
        }
        return $results;
    }

    /**
     * Determines if a flip is "lucky" with 70% probability.
     * Mimics the behavior of Math.random() < 0.7 from the original Node.js implementation.
     *
     * @return bool True with approximately 70% probability, false otherwise
     */
    private function isLucky(): bool
    {
        return (mt_rand() / mt_getrandmax()) < 0.7;
    }
}
