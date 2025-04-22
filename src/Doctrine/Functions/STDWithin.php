<?php

namespace App\Doctrine\Functions;

use Doctrine\ORM\Query\AST\Functions\FunctionNode;
use Doctrine\ORM\Query\Parser;
use Doctrine\ORM\Query\SqlWalker;
use Doctrine\ORM\Query\TokenType;

class STDWithin extends FunctionNode
{
    public $field = null;
    public $longitude = null;
    public $latitude = null;
    public $radius = null;

    public function parse(Parser $parser): void
    {
        $parser->match(TokenType::T_IDENTIFIER);
        $parser->match(TokenType::T_OPEN_PARENTHESIS);
        $this->field = $parser->ArithmeticPrimary();
        $parser->match(TokenType::T_COMMA);
        $this->longitude = $parser->ArithmeticPrimary();
        $parser->match(TokenType::T_COMMA);
        $this->latitude = $parser->ArithmeticPrimary();
        $parser->match(TokenType::T_COMMA);
        $this->radius = $parser->ArithmeticPrimary();
        $parser->match(TokenType::T_CLOSE_PARENTHESIS);
    }

    public function getSql(SqlWalker $sqlWalker): string
    {
        $field = $this->field->dispatch($sqlWalker);
        $longitude = $this->longitude->dispatch($sqlWalker);
        $latitude = $this->latitude->dispatch($sqlWalker);
        $radius = $this->radius->dispatch($sqlWalker);

        return "ST_DWithin($field, ST_MakePoint($longitude, $latitude)::geography, $radius)";
    }
}
