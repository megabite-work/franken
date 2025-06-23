<?php

namespace App\Controller\Web;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/tariffs', name: 'tariff_')]
class TariffController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(): Response
    {
        return $this->redirectToRoute('tariff_monthly_package');
    }

    #[Route('/monthly-package', name: 'monthly_package', methods: ['GET'])]
    public function monthlyPackage(): Response
    {
        return $this->render('admin/tariff/monthly_package.html.twig');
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
