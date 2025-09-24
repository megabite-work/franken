<?php

namespace App\Controller\Web;

use App\Action\Tariff\GetAllTariffsForAdminAction;
use App\Dto\Tariff\TariffQueryDto;
use App\Entity\Tariff;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route(path: '/tariffs', name: 'tariff_')]
class TariffController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(#[MapQueryString] TariffQueryDto $dto, GetAllTariffsForAdminAction $action): Response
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
}
