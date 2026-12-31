<?php

declare(strict_types=1);

return [
    'tab' => 'Staffelpreise',
    'min' => 'Mindestmenge',
    'min_hint' => 'Leer = 1',
    'step' => 'Schrittweite',
    'step_hint' => 'Leer = 1, gezählt ab der Mindestmenge',
    'max' => 'Höchstmenge',
    'max_hint' => 'Leer = Standard des Shops',
    'tiers' => 'Staffel',
    'from_quantity' => 'Ab Menge',
    'unit_price_gross' => 'Stückpreis brutto (€)',
    'unit_price_net' => 'Stückpreis netto (€)',
    'rules_invalid' => 'Mindestmenge, Schrittweite und Höchstmenge müssen mindestens 1 sein.',
    'max_below_min' => 'Die Höchstmenge darf nicht unter der Mindestmenge liegen.',
    'tiers_duplicate' => 'Jede Ab-Menge darf in der Staffel nur einmal vorkommen.',
    'tiers_incomplete' => 'Jede Stufe braucht eine Ab-Menge und einen Stückpreis.',
    'tiers_price_invalid' => 'Stückpreise sind Beträge ab 0 mit höchstens zwei Nachkommastellen, z. B. 0,96.',
];
