<?php

declare(strict_types=1);

namespace App\Manager;

use App\Dto\CurrencyRate\CurrencyRateDto;
use App\Dto\Response\ListResponse;
use App\Entity\CurrencyRate;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class CurrencyRateManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private HttpClientInterface $httpClient,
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
        $response = $this->httpClient->request('GET', 'https://cbu.uz/ru/arkhiv-kursov-valyut/json/');
        $rates = $response->toArray();
        
        \array_map(function ($item) {
            if (
                in_array($item['Ccy'], CurrencyRate::CURRENCY_TYPES)
                && !empty($item['Rate'])
                && !empty($item['Date'])
            ) {
                $this->create($item);
            }
        }, $rates);

        $this->em->flush();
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
}
