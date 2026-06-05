<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
{
    $builder
        ->add('name', TextType::class, [
            'label' => 'First Name',
            'attr' => ['placeholder' => 'First name'],
        ])
        ->add('lastName', TextType::class, [
            'label' => 'Last Name',
            'attr' => ['placeholder' => 'Last name'],
        ])
        ->add('email', EmailType::class, [
            'label' => 'Email',
            'attr' => ['placeholder' => 'email@example.com'],
        ])
        ->add('password', PasswordType::class, [
            'label' => 'Password',
            'required' => $options['is_new'],
            'empty_data' => '',
            'attr' => [
                'placeholder' => $options['is_new'] ? 'Enter password' : 'Leave blank to keep current password',
            ],
        ])
    ;

    // Only show roles field for admin forms
    if ($options['show_roles']) {
        $builder->add('roles', ChoiceType::class, [
            'label' => 'Role',
            'choices' => [
                'User' => 'ROLE_USER',
                'Admin' => 'ROLE_ADMIN',
            ],
            'multiple' => true,
            'expanded' => false,
            'attr' => ['class' => 'form-select'],
            'getter' => function(User $user): array {
                return $user->getRoles();
            },
            'setter' => function(User $user, array $roles): void {
                $user->setRoles($roles);
            },
        ]);
    }
}

    public function configureOptions(OptionsResolver $resolver): void
{
    $resolver->setDefaults([
        'data_class' => User::class,
        'is_new' => false,
        'show_roles' => true,
    ]);
}
}