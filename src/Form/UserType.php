<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\Image;


class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder

        ->add('email', EmailType::class, [
            'label' => 'Email',
            'attr' => ['class' => 'form-control my-2', 'placeholder' => 'Enter email'],

        ])
        ->add('roles', ChoiceType::class, [
            'choices' => [
                'User' => 'ROLE_USER',
                'Admin' => 'ROLE_ADMIN',
            ],
            'multiple' => true,
            'expanded' => true,
        
            'attr' => ['class' => 'form-control my-2'],
        ])

       
        ->add('first_name', TextType::class, [
            'label' => 'First Name',
            'attr' => ['class' => 'form-control my-2', 'placeholder' => 'Enter First Name'],

        ])
        ->add('last_name', TextType::class, [
            'label' => 'Last Name',
            'attr' => ['class' => 'form-control my-2', 'placeholder' => 'Enter last Name'],

        ])
        ->add('image', FileType::class, [
            'label' => 'Profil Image (JPEG, PNG file)',
            'mapped' => false,
            'required' => false,
            'attr' => ['class' => 'form-control my-2', 'placeholder' => 'Profil image'],
            'constraints' => [
                new Image([
                    'mimeTypes' => ['image/jpeg', 'image/png'],
                    'mimeTypesMessage' => 'Please upload a valid image',
                ])
            ],
        ]);
}

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
