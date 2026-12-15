<?php

return [
    // false : toutes les fonctionnalités restent ouvertes (phase de test).
    // true : l'accès dépend des packs achetés (les admins ont tout).
    'gating' => env('DZ_GATING', false),
];
