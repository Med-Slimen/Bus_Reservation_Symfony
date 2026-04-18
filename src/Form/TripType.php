<?php

namespace App\Form;

use App\Entity\Bus;
use App\Entity\Trip;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TripType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('departureTime')
            ->add('arrivalTime')
            ->add('departureCity')
            ->add('arrivalCity')
            ->add('price')
            ->add('status')
            ->add('bus', EntityType::class, [
                'class' => Bus::class,
                'choice_label' => 'plateNumber',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Trip::class,
        ]);
    }
}
