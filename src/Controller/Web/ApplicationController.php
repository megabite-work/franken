<?php

namespace App\Controller\Web;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/applications', name: 'application_')]
class ApplicationController extends AbstractController
{
    #[Route('/additional-service', name: 'additional_service_list', methods: ['GET'])]
    public function additionalServiceList(): Response
    {
        return $this->render('admin/application/additional-service-list.html.twig');
    }

    #[Route('/feedback', name: 'feedback_list', methods: ['GET'])]
    public function feedbackList(): Response
    {
        return $this->render('admin/application/feedback-list.html.twig');
    }
}
