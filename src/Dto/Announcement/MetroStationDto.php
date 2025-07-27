<?php

declare(strict_types=1);

namespace App\Dto\Announcement;

use OpenApi\Attributes as OA;

final readonly class MetroStationDto
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 1)]
        public ?int $key = null,
        #[OA\Property(type: 'object', example: ['uz' => 'Beruniy', 'uzc' => 'Беруний'])]
        public ?array $title = null,
    ) {}

    public static function fromArray(?string $search = null): array
    {
        $search = mb_strtolower(trim($search ?? ''));

        return \array_map(
            static fn(array $item) => new self(
                key: $item['key'],
                title: $item['title']
            ),
            array_values(
                array_filter(
                    self::getMetroStations(),
                    fn($item) => str_contains(mb_strtolower($item['title']['uz']), $search) || str_contains(mb_strtolower($item['title']['uzc']), $search)
                )
            )
        );
    }

    private static function getMetroStations(): array
    {
        return [
            ['key' => 1, 'title' => ['uz' => 'Buyuk Ipak yo‘li', 'uzc' => 'Буюк Ипак йўли']],
            ['key' => 2, 'title' => ['uz' => 'Pushkin', 'uzc' => 'Пушкин']],
            ['key' => 3, 'title' => ['uz' => 'Hamkey Olimjon', 'uzc' => 'Ҳамид Олимжон']],
            ['key' => 4, 'title' => ['uz' => 'Amir Temur xiyoboni', 'uzc' => 'Амир Темур хиёбони']],
            ['key' => 5, 'title' => ['uz' => 'Mustaqillik maydoni', 'uzc' => 'Мустақиллик майдони']],
            ['key' => 6, 'title' => ['uz' => 'Paxtakor', 'uzc' => 'Пахтакор']],
            ['key' => 7, 'title' => ['uz' => 'Xalqlar do‘stligi', 'uzc' => 'Халқлар дўстлиги']],
            ['key' => 8, 'title' => ['uz' => 'Milliy bog‘', 'uzc' => 'Миллий боғ']],
            ['key' => 9, 'title' => ['uz' => 'Novza', 'uzc' => 'Новза']],
            ['key' => 10, 'title' => ['uz' => 'Mirzo Ulug‘bek', 'uzc' => 'Мирзо Улуғбек']],
            ['key' => 11, 'title' => ['uz' => 'Chilonzor', 'uzc' => 'Чилонзор']],
            ['key' => 11, 'title' => ['uz' => 'Olmazor', 'uzc' => 'Олмазор']],
            ['key' => 12, 'title' => ['uz' => 'Choshtepa', 'uzc' => 'Чоштепа']],
            ['key' => 13, 'title' => ['uz' => "O'zgarish", 'uzc' => 'Узгариш']],
            ['key' => 13, 'title' => ['uz' => 'Sergeli', 'uzc' => 'Сергели']],
            ['key' => 14, 'title' => ['uz' => 'Yangihayot', 'uzc' => 'Янгихаёт']],
            ['key' => 15, 'title' => ['uz' => 'Qipchoq', 'uzc' => 'Қипчоқ']],
            ['key' => 16, 'title' => ['uz' => 'Turon', 'uzc' => 'Турон']],
            ['key' => 17, 'title' => ['uz' => 'Quruvchilar', 'uzc' => 'Қурувчилар']],
            ['key' => 18, 'title' => ['uz' => 'Xonobod', 'uzc' => 'Хонобод']],
            ['key' => 19, 'title' => ['uz' => 'Tolariq', 'uzc' => 'Толариқ']],
            ['key' => 20, 'title' => ['uz' => 'Qiyot', 'uzc' => 'Қият']],
            ['key' => 21, 'title' => ['uz' => 'Matonat', 'uzc' => 'Матонат']],
            ['key' => 22, 'title' => ['uz' => 'Qo‘ylik', 'uzc' => 'Қўйлиқ']],
            ['key' => 23, 'title' => ['uz' => 'Yangibod', 'uzc' => 'Янгибод']],
            ['key' => 24, 'title' => ['uz' => 'Rohat', 'uzc' => 'Роҳат']],
            ['key' => 25, 'title' => ['uz' => 'Olmos', 'uzc' => 'Олмос']],
            ['key' => 26, 'title' => ['uz' => 'Tuzel', 'uzc' => 'Тузел']],
            ['key' => 27, 'title' => ['uz' => 'Yashnobod', 'uzc' => 'Яшнобод']],
            ['key' => 28, 'title' => ['uz' => 'Texnopark', 'uzc' => 'Технопарк']],
            ['key' => 29, 'title' => ['uz' => 'Do‘stlik 2', 'uzc' => 'Дўстлик 2']],
            ['key' => 30, 'title' => ['uz' => 'Mashinasozlar', 'uzc' => 'Машинасозлар']],
            ['key' => 32, 'title' => ['uz' => 'Toshkent', 'uzc' => 'Тошкент']],
            ['key' => 33, 'title' => ['uz' => 'Oybek', 'uzc' => 'Ойбек']],
            ['key' => 34, 'title' => ['uz' => 'Kosmonavtlar', 'uzc' => 'Космонавтлар']],
            ['key' => 35, 'title' => ['uz' => "O'zbekiston", 'uzc' => 'Узбекистон']],
            ['key' => 36, 'title' => ['uz' => 'Alisher Navoiy', 'uzc' => 'Алишер Навоий']],
            ['key' => 37, 'title' => ['uz' => 'G‘afur G‘ulom', 'uzc' => 'Ғафур Ғулом']],
            ['key' => 38, 'title' => ['uz' => 'Chorsu', 'uzc' => 'Чорсу']],
            ['key' => 39, 'title' => ['uz' => 'Tinchlik', 'uzc' => 'Тинчлик']],
            ['key' => 40, 'title' => ['uz' => 'Beruniy', 'uzc' => 'Беруний']],
            ['key' => 41, 'title' => ['uz' => "Ming O'rik", 'uzc' => 'Минг Урик']],
            ['key' => 42, 'title' => ['uz' => 'Yunus Rajabiy', 'uzc' => 'Юнус Ражабий']],
            ['key' => 43, 'title' => ['uz' => 'Abdulla Qodiriy', 'uzc' => 'Абдулла Қодирий']],
            ['key' => 44, 'title' => ['uz' => 'Minor', 'uzc' => 'Минор']],
            ['key' => 45, 'title' => ['uz' => 'Bodomzor', 'uzc' => 'Бодомзор']],
            ['key' => 46, 'title' => ['uz' => 'Shahriston', 'uzc' => 'Шаҳристон']],
            ['key' => 47, 'title' => ['uz' => 'Yunusobod', 'uzc' => 'Юнусобод']],
            ['key' => 48, 'title' => ['uz' => 'Turkiston', 'uzc' => 'Туркистон']],
        ];
    }
}
