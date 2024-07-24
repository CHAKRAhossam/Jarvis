<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\Image;

use Symfony\Component\Form\Extension\Core\Type\RepeatedType;




class EditProfilType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder

        ->add('email', EmailType::class, [
            'label' => 'Email',
            'required' => false,
            'attr' => ['class' => 'form-control my-2', 'placeholder' => 'Enter email'],
            'constraints' => [
                new NotBlank([
                    'message' => 'Email field is required.'
                ]),
                new Email([
                    'message' => 'The email {{ value }} is not a valid email.'
                ])
            ],

        ])
     

       
        ->add('first_name', TextType::class, [
            'label' => 'First Name',
            'required' => false,
            'attr' => ['class' => 'form-control my-2', 'placeholder' => 'Enter First Name'],
            'constraints' => [
                    new NotBlank([
                        'message' => 'Last name field is required.'
                    ]),
                ],
        ])
        ->add('last_name', TextType::class, [
            'label' => 'Last Name',
            'required' => false,
            'attr' => ['class' => 'form-control my-2', 'placeholder' => 'Enter last Name'],
            'constraints' => [
                    new NotBlank([
                        'message' => 'Last name field is required.'
                    ]),
                ],

        ])
        ->add('password', RepeatedType::class, [
            'type' => PasswordType::class,
            'invalid_message' => 'The password fields must match.',
            'first_options'  => [
                'label' => 'Password',
                'attr' => ['class' => 'form-control my-2', 'placeholder' => 'Enter new password'],
                'constraints' => [
                    new NotBlank([
                        'message' => 'Please enter a password',
                    ]),
                    new Length([
                        'min' => 6,
                        'minMessage' => 'Your password should be at least {{ limit }} characters',
                        'max' => 255,
                    ]),
                ],
            ],
            'second_options' => [
                'label' => 'Repeat Password',
                'attr' => ['class' => 'form-control my-2', 'placeholder' => 'Repeat new password'],
            ],
            'required' => false,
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
        ])
        ;
}


    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
