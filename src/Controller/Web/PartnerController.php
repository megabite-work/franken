<?php

namespace App\Controller\Web;

use App\Action\Partner\GetAllPartnerServiceRequestItemsAction;
use App\Action\Partner\GetAllPartnersAction;
use App\Action\Partner\GetPartnerByIdAction;
use App\Action\Service\GetAllServiceEntitiesForAdminAction;
use App\Dto\Partner\PartnerQueryDto;
use App\Dto\Partner\PartnerServiceRequestItemQueryDto;
use App\Dto\Service\ServiceQueryDto;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route(path: '/partners', name: 'partner_')]
class PartnerController extends AbstractController
{
    public function __construct(
        public PartnerQueryDto $partner,
        public ServiceQueryDto $service,
    ) {}

    #[Route('', name: 'list', methods: ['GET'])]
    public function list(
        #[MapQueryString] PartnerQueryDto $dto,
        GetAllPartnersAction $action,
        GetAllServiceEntitiesForAdminAction $serviceAction
    ): Response {
        $list = $action($dto);
        $partners = $list->data;
        $count = 0;
        $acceptedCount = 0;
        $rejectedCount = 0;
        $partnerCount = count($partners);
        $summ = 0;
        $commission = 0;

        foreach ($partners as $partner) {
            $count += $partner->count;
            $acceptedCount += $partner->acceptedCount;
            $rejectedCount += $partner->rejectedCount;
            $summ += $partner->sum;
            $commission += $partner->commission;
        }

        return $this->render('admin/partner/list.html.twig', [
            'services' => $serviceAction($this->service)->data,
            'partners' => $partners,
            'count' => $count,
            'acceptedCount' => $acceptedCount,
            'rejectedCount' => $rejectedCount,
            'partnerCount' => $partnerCount,
            'summ' => $summ,
            'commission' => $commission,
            'pagination' => $list->pagination
        ]);
    }

    #[Route('/{id}', name: 'view', methods: ['GET'])]
    public function view(
        int $id,
        GetAllPartnerServiceRequestItemsAction $action,
        #[MapQueryString] PartnerServiceRequestItemQueryDto $dto,
        GetPartnerByIdAction $getPartnerByIdAction
    ): Response {
        $list = $action($id, $dto);
        $partner = $getPartnerByIdAction($id);
        $serviceRequestItems = $list->data;
        $count = count($serviceRequestItems);
        $summ = 0;
        $commission = 0;

        foreach ($serviceRequestItems as $serviceRequestItem) {
            foreach ($serviceRequestItem->items as $item) {
                $summ += $item->price;
                $commission += $item->commission;
            }
        }

        return $this->render('admin/partner/view.html.twig', [
            'partner' => $partner,
            'serviceRequestItems' => $serviceRequestItems,
            'count' => $count,
            'summ' => $summ,
            'commission' => $commission,
            'pagination' => $list->pagination
        ]);
    }
}
