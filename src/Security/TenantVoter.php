<?php

declare(strict_types=1);

namespace App\Security;

use App\Entity\Alert;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class TenantVoter extends Voter
{
    public const VIEW = 'ALERT_VIEW';
    public const EDIT = 'ALERT_EDIT';
    public const DELETE = 'ALERT_DELETE';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::VIEW, self::EDIT, self::DELETE], true)
            && $subject instanceof Alert;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        if (!$user instanceof User) {
            return false;
        }

        /** @var Alert $alert */
        $alert = $subject;

        if ($user->getTenant()->getId() !== $alert->getTenant()->getId()) {
            return false;
        }

        if (in_array(User::ROLE_SUPERADMIN, $user->getRoles(), true)) {
            return true;
        }

        return match($attribute) {
            self::VIEW => true,
            self::EDIT => in_array(User::ROLE_INSTITUTION, $user->getRoles(), true),
            self::DELETE => in_array(User::ROLE_INSTITUTION, $user->getRoles(), true),
            default => false,
        };
    }
}
