<?php

namespace App\Controller\Product;

use App\Entity\Product\Product;
use App\Entity\User\User;
use App\Service\Product\ProductService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/products')]
final class ProductController extends AbstractController
{

    /**
     * @var EntityManagerInterface
     */
    private EntityManagerInterface $entityManager;

    /**
     * @var ProductService
     */
    private ProductService $productService;

    /**
     * @param EntityManagerInterface $entityManager
     * @param ProductService $productService
     */
    public function __construct(EntityManagerInterface $entityManager, ProductService $productService)
    {
        $this->entityManager = $entityManager;
        $this->productService = $productService;
    }

    #[Route('/{id}', name: 'app_get_product_by_id', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_USER)]
    public function getProductById(string $id): JsonResponse
    {
        $product = $this->productService->checkIfObjectExist($id);

        return $this->json($product, Response::HTTP_OK);
    }

    #[Route('', name: 'app_get_products', methods: [Request::METHOD_GET])]
    public function getProducts(Request $request): JsonResponse
    {
        $queryParams = $request->query->all();

        $products = $this->entityManager->getRepository(Product::class)->getProducts($queryParams);

        return $this->json($products, Response::HTTP_OK);
    }

    #[Route('', name: 'app_create_products', methods: [Request::METHOD_POST])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function createProducts(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $this->getUser();

        $productData = json_decode($request->getContent(), true);

        $product = $this->productService->createProduct($productData, $user);

        return $this->json($product, Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'app_update_product_by_id', methods: [Request::METHOD_PATCH])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function updateProductById(string $id, Request $request): JsonResponse
    {
        $productData = json_decode($request->getContent(), true);

        $product = $this->productService->updateProduct($id, $productData);

        return $this->json($product, Response::HTTP_OK);
    }

    #[Route('/{id}', name: 'app_delete_product_by_id', methods: [Request::METHOD_DELETE])]
    #[IsGranted(User::ROLE_USER)]
    public function deleteProductById(string $id): JsonResponse
    {
        /** @var User $user */
        $user = $this->getUser();

        $product = $this->productService->checkIfObjectExist($id);

        if (!$product->getUser()) {
            return $this->json(['message' => 'You can\'t delete this product'], Response::HTTP_FORBIDDEN);
        }

        if ($product->getUser() !== $user) {
            return $this->json(['message' => 'You can\'t delete this product'], Response::HTTP_FORBIDDEN);
        }

        $this->productService->deleteProduct($product);

        return $this->json([], Response::HTTP_NO_CONTENT);
    }

}
