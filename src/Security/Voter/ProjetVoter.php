<?php

namespace App\Security\Voter;

use App\Entity\Employe;
use App\Entity\Projet;
use App\Entity\Tache;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * @extends Voter<string, Projet|Tache>
 */
class ProjetVoter extends Voter
{
    public const ACCES_PROJET = 'acces_projet';
    public const ACCES_TACHE = 'acces_tache';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return (self::ACCES_PROJET === $attribute && $subject instanceof Projet)
            || (self::ACCES_TACHE === $attribute && $subject instanceof Tache);
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $employe = $token->getUser();
        $projet = $subject instanceof Tache ? $subject->getProjet() : $subject;

        if (!$employe instanceof Employe || !$projet instanceof Projet) {
            return false;
        }

        return $employe->isAdmin() || $projet->getEmployes()->contains($employe);
    }
}
