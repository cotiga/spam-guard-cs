{{-- Délai minimal de remplissage (voir Cotiga\SpamGuard\Support\FormTimer). Après une
     erreur de validation, on garde l'heure du PREMIER affichage : le visiteur qui coche la
     case oubliée et renvoie aussitôt n'est pas pris pour un robot. --}}
<input type="hidden" name="{{ \Cotiga\SpamGuard\Support\FormTimer::CHAMP }}" value="{{ old(\Cotiga\SpamGuard\Support\FormTimer::CHAMP) ?: \Cotiga\SpamGuard\Support\FormTimer::valeur() }}">
