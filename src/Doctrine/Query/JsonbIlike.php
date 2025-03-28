<?php

namespace App\Doctrine\Query;

use Doctrine\ORM\Query\AST\Functions\FunctionNode;
use Doctrine\ORM\Query\Parser;
use Doctrine\ORM\Query\SqlWalker;
use Doctrine\ORM\Query\TokenType;

class JsonbIlike extends FunctionNode
{
    public $jsonField = null;
    public $key = null;
    public $search = null;

    public function parse(Parser $parser): void
    {
        $parser->match(TokenType::T_IDENTIFIER);
        $parser->match(TokenType::T_OPEN_PARENTHESIS);

        $this->jsonField = $parser->ArithmeticPrimary();

        $parser->match(TokenType::T_COMMA);

        $this->key = $parser->ArithmeticPrimary();

        $parser->match(TokenType::T_COMMA);

        $this->search = $parser->ArithmeticPrimary();

        $parser->match(TokenType::T_CLOSE_PARENTHESIS);
    }

    public function getSql(SqlWalker $sqlWalker): string
    {
        $jsonField = $this->jsonField->dispatch($sqlWalker);
        $key = $this->key->dispatch($sqlWalker);
        $search = $this->search->dispatch($sqlWalker);

        return "$jsonField->>$key ILIKE $search";
    }
}
