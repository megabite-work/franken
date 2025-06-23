<?php

declare(strict_types=1);

namespace App\Dto\UserCar;

final readonly class UserCarYhxbbDto
{
    public function __construct(
        public ?int $vehicleId = null,
        public ?string $texpassportSeria = null,
        public ?string $texpassportNumber = null,
        public ?string $plateNumber = null,
        public ?string $model = null,
        public ?string $color = null,
        public ?string $regDate = null,
        public ?string $division = null,
        public ?int $manufacturingYear = null,
        public ?int $type = null,
        public ?string $bodyNumber = null,
        public ?string $shassiNumber = null,
        public ?string $engineNumber = null,
        public ?int $fuelType = null,
        public ?int $seats = null,
        public ?int $stands = null,
        public ?int $power = null,
        public ?string $dateSchyotSparavka = null,
        public ?string $tuningPermit = null,
        public ?string $tuningGivenDate = null,
        public ?string $tuningIssueDate = null,
        public ?string $owner = null,
        public ?string $prevPinfl = null,
        public ?string $prevOwner = null,
        public ?string $prevOwnerType = null,
        public ?string $prevPlateNumber = null,
        public ?string $prevTexPassportSeria = null,
        public ?string $prevTexPassportNumber = null,
    ) {
    }

    public static function fromArrayItem(?array $item, ?string $owner): ?static
    {
        return $item
            ? new static(
                vehicleId: $item['pVehicleId'] ?? null,
                texpassportSeria: $item['pTexpassportSery'] ?? null,
                texpassportNumber: $item['pTexpassportNumber'] ?? null,
                plateNumber: $item['pPlateNumber'] ?? null,
                model: $item['pModel'] ?? null,
                color: $item['pVehicleColor'] ?? null,
                regDate: $item['pRegistrationDate'] ?? null,
                division: $item['pDivision'] ?? null,
                manufacturingYear: $item['pYear'] ?? null,
                type: $item['pVehicleType'] ?? null,
                bodyNumber: $item['pKuzov'] ?? null,
                shassiNumber: $item['pShassi'] ?? null,
                engineNumber: $item['pMotor'] ?? null,
                fuelType: $item['pFuelType'] ?? null,
                seats: $item['pSeats'] ?? null,
                stands: $item['pStands'] ?? null,
                power: $item['pPower'] ?? null,
                dateSchyotSparavka: $item['pDateSchetSpravka'] ?? null,
                tuningPermit: $item['pTuningPermit'] ?? null,
                tuningGivenDate: $item['pTuningGivenDate'] ?? null,
                tuningIssueDate: $item['pTuningIssueDate'] ?? null,
                owner: $owner,
                prevPinfl: $item['prevPnfl'] ?? null,
                prevOwner: $item['prevOwner'] ?? null,
                prevOwnerType: $item['prevOwnerType'] ?? null,
                prevPlateNumber: $item['prevPlateNumber'] ?? null,
                prevTexPassportSeria: $item['prevTexpasportSery'] ?? null,
                prevTexPassportNumber: $item['prevTexpasportNumber'] ?? null,
            )
            : null;
    }

    public static function fromArray(?array $data, ?string $owner): ?array
    {
        return $data
            ? \array_values(
                \array_filter(
                    \array_map(
                        fn (array $item) => self::fromArrayItem($item, $owner),
                        $data
                    )
                )
            )
            : null;
    }
}
