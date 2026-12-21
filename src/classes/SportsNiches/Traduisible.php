<?php

namespace SportsNiches;

trait Traduisible {

    // Choisit la bonne colonne selon la langue.
    // Ex. : en anglais, pour le champ 'nom', on prend la colonne 'nom_en'.
    // Si la traduction est vide (NULL), on garde le français.
    protected function traduire(array $data, string $champ): ?string {
        $colonneTraduite = $champ . '_' . $this->langue; // ex. 'nom_en'

        if ($this->langue !== 'fr' && !empty($data[$colonneTraduite])) {
            return $data[$colonneTraduite];
        }

        return $data[$champ];
    }
}
