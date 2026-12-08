<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home_page', methods: ['GET'])]
    public function index(ProductRepository $productRepository): Response
    {

        return $this->render('home/home.html.twig', [
            //'controller_name' => 'HomePageController',
            'products' => $productRepository->findBy([], ['id' => "DESC"]),
        ]);
    }



    #[Route('home/product/{id}/show', name: 'app_home_product_show', methods: ['GET'])]
    public function show(Product $product, ProductRepository $productRepository): Response
    {

        $latestProduct = $productRepository->findBy([], ['id' => 'DESC'], 5);

        return $this->render('home/details.html.twig', [
            //'controller_name' => 'HomePageController',
            'product' => $product,
            'latestProduct' => $latestProduct
        ]);
    }
}
