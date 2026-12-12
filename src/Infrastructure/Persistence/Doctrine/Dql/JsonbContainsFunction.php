<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Dql;

use Doctrine\ORM\Query\AST\Functions\FunctionNode;
use Doctrine\ORM\Query\AST\Node;
use Doctrine\ORM\Query\Parser;
use Doctrine\ORM\Query\SqlWalker;
use Doctrine\ORM\Query\TokenType;

/**
 * JSONB_CONTAINS(field, :json) is the PostgreSQL operator "field @> :json": it is true when the JSONB
 * value of the field contains the JSON value of the parameter. DQL has no boolean function, so the
 * condition is written JSONB_CONTAINS(...) = true.
 */
final class JsonbContainsFunction extends FunctionNode
{
    private Node $field;
    private Node $value;

    public function getSql(SqlWalker $sqlWalker): string
    {
        return \sprintf(
            '(%s @> CAST(%s AS JSONB))',
            $sqlWalker->walkStringPrimary($this->field),
            $sqlWalker->walkStringPrimary($this->value),
        );
    }

    public function parse(Parser $parser): void
    {
        $parser->match(TokenType::T_IDENTIFIER);
        $parser->match(TokenType::T_OPEN_PARENTHESIS);
        $this->field = $parser->StringPrimary();
        $parser->match(TokenType::T_COMMA);
        $this->value = $parser->StringPrimary();
        $parser->match(TokenType::T_CLOSE_PARENTHESIS);
    }
}
