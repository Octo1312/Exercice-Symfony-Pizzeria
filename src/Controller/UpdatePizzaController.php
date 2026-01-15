<?php

namespace App\Controller;

use App\Entity\Pizza;
use App\Form\PizzaType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class UpdatePizzaController extends AbstractController
{
    #[Route('/update/pizza/{id}', name: 'update_pizza')]
    public function updatePizza(Pizza $pizza, Request $request, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PizzaType::class, $pizza);

        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {

            $entityManager->persist($pizza);

            $entityManager->flush();

            $this->addFlash('succes', 'Pizza modifié avec succès !');
  
        }
        return $this->render('update_pizza/update_pizza.html.twig', [
            'pizzaform' => $form->createView(),
        ]);      
    }
}