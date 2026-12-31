<?php

declare(strict_types=1);

return [
    'tab' => 'Tier prices',
    'min' => 'Minimum quantity',
    'min_hint' => 'Empty = 1',
    'step' => 'Step',
    'step_hint' => 'Empty = 1, counted from the minimum quantity',
    'max' => 'Maximum quantity',
    'max_hint' => 'Empty = shop default',
    'tiers' => 'Tiers',
    'from_quantity' => 'From quantity',
    'unit_price_gross' => 'Unit price gross (€)',
    'unit_price_net' => 'Unit price net (€)',
    'rules_invalid' => 'Minimum quantity, step and maximum quantity must be at least 1.',
    'max_below_min' => 'The maximum quantity must not be below the minimum quantity.',
    'tiers_duplicate' => 'Each from-quantity may appear only once.',
    'tiers_incomplete' => 'Each tier needs a from-quantity and a unit price.',
    'tiers_price_invalid' => 'Unit prices are amounts from 0 with at most two decimals, e.g. 0.96.',
];
