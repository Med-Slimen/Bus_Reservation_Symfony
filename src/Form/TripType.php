<?php

namespace App\Form;

use App\Entity\Bus;
use App\Entity\Trip;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TripType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('departureCity', TextType::class, [
                'label' => 'Departure City',
                'attr' => ['placeholder' => 'e.g. Tunis'],
            ])
            ->add('arrivalCity', TextType::class, [
                'label' => 'Arrival City',
                'attr' => ['placeholder' => 'e.g. Sfax'],
            ])
            ->add('departureTime', DateTimeType::class, [
                'label' => 'Departure Time',
                'widget' => 'single_text',
            ])
            ->add('arrivalTime', DateTimeType::class, [
                'label' => 'Arrival Time',
                'widget' => 'single_text',
            ])
            ->add('price', NumberType::class, [
                'label' => 'Price (DT)',
                'attr' => ['placeholder' => 'e.g. 25.00'],
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Status',
                'choices' => [
                    'Active' => 'active',
                    'Cancelled' => 'cancelled',
                    'Completed' => 'completed',
                    'Full' => 'full',
                ],
            ])
            ->add('bus', EntityType::class, [
                'class' => Bus::class,
                'choice_label' => function (Bus $bus) {
                    return $bus->getPlateNumber() . ' (' . $bus->getCapacity() . ' seats)';
                },
                'placeholder' => 'Select a bus',
                'label' => 'Bus',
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