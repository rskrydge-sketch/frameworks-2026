<?php

namespace App\Validator\Product;

use App\Repository\Product\ProductRepository;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class UniqueProductNameValidator extends ConstraintValidator
{

    /**
     * @param ProductRepository $productRepository
     */
    public function __construct(private readonly ProductRepository $productRepository) {}

    /**
     * @param mixed $value
     * @param Constraint $constraint
     * @return void
     */
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof UniqueProductName) {
            throw new UnexpectedTypeException($constraint, UniqueProductName::class);
        }

        if (!is_string($value) || '' === $value) {
            return;
        }

        if ($this->productRepository->findOneBy(['name' => $value])) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('{{ value }}', $value)
                ->addViolation();
        }
    }

}