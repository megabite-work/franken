<?php

declare(strict_types=1);

namespace App\Security;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

class ApiUserProvider implements UserProviderInterface, PasswordUpgraderInterface
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserRepository $userRepository,
        /** @var \App\Enum\UserRole[] */
        private array $allowedRoles = [],
    ) {
    }

    public function loadUserByIdentifier(string $identifier): UserInterface
    {
        $user = $this->userRepository->loadUserByIdentifier($identifier);
        $this->checkUserRole($identifier, $user);

        return $user;
    }

    public function refreshUser(UserInterface $user): UserInterface
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Invalid user class "%s".', get_class($user)));
        }

        return $user;
    }

    public function supportsClass(string $class): bool
    {
        return User::class === $class || is_subclass_of($class, User::class);
    }

    /**
     * @param User $user
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        $user->setPassword($newHashedPassword);
        $this->em->flush();
    }

    private function checkUserRole(string $identifier, ?User $user): void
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
