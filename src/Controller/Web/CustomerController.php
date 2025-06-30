<?php

namespace App\Controller\Web;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/customers', name: 'customer_')]
class CustomerController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(): Response
    {
        return $this->render('admin/customer/list.html.twig');
    }

    #[Route('/{id}/real-estates', name: 'real_estate_list', methods: ['GET'])]
    public function realEstateList(int $id): Response
    {
        return $this->render('admin/customer/real-estate/list.html.twig', [
            'id' => $id,
        ]);
    }

    #[Route('/{id}/ad-posting', name: 'ad_posting_list', methods: ['GET'])]
    public function adPostingList(int $id): Response
    {
        return $this->render('admin/customer/ad-posting/list.html.twig', [
            'id' => $id,
        ]);
    }

    #[Route('/{id}/view-ad', name: 'view_ad_list', methods: ['GET'])]
    public function viewAdList(int $id): Response
    {
        return $this->render('admin/customer/view-ad/list.html.twig', [
            'id' => $id,
        ]);
    }

    #[Route('/{id}/services', name: 'services_list', methods: ['GET'])]
    public function servicesList(int $id): Response
    {
        return $this->render('admin/customer/service/list.html.twig', [
            'id' => $id,
        ]);
    }

    #[Route('/{id}/transactions', name: 'transactions_list', methods: ['GET'])]
    public function transactionsList(int $id): Response
    {
        return $this->render('admin/customer/transaction/list.html.twig', [
            'id' => $id,
        ]);
    }
}
