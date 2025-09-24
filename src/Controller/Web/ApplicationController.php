<?php

namespace App\Controller\Web;

use App\Action\ServiceRequest\GetAllServiceRequestsAction;
use App\Action\Suggestion\GetAllSuggestionsAction;
use App\Dto\ServiceRequest\ServiceRequestQueryDto;
use App\Dto\Suggestion\SuggestionQueryDto;
use App\Entity\ServiceRequestItem;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route(path: '/applications', name: 'application_')]
class ApplicationController extends AbstractController
{
    #[Route('/additional-service', name: 'additional_service_list', methods: ['GET'])]
    public function additionalServiceList(
        #[MapQueryString] ServiceRequestQueryDto $dto,
        GetAllServiceRequestsAction $action
    ): Response {
        $list = $action($dto);
        $requests = $list->data;
        $count = count($requests);
        $processed = 0;
        $completed = 0;
        $cancelled = 0;
        $total = 0;

        foreach ($requests as $request) {
            $total += count($request->items);

            foreach ($request->items as $item) {
                if ($item->status === ServiceRequestItem::STATUS_IN_PROGRESS) {
                    $processed++;
                } elseif ($item->status === ServiceRequestItem::STATUS_COMPLETED) {
                    $completed++;
                } elseif ($item->status === ServiceRequestItem::STATUS_CANCELLED) {
                    $cancelled++;
                }
            }
        }
        return $this->render('admin/application/additional-service-list.html.twig', [
            'requests' => $list->data,
            'count' => $count,
            'processed' => $processed,
            'completed' => $completed,
            'cancelled' => $cancelled,
            'total' => $total,
            'pagination' => $list->pagination
        ]);
    }

    #[Route('/feedback', name: 'feedback_list', methods: ['GET'])]
    public function feedbackList(#[MapQueryString] SuggestionQueryDto $dto, GetAllSuggestionsAction $action): Response
    {
        $list = $action($dto);

        return $this->render('admin/application/feedback-list.html.twig', [
            'suggestions' => $list->data,
            'pagination' => $list->pagination
        ]);
    }
}
