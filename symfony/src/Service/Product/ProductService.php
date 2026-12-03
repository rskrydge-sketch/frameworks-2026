<?php

namespace App\Service\Product;

use App\Dto\Product\ProductDto;
use App\Entity\Product\Product;
use App\Entity\Test\Test;
use App\Entity\User\User;
use App\Repository\Product\ProductRepository;
use App\Repository\Test\TestRepository;
use App\Service\Validation\ValidationService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ProductService
{

    /**
     * @var ProductRepository
     */
    private ProductRepository $productRepository;

    /**
     * @var TestRepository
     */
    private TestRepository $testRepository;

    /**
     * @var ValidationService
     */
    private ValidationService $validationService;

    /**
     * @param ProductRepository $productRepository
     * @param TestRepository $testRepository
     * @param ValidationService $validationService
     */
    public function __construct(
        ProductRepository $productRepository,
        TestRepository    $testRepository,
        ValidationService $validationService
    ) {
        $this->productRepository = $productRepository;
        $this->testRepository = $testRepository;
        $this->validationService = $validationService;
    }

    /**
     * @param array $data
     * @param User|null $user
     * @return Product
     */
    public function createProduct(array $data, ?User $user = null): Product
    {
        $dto = ProductDto::fromArray($data);

        $this->validationService->validate($dto, [ProductDto::GROUP_CREATE]);

        $test = $this->createTestObject($data);

        $product = $this->createProductObject($data, $test);

        $product->setUser($user);

        $this->productRepository->save($product);

        return $product;
    }

    /**
     * @param string $id
     * @param array $data
     * @return Product
     */
    public function updateProduct(string $id, array $data): Product
    {
        $product = $this->checkIfObjectExist($id);

        if (isset($data['name'])) {
            $product->setName($data['name']);
        }

        if (isset($data['description'])) {
            $product->setDescription($data['description']);
        }

        if (isset($data['price'])) {
            $product->setPrice($data['price']);
        }

        $this->productRepository->save($product);

        return $product;
    }

    /**
     * @param array $data
     * @return Test
     */
    private function createTestObject(array $data): Test
    {
        $test = new Test();

        $test->setName($data['name']);
        $test->setDescription($data['description']);

        $this->testRepository->persist($test);

        return $test;
    }

    /**
     * @param array $data
     * @param Test $test
     * @return Product
     */
    private function createProductObject(array $data, Test $test): Product
    {
        $product = new Product();

        $product
            ->setName($data['name'])
            ->setDescription($data['description'])
            ->setPrice($data['price']);

        $product->setTest($test);

        return $product;
    }

    /**
     * @param string $id
     * @return Product
     */
    public function checkIfObjectExist(string $id): Product
    {
        /** @var Product $product */
        $product = $this->productRepository->findOneBy(['id' => $id]);

        if (empty($product)) {
            throw new NotFoundHttpException('Product not found');
        }

        return $product;
    }

    /**
     * @param Product $product
     * @return void
     */
    public function deleteProduct(Product $product): void
    {
        $this->productRepository->delete($product);
    }

}