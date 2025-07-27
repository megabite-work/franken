<?php

declare(strict_types=1);

namespace App\Dto\Announcement;

use OpenApi\Attributes as OA;

final readonly class MarketDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $key = null,
        #[OA\Property(type: 'object', example: ['uz' => 'Bozor', 'uzc' => 'Бозор'])]
        public ?array $title = null,
    ) {}

    public static function farmerMarkets(?string $search = null): array
    {
        $search = mb_strtolower(trim($search ?? ''));

        return \array_map(
            static fn(array $item) => new self(
                key: $item['key'],
                title: $item['title']
            ),
            array_values(
                array_filter(
                    self::getFarmerMarkets(),
                    fn($item) => str_contains(mb_strtolower($item['title']['uz']), $search) || str_contains(mb_strtolower($item['title']['uzc']), $search)
                )
            )
        );
    }

    public static function constructionMarkets(?string $search = null): array
    {
        $search = mb_strtolower(trim($search ?? ''));

        return \array_map(
            static fn(array $item) => new self(
                key: $item['key'],
                title: $item['title']
            ),
            array_values(
                array_filter(
                    self::getConstructionMarkets(),
                    fn($item) => str_contains(mb_strtolower($item['title']['uz']), $search) || str_contains(mb_strtolower($item['title']['uzc']), $search)
                )
            )
        );
    }

    private static function getFarmerMarkets(): array
    {
        return [
            ['key' => 1, 'title' => ['uz' => 'Askiya Dehqon Bozori', 'uzc' => 'Аския Дехқон Бозори']],
            ['key' => 2, 'title' => ['uz' => 'Aviasozlar Dehqon Bozori', 'uzc' => 'Авиасозлар Дехқон Бозори']],
            ['key' => 3, 'title' => ['uz' => 'Ecobozor', 'uzc' => 'Экобозор']],
            ['key' => 4, 'title' => ['uz' => 'Yunusobod Dehqon Bozori', 'uzc' => 'Юнусобод Дехқон Бозори']],
            ['key' => 5, 'title' => ['uz' => 'Sergeli Dehqon Bozori', 'uzc' => 'Сергели Дехқон Бозори']],
            ['key' => 6, 'title' => ['uz' => 'Farhod Dehqon Bozori', 'uzc' => 'Фарҳод Дехқон Бозори']],
            ['key' => 7, 'title' => ['uz' => 'Yashnobod Dehqon Bozori', 'uzc' => 'Яшнобод Дехқон Бозори']],
            ['key' => 8, 'title' => ['uz' => 'Oloy Dehqon Bozori', 'uzc' => 'Олой Дехқон Бозори']],
            ['key' => 9, 'title' => ['uz' => 'Mirobod Dehqon Bozori', 'uzc' => 'Миробод Дехқон Бозори']],
            ['key' => 10, 'title' => ['uz' => 'Parkent Dehqon Bozori', 'uzc' => 'Паркент Дехқон Бозори']],
            ['key' => 11, 'title' => ['uz' => "Qo'yliq Dehqon Bozori", 'uzc' => 'Қўйлик Дехқон Бозори']],
            ['key' => 12, 'title' => ['uz' => 'Abu Saxiy savdo kompleksi', 'uzc' => 'Абу Сахий савдо комплекси']],
            ['key' => 13, 'title' => ['uz' => 'Bek Baraka savdo kompleksi', 'uzc' => 'Бек Барака савдо комплекси']],
        ];
    }

    private static function getConstructionMarkets(): array
    {
        return [
            ['key' => 1, 'title' => ['uz' => "Bekto'pi savdo kompleksi", 'uzc' => 'Бектопи савдо комплекси']],
            ['key' => 2, 'title' => ['uz' => 'Gumbaz qurilish mollari bozori', 'uzc' => 'Гумбаз қурилиш моллари бозори']],
            ['key' => 3, 'title' => ['uz' => "O'rikzor savdo kompleksi", 'uzc' => 'Урикзор савдо комплекси']],
            ['key' => 4, 'title' => ['uz' => "Qo'yliq savdo kompleksi", 'uzc' => 'Қўйлик савдо комплекси']],
            ['key' => 5, 'title' => ['uz' => 'Yangiobod qurilish mollari bozori', 'uzc' => 'Янгиобод қурилиш моллари бозори']],
        ];
    }
}
