<?php

declare(strict_types=1);

namespace App\Controller\Api;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api', name: 'api_')]
final class CategoryController extends AbstractController
{
    public function __construct(
        private readonly CategoryRepository $categoryRepository,
    ) {
    }

    #[Route('/categories', name: 'categories_list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $categories = $this->categoryRepository->findAll();

        $data = array_map(static function (Category $category): array {
            return [
                'id' => $category->getId(),
                'label' => $category->getLabel(),
                'color' => $category->getColor(),
                'slug' => $category->getSlug(),
            ];
        }, $categories);

        return $this->json($data);
    }
}
