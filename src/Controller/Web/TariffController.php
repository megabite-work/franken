<?php

namespace App\Controller\Web;

use App\Action\Tariff\GetAllTariffsAction;
use App\Dto\Tariff\TariffQueryDto;
use App\Entity\Tariff;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/tariffs', name: 'tariff_')]
class TariffController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(#[MapQueryString] TariffQueryDto $dto, GetAllTariffsAction $action): Response
    {
        $list = $action($dto);
        $type = $dto->types[0] ?? Tariff::TYPE_BASE;
        $template = match ($type) {
            Tariff::TYPE_TOP => 'admin/tariff/boost.html.twig',
            Tariff::TYPE_POST => 'admin/tariff/post_ad.html.twig',
            Tariff::TYPE_VIEW => 'admin/tariff/without_package.html.twig',
            default => 'admin/tariff/monthly_package.html.twig',
        };

        return $this->render($template, [
            'tariffs' => $list->data,
            'pagination' => $list->pagination
        ]);
    }

    #[Route('/monthly-package', name: 'monthly_package', methods: ['GET'])]
    public function monthlyPackage(): Response
    {
        return $this->render('admin/tariff/monthly_package.html.twig',);
    }

    #[Route('/without-package', name: 'without_package', methods: ['GET'])]
    public function withoutPackage(): Response
    {
        return $this->render('admin/tariff/without_package.html.twig');
    }

    #[Route('/post-ad', name: 'post_ad', methods: ['GET'])]
    public function postAd(): Response
    {
        return $this->render('admin/tariff/post_ad.html.twig');
    }

    #[Route('/boost', name: 'boost', methods: ['GET'])]
    public function boost(): Response
    {
        return $this->render('admin/tariff/boost.html.twig');
    }
}
