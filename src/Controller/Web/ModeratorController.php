<?php

namespace App\Controller\Web;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: "/moderators", name: 'moderator_')]
class ModeratorController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(): Response
    {
        return $this->render('admin/moderator/list.html.twig');
    }

    #[Route('/{id}', name: 'view', methods: ['GET'])]
    public function view(int $id): Response
    {
        return $this->render('admin/moderator/view.html.twig', [
            'id' => $id,
        ]);
    }

    #[Route('/{id}/announcements/{announcementId}', name: 'detail', methods: ['GET'])]
    public function detail(int $id, int $announcementId): Response
    {
        return $this->render('admin/moderator/announcement-detail.html.twig', [
            'id' => $id,
            'announcementId' => $announcementId,
        ]);
    }
}
