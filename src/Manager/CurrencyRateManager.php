<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\CurrencyRate\CurrencyRateDto;
use App\Dto\Response\ListResponse;
use App\Entity\CurrencyRate;
use App\Entity\RealEstateAnnouncement;
use App\Entity\UserCarAnnouncement;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class CurrencyRateManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private HttpClientInterface $httpClient,
        private LoggerInterface $currencyLogger,
    ) {}

    public function list(): ListResponse
    {
        $data = $this->em->getRepository(CurrencyRate::class)->findAll();

        \array_walk_recursive($data, function (&$entity) {
            $entity = CurrencyRateDto::fromEntity($entity);
        });

        return new ListResponse($data);
    }

    public function fetchAndUpsert(): void
    {
        $this->currencyLogger->info('Fetching currency rates from CBU API');
        $response = $this->httpClient->request('GET', 'https://cbu.uz/ru/arkhiv-kursov-valyut/json/');
        $rates = $response->toArray();

        \array_map(function ($item) {
            if (
                in_array(strtolower($item['Ccy']), CurrencyRate::CURRENCY_TYPES)
                && !empty($item['Rate'])
                && !empty($item['Date'])
            ) {
                $this->create($item);
                $this->currencyLogger->info(sprintf(
                    'Currency rate upserted: %s - %s (%s)',
                    $item['Ccy'],
                    $item['Rate'],
                    $item['Date']
                ));
            }
        }, $rates);

        $this->em->flush();
        $this->currencyLogger->info("Currency rates updated successfully");
    }

    private function create(array $item)
    {
        $entity = $this->em
            ->getRepository(CurrencyRate::class)
            ->findOneBy(['code' => strtolower($item['Ccy'])])
            ?? new CurrencyRate();
        $entity->setRate(floatval($item['Rate']))
            ->setCode(strtolower($item['Ccy']))
            ->setDate($item['Date'])
            ->setTitle(
                [
                    'uz' => $item['CcyNm_UZ'] ?? '',
                    'ru' => $item['CcyNm_RU'] ?? '',
                    'uzc' => $item['CcyNm_UZC'] ?? '',
                ]
            );
        $this->em->persist($entity);
        $this->updateAnnouncementPrices($entity->getRate());
    }

    public function convertAnnouncementPrice(array $price, string $currency = CurrencyRate::USD): array
    {
        $currencyRate = $this->em->getRepository(CurrencyRate::class)->findOneBy(['code' => $currency]);

        if ($currencyRate === null) {
            $this->fetchAndUpsert();
            $currencyRate = $this->em->getRepository(CurrencyRate::class)->findOneBy(['code' => $currency]);
        }

        if ($currency === CurrencyRate::UZS) {
            $price[CurrencyRate::USD] = round($price[CurrencyRate::UZS] / $currencyRate->getRate(), 2);
        } elseif ($currency === CurrencyRate::USD) {
            $price[CurrencyRate::UZS] = round($price[CurrencyRate::USD] * $currencyRate->getRate(), 2);
        }

        return $price;
    }

    private function updateAnnouncementPrices(float $rate)
    {
        $realEstateAnnouncements = $this->em
            ->getRepository(RealEstateAnnouncement::class)
            ->findBy(['status' => RealEstateAnnouncement::STATUS_ACTIVE]);
        $usercarAnnouncements = $this->em
            ->getRepository(UserCarAnnouncement::class)
            ->findBy(['status' => UserCarAnnouncement::STATUS_ACTIVE]);
        $announcements = array_merge($realEstateAnnouncements, $usercarAnnouncements);

        foreach ($announcements as $announcement) {
            $price = $announcement->getPrice();
            if ($price !== null) {
                if ($announcement->getCurrency() === CurrencyRate::UZS) {
                    $price[CurrencyRate::USD] = round($price[CurrencyRate::UZS] / $rate, 2);
                } elseif ($announcement->getCurrency() === CurrencyRate::USD) {
                    $price[CurrencyRate::UZS] = round($price[CurrencyRate::USD] * $rate, 2);
                }

                $announcement->setPrice($price);
            }
        }
    }
}
