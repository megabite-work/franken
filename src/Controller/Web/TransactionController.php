<?php

namespace App\Controller\Web;

use App\Action\UserTransaction\GetAllUserTransactionsAction;
use App\Dto\UserTransaction\UserTransactionQueryDto;
use App\Entity\UserTransaction;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/transactions', name: 'transaction_')]
class TransactionController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(#[MapQueryString] UserTransactionQueryDto $dto, GetAllUserTransactionsAction $action): Response
    {
        $list = $action($dto);
        $transactions = $list->data;
        $input = 0;
        $output = 0;
        $count = count($transactions);

        /** @var UserTransaction $transaction */
        foreach ($transactions as $transaction) {
            if ($transaction->getType() === UserTransaction::INPUT) {
                $input += $transaction->getAmount();
            } else {
                $output += $transaction->getAmount();
            }
        }

        return $this->render('admin/transaction/list.html.twig', [
            'transactions' => $transactions,
            'input' => $input,
            'output' => $output,
            'count' => $count,
            'pagination' => $list->pagination
        ]);
    }
}
