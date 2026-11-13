<?php

declare(strict_types=1);

namespace App\Model\Enum;

/**
 * Rôles possibles d'un utilisateur (colonne ENUM user.role).
 * La valeur de chaque cas correspond exactement à la valeur stockée en base.
 */
enum Role: string
{
    case Utilisateur = 'Utilisateur';
    case Gerant = 'Gérant';
    case Cybersecurite = 'Cybersécurité';
    case ConsultantJuridique = 'Consultant Juridique';
    case ResponsableProduit = 'Responsable Produit';
    case ResponsableExperimentation = 'Responsable Expérimentation';
    case ResponsableTechnique = 'Responsable Technique';

    public function label(): string
    {
        return $this->value;
    }

    /** Le gérant peut modérer : modifier/supprimer les posts et commentaires des autres. */
    public function canModerate(): bool
    {
        return $this === self::Gerant;
    }
}
