<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ProductController extends AbstractController
{
    #[Route('/', name: 'product_index')]
    #[Route('/products', name: 'product_index_alias')]
    public function index(Request $request, ProductRepository $productRepository): Response
    {
        // Récupération des filtres depuis l'URL
        $category  = $request->query->get('category');
        $minPrice  = $request->query->get('min_price');

        // Validation simple
        $errors = [];
        if ($category && !preg_match('/^[a-zA-Z0-9\s]*$/', $category)) {
            $errors[] = 'La catégorie ne doit contenir que des lettres, chiffres ou espaces.';
        }
        if ($minPrice && !is_numeric($minPrice)) {
            $errors[] = 'Le prix minimum doit être un nombre.';
        }

        // Récupération des produits filtrés
        $products = $productRepository->findByFilters($category, $minPrice);

        return $this->render('/index.html.twig', [
            'products' => $products,
            'filters'  => [
                'category' => $category,
                'min_price' => $minPrice,
            ],
            'errors'   => $errors,
        ]);
    }
}
