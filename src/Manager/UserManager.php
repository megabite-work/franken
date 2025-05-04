<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\Auth\RegisterDto;
use App\Dto\Response\ListResponse;
use App\Dto\User\UserDto;
use App\Dto\User\UserQueryDto;
use App\Entity\RealEstate;
use App\Entity\Service;
use App\Entity\User;
use App\Exception\ErrorException;
use App\Manager\UserCarManager;
use App\Manager\UserServiceManager;
use App\Manager\UserTransactionManager;
use App\Service\Hamkor\HamkorResponse;
use App\Service\Hamkor\HamkorService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class UserManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $passwordHasher,
        private HamkorService $hamkorService,
        private UserTransactionManager $userTransactionManager,
        private UserServiceManager $userServiceManager,
        private RealEstateManager $realEstateManager,
        private UserCarManager $userCarManager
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

    public function profile(int $id): UserDto
    {
        return UserDto::forProfile(
            $this->em->getRepository(User::class)->findById($id)
        );
    }

    public function fetch(User $user): array
    {
        $service = $this->em
            ->getRepository(Service::class)
            ->findOneBy(['key' => RealEstate::FETCH_SERVICE_KEY]);
        $identifier = $user->getIdentification()?->getIdentifier();

        if (! $identifier || $user->getBalance() < $service->getPrice()) {
            throw new ErrorException('RealEstate', 'User not identified or not enough balance');
        }

        // $hamkorResponse = $this->hamkorService->getRealEstateAndTransport($user->getIdentification()->getIdentifier());
        $hamkorResponse = $this->getMockData($user->getIdentification()->getId());
        $user->setBalance($user->getBalance() - $service->getPrice());
        $this->userTransactionManager->createAndPersistForService($user, $service->getPrice(), $service->getId());
        $this->userServiceManager->createAndPersist($user, $service);
        if (!isset($user->getBonus()['announcement'])) {
            $bonus = $user->getBonus();
            $bonus['announcement'] = 1;
            $user->setBonus($bonus);
        }

        $realEstates = $this->realEstateManager->upsert($hamkorResponse->realEstates, $user);
        $userCars = $this->userCarManager->upsert($hamkorResponse->userCars, $user);
        $this->em->flush();

        return array_merge($realEstates, $userCars);
    }

    private function getMockData(int $id)
    {
        return match ($id) {
            2 => new HamkorResponse(realEstates: [], userCars: $this->getUserCarData()),
            3 => new HamkorResponse(realEstates: $this->getRealEstateData(), userCars: []),
            default => new HamkorResponse(realEstates: $this->getRealEstateData(), userCars: $this->getUserCarData()),
        };
    }

    private function getRealEstateData(): array
    {
        return [
            [
                "ns10_code" => 10,
                "ns11_code" => 1010,
                "tin" => null,
                "name" => null,
                "obj_code" => "17:15:02:04:03:0043:0001:045",
                "obj_name" => "Квартира",
                "address" => "ул. 1-кичик нохия, дом 1, кв. 45",
                "percentage" => 0,
                "inv_cost" => 54766660,
                "total_area" => 56.93,
                "land_area" => null,
                "land_extra_area" => 0
            ],
            [
                "ns10_code" => 10,
                "ns11_code" => 1010,
                "tin" => "526271964",
                "name" => null,
                "obj_code" => "17:10:04:03:01:0324",
                "obj_name" => "Индивидуальный дом",
                "address" => "Тураобод МСГ, ул.  ТУРАОБОД, дом 55",
                "percentage" => 0,
                "inv_cost" => 103407496,
                "total_area" => 182.08,
                "land_area" => 2040,
                "land_extra_area" => 0
            ]
        ];
    }

    private function getUserCarData(): array
    {
        return [
            [
                "MODEL" => "DAMAS",
                "COLOR" => "OQ",
                "YEAR" => 2023,
                "AUTOTYPE" => 2,
                "KUZOV" => null,
                "MOTOR" => "XWB7T12YDRP815592",
                "SHASSI" => "XWB7T12YDRP815592",
                "GOS_NUMBER" => "01O139DB",
                "REG_DATE" => "29.11.2023",
                "DIVISION" => "Toshkent shari Yunusobod tumani RO' va IOB",
                "OWNER" => "RAXMONOV SOYIBJON",
                "ADRES" => "TOSHKENT SHAHRI, YUNUSOBOD TUMANI, ПАХТАКОР КФЙ ТЎРАОБОД МФЙ "
            ],
            [
                "MODEL" => "COBALT",
                "COLOR" => "JIGARRANG",
                "YEAR" => 2023,
                "AUTOTYPE" => 2,
                "KUZOV" => null,
                "MOTOR" => "XWBJF69VEPA122818",
                "SHASSI" => "-",
                "GOS_NUMBER" => "01S300RA",
                "REG_DATE" => "3-TRO'G (Paxtaobod t)",
                "DIVISION" => "Toshkent shari Yunusobod tumani RO' va IOB",
                "OWNER" => "RAXMONOV SOYIBJON",
                "ADRES" => " TOSHKENT SHAHRI, YUNUSOBOD TUMANI"
            ]
        ];
    }
}
