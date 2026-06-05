<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Post;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
class PostType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title',TextType::class, [
                'constraints' => [
                    new NotBlank(
                        message: 'Entrer un nom !',
                    ),]])
            ->add('content',TextType::class, [
                'constraints' => [
                    new NotBlank(
                        message: 'Entrer un nom !',
                    ),]])
            
            ->add('createdAt', null, [
                'widget' => 'single_text'
            ])
            ->add('publishedAt', null, [
                'widget' => 'single_text'
            ])
            ->add('publishedAt')
            /*
            ->add('isPublished')*/
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Post::class,
        ]);
    }
}
