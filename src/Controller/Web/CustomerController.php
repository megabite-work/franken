<?php

namespace App\Controller\Web;

use App\Action\Announcement\GetAllAnnouncementsByUserAction;
use App\Action\Announcement\GetAnnouncementAccessesByUserAction;
use App\Action\ServiceRequest\GetAllServiceRequestsAction;
use App\Action\UserTransaction\GetAllUserTransactionsAction;
use App\Action\UserTransaction\GetUserTransactionSummaryAction;
use App\Action\User\GetAllUsersAction;
use App\Action\User\GetCustomerByIdAction;
use App\Action\User\GetUsersSummaryAction;
use App\Dto\ServiceRequest\ServiceRequestQueryDto;
use App\Dto\UserTransaction\UserTransactionQueryDto;
use App\Dto\User\UserQueryDto;
use App\Entity\ServiceRequestItem;
use App\Entity\UserTransaction;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route(path: '/customers', name: 'customer_')]
class CustomerController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(
        #[MapQueryString(
            serializationContext: ['groups' => ['admin']],
            validationGroups: ['admin']
        )] UserQueryDto $dto,
        GetAllUsersAction $action,
        GetUsersSummaryAction $summaryAction
    ): Response {
        $list = $action($dto);

        return $this->render('admin/customer/list.html.twig', [
            'customers' => $list->data,
            'pagination' => $list->pagination,
            'summary' => $summaryAction(),
        ]);
    }

    #[Route('/{id}/real-estates', name: 'real_estate_list', methods: ['GET'])]
    public function realEstateList(int $id): Response
    {
        return $this->render('admin/customer/real-estate/list.html.twig', [
            'id' => $id,
        ]);
    }

    #[Route('/{id}/ad-posting', name: 'ad_posting_list', methods: ['GET'])]
    public function adPostingList(int $id, GetAllAnnouncementsByUserAction $action, GetCustomerByIdAction $customerAction): Response
    {
        return $this->render('admin/customer/ad-posting/list.html.twig', [
            'customer' => $customerAction($id),
            'announcements' => $action($id),
        ]);
    }

    #[Route('/{id}/view-ad', name: 'view_ad_list', methods: ['GET'])]
    public function viewAdList(
        int $id,
        GetAnnouncementAccessesByUserAction $action,
        GetCustomerByIdAction $customerAction
    ): Response {
        return $this->render('admin/customer/view-ad/list.html.twig', [
            'customer' => $customerAction($id),
            'accesses' => $action($id),
        ]);
    }

    #[Route('/{id}/services', name: 'services_list', methods: ['GET'])]
    public function servicesList(
        int $id,
        #[MapQueryString] ServiceRequestQueryDto $dto,
        GetAllServiceRequestsAction $action,
        GetCustomerByIdAction $customerAction
    ): Response {
        $dto->userId = $id;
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

        return $this->render('admin/customer/service/list.html.twig', [
            'customer' => $customerAction($id),
            'requests' => $list->data,
            'count' => $count,
            'processed' => $processed,
            'completed' => $completed,
            'cancelled' => $cancelled,
            'total' => $total,
            'pagination' => $list->pagination
        ]);
    }

    #[Route('/{id}/transactions', name: 'transactions_list', methods: ['GET'])]
    public function transactionsList(
        int $id,
        #[MapQueryString] UserTransactionQueryDto $dto,
        GetAllUserTransactionsAction $action,
        GetCustomerByIdAction $customerAction,
        GetUserTransactionSummaryAction $summaryAction
    ): Response {
        $dto->userId = $id;
        $dto->status = UserTransaction::STATUS_SUCCESS;
        $list = $action($dto);
        $summary = $summaryAction($id);

        return $this->render('admin/customer/transaction/list.html.twig', array_merge([
            'customer' => $customerAction($id),
            'transactions' => $list->data,
            'pagination' => $list->pagination,
        ], $summary));
    }
}
