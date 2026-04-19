<?php

namespace App\Form;

use App\Entity\Reservation;
use App\Entity\Trip;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReservationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        // Show trip selector only if no trip was pre-selected
        if (!$options['data']->getTrip()) {
            $builder->add('trip', EntityType::class, [
                'class' => Trip::class,
                'choice_label' => function (Trip $trip) {
                    return $trip->getDepartureCity() . ' → ' . $trip->getArrivalCity() . ' (' . $trip->getDepartureTime()->format('d/m/Y H:i') . ')';
                },
                'placeholder' => 'Select a trip',
            ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Reservation::class,
        ]);
    }
}