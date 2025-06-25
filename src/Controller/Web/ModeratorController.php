<?php

namespace App\Controller\Web;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/moderators', name: 'moderator_')]
class ModeratorController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(): Response
    {
        return $this->render('admin/moderator/list.html.twig');
    }

    #[Route('/{id}/ad-posting', name: 'ad_posting_list', methods: ['GET'])]
    public function adPostingList(int $id): Response
    {
        return $this->render('admin/moderator/ad-posting-list.html.twig', [
            'id' => $id,
        ]);
    }

    #[Route('/{id}/services', name: 'service_list', methods: ['GET'])]
    public function serviceList(int $id): Response
    {
        return $this->render('admin/moderator/service-list.html.twig', [
            'id' => $id,
        ]);
    }

    #[Route('/{id}/ad-posting/{announcementId}', name: 'ad_posting_detail', methods: ['GET'])]
    public function adPostingDetail(int $id, int $announcementId): Response
    {
        return $this->render('admin/moderator/ad-posting-detail.html.twig', [
            'id' => $id,
            'announcementId' => $announcementId,
        ]);
    }
}
