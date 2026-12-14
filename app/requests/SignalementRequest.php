<?php

/**
 * RÈGLES du formulaire de signalement.
 */
class SignalementRequest extends Request
{
    protected function regles(): void
    {
        $this->obligatoire('motif', 'Le motif du signalement est obligatoire.');
        $this->longueurMax('motif', 255);
    }
}