<?php

namespace App\Controller;

use App\Entity\Pizza;
use App\Form\PizzaType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class AddPizzaController extends AbstractController
{
    #[Route('/add/pizza', name: 'add_pizza')]
    public function addPizza(Request $request, EntityManagerInterface $entityManager): Response
    {
        $pizza = new Pizza();

        $form = $this->createForm(PizzaType::class, $pizza);

        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {

            $entityManager->persist($pizza);

            $entityManager->flush();

            $this->addFlash('succes', 'Pizza ajouté avec succès !');

            return $this->redirectToRoute('la_carte');
  
        }
        return $this->render('add_pizza/add_pizza.html.twig', [
            'pizzaform' => $form->createView(),
        ]);      
    }
}
