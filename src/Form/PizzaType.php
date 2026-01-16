<?php

namespace App\Form;

use App\Entity\Ingredients;
use App\Entity\Pates;
use App\Entity\Pizza;
use Dom\Entity;
use PhpParser\Node\Name;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class PizzaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom de la pizza'
            ])
            ->add('secretIngredient', TextType::class, [
                'label' => 'Ingrédient secret'
            ])
            ->add('Pates', EntityType::class, [
                'class' => Pates::class,
                'choice_label' => 'name',
                'multiple' => false,
                'expanded' => false,
            ])
            ->add('Ingredients', EntityType::class, [
                'class' => Ingredients::class,
                'choice_label' => 'ingredient',
                'multiple' => true,
                'expanded' => true,
                'label' => 'Ingrédients'
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Pizza::class,
        ]);
    }
}