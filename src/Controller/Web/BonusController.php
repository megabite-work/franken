<?php

namespace App\Controller\Web;

use App\Action\Bonus\GetAllBonusesAction;
use App\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route('/bonuses', name: 'bonus_')]
class BonusController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(GetAllBonusesAction $action): Response
    {
        return $this->render('admin/bonus/index.html.twig', [
            'bonuses' => $action()
        ]);
    }
}
