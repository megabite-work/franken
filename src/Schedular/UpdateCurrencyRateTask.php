<?php

declare(strict_types=1);

namespace App\Schedular;

use App\Entity\CurrencyRate;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Scheduler\Attribute\AsCronTask;
use Symfony\Contracts\HttpClient\HttpClientInterface;

#[AsCronTask(expression: '0 1 * * *', timezone: 'Asia/Tashkent')]
final class UpdateCurrencyRateTask
{
    public function __construct(
        private HttpClientInterface $httpClient,
        private EntityManagerInterface $em
    ) {}

    public function __invoke()
    {
        $response = $this->httpClient->request('GET', 'https://cbu.uz/ru/arkhiv-kursov-valyut/json/');
        $rates = $response->toArray();
        $repo = $this->em->getRepository(CurrencyRate::class);
        array_map(function ($item) use ($repo) {
            if (
                in_array($item['Ccy'], ['USD'])
                && !empty($item['Rate'])
                && !empty($item['Date'])
            ) {
                $entity = $repo->findOneBy(['code' => $item['Ccy']]) ?? new CurrencyRate();
                $entity->setRate(floatval($item['Rate']))
                    ->setCode(strtolower($item['Ccy']))
                    ->setDate($item['Date'])
                    ->setTitle(
                        [
                            'uz' => $item['CcyNm_UZ'] ?? '',
                            'ru' => $item['CcyNm_RU'] ?? '',
                            'en' => $item['CcyNm_EN'] ?? '',
                        ]
                    );
                $this->em->persist($entity);
            }
        }, $rates);

        $this->em->flush();
    }
}
