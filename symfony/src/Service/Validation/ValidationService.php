<?php

namespace App\Service\Validation;

use App\Exception\ValidationException;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class ValidationService
{

    /**
     * @var ValidatorInterface
     */
    private ValidatorInterface $validator;

    /**
     * @param ValidatorInterface $validator
     */
    public function __construct(ValidatorInterface $validator)
    {
        $this->validator = $validator;
    }

    /**
     * @param object $object
     * @param string[]|null $groups
     * @return void
     * @throws ValidationException
     */
    public function validate(object $object, ?array $groups = null): void
    {
        $violations = $this->validator->validate($object, null, $groups);

        if (count($violations) > 0) {
            throw new ValidationException($violations);
        }
    }

}