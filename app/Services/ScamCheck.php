<?php

namespace App\Services;

// Scam pattern check. A match flags the message for human review only.
// It never auto-bans, auto-blocks, or deletes a message on keywords alone.
class ScamCheck
{
    public const PATTERNS = [
        'wire transfer' => 'wire transfer',
        'western union' => 'Western Union',
        'moneygram' => 'MoneyGram',
        'pay in advance' => 'pay in advance',
        'pay before' => 'pay before delivery',
        'send money first' => 'send money first',
        'gift card' => 'gift card',
        'itunes card' => 'gift card',
        'steam card' => 'gift card',
        'crypto' => 'cryptocurrency payment',
        'bitcoin' => 'cryptocurrency payment',
        'usdt' => 'cryptocurrency payment',
        'send the code' => 'verification code',
        'verification code' => 'verification code',
        'bank account details' => 'bank account details',
        'sort code and account' => 'bank account details',
    ];

    public function check(string $body): array
    {
        $lower = strtolower($body);
        $matched = [];
        foreach (self::PATTERNS as $phrase => $label) {
            if (str_contains($lower, $phrase) && ! in_array($label, $matched, true)) {
                $matched[] = $label;
            }
        }
        return $matched;
    }

    public function isFlagged(string $body): bool
    {
        return $this->check($body) !== [];
    }
}
