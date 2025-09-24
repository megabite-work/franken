<?php

namespace App\Controller\Web;

use App\Action\Message\GetAllMessagesAction;
use App\Action\Message\GetMessageByIdAction;
use App\Dto\Message\MessageQueryDto;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route(path: '/messages', name: 'message_')]
class MessageController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(#[MapQueryString] MessageQueryDto $dto, GetAllMessagesAction $action): Response
    {
        $list = $action($dto);

        return $this->render('admin/message/list.html.twig', [
            'messages' => $list->data,
            'pagination' => $list->pagination,
        ]);
    }

    #[Route('/create', name: 'create', methods: ['GET'])]
    public function create(): Response
    {
        return $this->render('admin/message/create.html.twig');
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET'])]
    public function edit(int $id, GetMessageByIdAction $action): Response
    {
        return $this->render('admin/message/edit.html.twig', [
            'id' => $id,
            'message' => $action($id),
        ]);
    }
}
