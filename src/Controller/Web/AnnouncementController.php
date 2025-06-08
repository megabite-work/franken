<?php

declare(strict_types=1);

namespace App\Controller\Web;

use App\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: "/announcements", format: 'html', name: 'announcements_')]
class AnnouncementController extends AbstractController
{
    #[Route(path: "", methods: ["GET"], name: 'list')]
    public function viewList(): Response
    {
        return $this->render('admin/announcement/list.html.twig');
    }

    #[Route(path: "/real-estates", methods: ["GET"], name: 'real_estates')]
    public function viewRealEstatesList(): Response
    {
        return $this->render('admin/announcement/real-estates.html.twig');
    }
}
