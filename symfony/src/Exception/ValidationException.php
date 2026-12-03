<?php

namespace App\Exception;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\Validator\ConstraintViolationListInterface;

class ValidationException extends HttpException
{

    /**
     * @param ConstraintViolationListInterface $violations
     */
    public function __construct(private readonly ConstraintViolationListInterface $violations)
    {
        parent::__construct(Response::HTTP_UNPROCESSABLE_ENTITY, 'Validation failed');
    }

    /**
     * @return array<string, string[]>
     */
    public function getErrors(): array
    {
        $errors = [];

        foreach ($this->violations as $violation) {
            $errors[$violation->getPropertyPath()][] = $violation->getMessage();
        }

        return $errors;
    }

}