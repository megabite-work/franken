<?php

namespace App\Controller\Web;

use App\Controller\AbstractController;
use App\Entity\Staff;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DefaultController extends AbstractController
{
    #[Route('/', name: 'home', methods: ['GET'])]
    public function index(): Response
    {
        /** @var Staff $user */
        $user = $this->getUser();
        if ($user && $this->isGranted('ROLE_ADMIN')) {
            return $this->render('admin/dashboard/index.html.twig');
        }

        return $this->redirectToRoute('moderator_moderation_list', ['id' => $user->getId()]);
    }
}
