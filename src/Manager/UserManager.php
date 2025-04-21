<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\Auth\RegisterDto;
use App\Dto\Response\ListResponse;
use App\Dto\UserCarAnnouncement\UserQueryDto;
use App\Dto\User\UserDto;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class UserManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $passwordHasher,
    ) {}

    public function list(UserQueryDto $dto): ListResponse
    {
        $paginator = $this->em->getRepository(User::class)->findAllByQuery($dto);
        $data = $paginator->getData();

        \array_walk_recursive($data, function (&$entity) {
            $entity = UserDto::fromEntity($entity);
        });

        return new ListResponse($data, $paginator->getPagination());
    }

    public function show(int $id): UserDto
    {
        return UserDto::fromEntity(
            $this->em->getRepository(User::class)->findById($id)
        );
    }

    public function me(int $id): UserDto
    {
        return UserDto::forMe(
            $this->em->getRepository(User::class)->findById($id)
        );
    }

    public function createAdministrativePersonal(RegisterDto $dto): void
    {
        $user = (new User())
            ->setPhone($dto->phone)
            ->setUsername($dto->username)
            ->setLang($dto->lang)
            ->setRole($dto->role);
        $user->setPassword($this->passwordHasher->hashPassword($user, $dto->password));
        $this->em->persist($user);
        $this->em->flush();
    }
}
