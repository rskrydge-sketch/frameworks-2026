<?php

namespace App\Dto\Product;

use App\Validator\Product\UniqueProductName;
use Symfony\Component\Validator\Constraints as Assert;

class ProductDto
{

    public const string GROUP_CREATE = 'create';
    public const string GROUP_UPDATE = 'update';

    #[Assert\NotNull(message: 'Name is required', groups: [self::GROUP_CREATE])]
    #[Assert\Sequentially(
        constraints: [
            new Assert\Type(type: 'string', message: 'Name must be a string'),
            new Assert\NotBlank(message: 'Name cannot be blank', allowNull: true, normalizer: 'trim'),
            new Assert\Length(
                min: 2,
                max: 255,
                minMessage: 'Name must be at least {{ limit }} characters long',
                maxMessage: 'Name cannot be longer than {{ limit }} characters'
            ),
            new Assert\Regex(
                pattern: '/^[\p{L}\p{N}\s\-.,()\'"]+$/u',
                message: 'Name may contain only letters, digits, spaces and - . , ( ) \' "'
            ),
        ],
        groups: [self::GROUP_CREATE, self::GROUP_UPDATE]
    )]
    #[UniqueProductName(groups: [self::GROUP_CREATE])]
    public mixed $name = null;

    #[Assert\NotNull(message: 'Description is required', groups: [self::GROUP_CREATE])]
    #[Assert\Sequentially(
        constraints: [
            new Assert\Type(type: 'string', message: 'Description must be a string'),
            new Assert\NotBlank(message: 'Description cannot be blank', allowNull: true, normalizer: 'trim'),
            new Assert\Length(max: 255, maxMessage: 'Description cannot be longer than {{ limit }} characters'),
        ],
        groups: [self::GROUP_CREATE, self::GROUP_UPDATE]
    )]
    public mixed $description = null;

    #[Assert\NotNull(message: 'Price is required', groups: [self::GROUP_CREATE])]
    #[Assert\Sequentially(
        constraints: [
            new Assert\Type(type: ['string', 'integer'], message: 'Price must be a string or an integer'),
            new Assert\Regex(pattern: '/^\d{1,10}$/', message: 'Price must be a whole number (max 10 digits)'),
            new Assert\Positive(message: 'Price must be greater than 0'),
        ],
        groups: [self::GROUP_CREATE, self::GROUP_UPDATE]
    )]
    public mixed $price = null;

    /**
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        $dto = new self();

        $dto->name = $data['name'] ?? null;
        $dto->description = $data['description'] ?? null;
        $dto->price = $data['price'] ?? null;

        return $dto;
    }

}