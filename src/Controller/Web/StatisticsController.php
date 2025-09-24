<?php

namespace App\Controller\Web;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route(path: '/statistics', name: 'statistics_')]
class StatisticsController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('admin/statistics/list.html.twig');
    }

    // Group: Ad Post
    #[Route('/ad-post/status', name: 'ad_post_status', methods: ['GET'])]
    public function adPostStatus(): Response
    {
        return $this->render('admin/statistics/ad-post/status.html.twig');
    }

    #[Route('/ad-post/status-by-field', name: 'ad_post_status_by_field', methods: ['GET'])]
    public function adPostStatusByField(): Response
    {
        return $this->render('admin/statistics/ad-post/status-by-field.html.twig');
    }

    #[Route('/ad-post/type-by-field', name: 'ad_post_type_by_field', methods: ['GET'])]
    public function adPostTypeByField(): Response
    {
        return $this->render('admin/statistics/ad-post/type-by-field.html.twig');
    }

    #[Route('/ad-post/graph', name: 'ad_post_graph', methods: ['GET'])]
    public function adPostGraph(): Response
    {
        return $this->render('admin/statistics/ad-post/graph.html.twig');
    }

    #[Route('/ad-post/real-estate', name: 'ad_post_real_estate', methods: ['GET'])]
    public function adPostRealEstate(): Response
    {
        return $this->render('admin/statistics/ad-post/real-estate.html.twig');
    }

    #[Route('/ad-post/transport', name: 'ad_post_transport', methods: ['GET'])]
    public function adPostTransport(): Response
    {
        return $this->render('admin/statistics/ad-post/transport.html.twig');
    }

    // Group: Ad Purchase
    #[Route('/ad-purchase', name: 'ad_purchase', methods: ['GET'])]
    public function adPurchase(): Response
    {
        return $this->render('admin/statistics/ad-purchase.html.twig');
    }

    // Group: Additional services
    #[Route('/services', name: 'services', methods: ['GET'])]
    public function services(): Response
    {
        return $this->render('admin/statistics/additional-services.html.twig');
    }

    // Group: User identification
    #[Route('/user-identification', name: 'user_identification', methods: ['GET'])]
    public function userIdentification(): Response
    {
        return $this->render('admin/statistics/user-identification.html.twig');
    }
}
