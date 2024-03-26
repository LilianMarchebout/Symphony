<?php

namespace App\Form\Sandbox;

use App\Entity\Sandbox\Film;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FilmType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre',
                TextType::class,
                ['label' => 'titre du film',
                    'attr' => ['placeholder' => 'titre']])

            ->add('annee',
                IntegerType::class,
                ['label' => 'annee de sortie'])

            ->add('enstock',
                ChoiceType::class,
                ['label' => 'en stock',
                    'choices' => ['oui' => true, 'non' => false],
                    'expanded' => true])

            ->add('prix',
                NumberType::class,     // déduit automatiquement par Symfony
                ['label' => 'prix d\'achat',
                    'invalid_message' => 'le prix n\'est pas un nombre'])


            ->add('quantite',
                IntegerType::class,
                ['label' => 'quantite de stock',
                    'required' => false,
                    'help' => '0 si "entock" est à"non"'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Film::class,
        ]);
    }
}
