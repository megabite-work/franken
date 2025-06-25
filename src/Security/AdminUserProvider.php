<?php

declare(strict_types=1);

namespace App\Security;

use App\Entity\AbstractUser;
use App\Entity\Partner;
use App\Entity\Staff;
use App\Repository\PartnerRepository;
use App\Repository\StaffRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

class AdminUserProvider implements UserProviderInterface, PasswordUpgraderInterface
{
    /**
     * @param \App\Enum\UserRole[] $allowedRoles
     */
    public function __construct(
        private EntityManagerInterface $em,
        private array $allowedRoles = [],
    ) {
    }

    public function loadUserByIdentifier(string $identifier): UserInterface
    {
        $user = null;

        foreach ([Staff::class, Partner::class] as $class) {
            /** @var PartnerRepository|StaffRepository $repo */
            $repo = $this->em->getRepository($class);
            $user = $repo->loadUserByIdentifier($identifier);

            if (null !== $user) {
                break;
            }
        }

        $this->checkUserRole($identifier, $user);

        return $user;
    }

    public function refreshUser(UserInterface $user): UserInterface
    {
        if (!$user instanceof AbstractUser) {
            throw new UnsupportedUserException(sprintf('Invalid user class "%s".', get_class($user)));
        }

        return $user;
    }

    public function supportsClass(string $class): bool
    {
        return AbstractUser::class === $class || is_subclass_of($class, AbstractUser::class);
    }

    /**
     * @param AbstractUser $user
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        $user->setPassword($newHashedPassword);
        $this->em->flush();
    }

    private function checkUserRole(string $identifier, ?AbstractUser $user): void
    {
        if (null === $user) {
            $e = new UserNotFoundException('Invalid credentials.', 404);
            $e->setUserIdentifier($identifier);

            throw $e;
        }

        if ($this->allowedRoles && !\in_array($user->getRole(), $this->allowedRoles, true)) {
            $e = new UserNotFoundException(\sprintf('User with current role "%s" is not allowed to login.', $user->getRole()), 400);
            $e->setUserIdentifier($identifier);

            throw $e;
        }
    }
}
