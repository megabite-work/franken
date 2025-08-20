<?php

namespace App\Validator;

use App\Service\PhoneNumberSanitizer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class ExistsValidator extends ConstraintValidator
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof Exists) {
            throw new UnexpectedTypeException($constraint, Exists::class);
        }
        if (null === $value || '' === $value) {
            return;
        }

        if ($constraint->field === 'phone') {
            $value = PhoneNumberSanitizer::sanitize($value);
        }

        $qb = $this->em->createQueryBuilder()
            ->select('e')
            ->from($constraint->entity, 'e')
            ->where('e.'.$constraint->field.' = :value')
            ->setParameter('value', $value);

        foreach ($constraint->conditions as $field => $condition) {
            if (is_array($condition) && isset($condition['moderator'], $condition['value'])) {
                $qb->andWhere("e.$field {$condition['moderator']} :$field")
                    ->setParameter($field, $condition['value']);
            } else {
                continue;
            }
        }

        $entity = $qb->getQuery()->getOneOrNullResult();

        if (!$entity) {
            $violation = $this->context->buildViolation($constraint->message)
                ->setParameter('{{ field }}', $constraint->field)
                ->setParameter('{{ value }}', $value)
                ->setParameter('{{ entity }}', substr($constraint->entity, strrpos($constraint->entity, '\\') + 1));

            if (!$this->context->getPropertyName()) {
                $violation->atPath($constraint->field);
            }

            $violation->addViolation();
        }
    }
}
