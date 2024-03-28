<?php

namespace App\Form\Sandbox;

use App\Entity\Sandbox\Critique;
use App\Entity\Sandbox\Film;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CritiqueType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('note', IntegerType::class, ['label' => 'note du film'])
            ->add('avis', TextType::class, ['label' => 'avis du film'])
            ->add('film', EntityType::class, [
                'class' => Film::class,
                'choice_label' => function (Film $film) {
                    return $film->getTitre() . ' (' . $film->getAnnee() . ')';
                },
                'placeholder' => '------',
                'expanded' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Critique::class,
        ]);
    }
}
