<?php

namespace App\Controller;

use App\Repository\PizzaRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LaCarteController extends AbstractController
{
    #[Route('/', name: 'la_carte')]
    public function index(PizzaRepository $repository): Response
    {
        $pizzas = $repository->findAllWithIngredients();
        return $this->render('la_carte/lacarte.html.twig', [
            'pizzas' => $pizzas,
        ]);
    }
}
