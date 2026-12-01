<?php

namespace Cotiga\SpamGuard\Support;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

/**
 * Délai minimal de remplissage : le formulaire porte l'heure de son affichage, chiffrée
 * (infalsifiable) ; un envoi plus rapide que `spam-guard.min_fill_seconds` est un robot.
 *
 * Posé par la vue `spam-guard::chrono` (à côté du honeypot), uniquement dans les
 * formulaires remplis à la main : JAMAIS connexion, inscription ni mot de passe oublié,
 * que le navigateur préremplit et qu'on valide aussitôt.
 *
 * Un formulaire sans le champ n'est pas contrôlé (vue pas encore équipée, appel API).
 */
class FormTimer
{
    public const CHAMP = '_sg_t';

    public static function valeur(): string
    {
        return Crypt::encryptString((string) microtime(true));
    }

    /**
     * Durée de remplissage en secondes quand elle est trop courte ou falsifiée (0),
     * null quand l'envoi est acceptable ou que le formulaire n'est pas équipé.
     */
    public static function tropRapide(?string $jeton): ?float
    {
        if ($jeton === null || $jeton === '') {
            return null;
        }

        try {
            $duree = microtime(true) - (float) Crypt::decryptString($jeton);
        } catch (DecryptException) {
            return 0.0;
        }

        return $duree < (float) config('spam-guard.min_fill_seconds', 3) ? max(0.0, $duree) : null;
    }
}
