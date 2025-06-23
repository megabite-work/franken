<?php

namespace App\DataFixtures;

use App\Entity\Onboarding;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class OnboardingFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        foreach ($this->getOnboardings() as $onboarding) {
            $onboardingEntity = (new Onboarding())
                ->setTitle($onboarding['title'])
                ->setImage($onboarding['image'])
                ->setDescription($onboarding['description'])
                ->setOrder($onboarding['order'])
                ->setIsActive($onboarding['isActive']);
            $manager->persist($onboardingEntity);
        }

        $manager->flush();
    }

    public function getOnboardings(): array
    {
        return [
            [
                'title' => [
                    'uz' => 'Dallollardan charchadingizmi?',
                    'ru' => 'Вы устали от маклеров?',
                    'uzc' => 'Даллоллардан чарчадингизми?',
                ],
                'order' => 1,
                'image' => 'https://via.placeholder.com/150',
                'description' => [
                    'uz' => 'Endilikda mulklarni sotish va sotib olish ularsiz amalga oshirish imkoningiz mavjud',
                    'ru' => 'На данный момент вы можете продавать и покупать участки без проблем',
                    'uzc' => 'Эндиликда мулкларни сотиш ва сотиб олиш уларсиз амалга ошириш имконингиз мавжуд',
                ],
                'isActive' => true,
            ],
            [
                'title' => [
                    'uz' => 'Mulkingizga xizmat ko‘rsatish kerakmi?',
                    'ru' => 'Нуждается ли ваша недвижимость в обслуживании?',
                    'uzc' => 'Мулкингизга хизмат кўрсатиш керакми?',
                ],
                'order' => 2,
                'image' => 'https://via.placeholder.com/150',
                'description' => [
                    'uz' => 'Ishonchli va kafolatlangan xizmatlarimizga masofadan buyurtma bering',
                    'ru' => 'Закажите наши надежные и гарантированные услуги удаленно',
                    'uzc' => 'Ишончли ва кафолатланган хизматларимизга масофадан бўйуртма беринг',
                ],
                'isActive' => true,
            ],
            [
                'title' => [
                    'uz' => 'Ilovamiz imkoniyatlaridan foydalaning',
                    'ru' => 'Используйте возможности, предоставленные нами',
                    'uzc' => 'Иловамиз имкониятларидан фойдаланинг',
                ],
                'order' => 3,
                'image' => 'https://via.placeholder.com/150',
                'description' => [
                    'uz' => "1 ta e'lon joylashtirish va 3 ta e'lon kontaktlarini ko‘rish identifikatsiyadan o‘tgandan keyin mutlaqo bepul",
                    'ru' => 'Размещение 1 объявления и просмотр 3 рекламных контактов совершенно бесплатны после идентификации.',
                    'uzc' => '1 та еълон жойлаштириш ва 3 та еълон контактларини кўрсатиш идентификациядан ўтгандан кейин мутлақо бепул',
                ],
                'isActive' => true,
            ],
        ];
    }
}
