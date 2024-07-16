<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;




class EditProfilType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder

        ->add('email', EmailType::class, [
            'label' => 'Email',
            'attr' => ['class' => 'form-control my-2', 'placeholder' => 'Enter email'],

        ])
     

       
        ->add('first_name', TextType::class, [
            'label' => 'First Name',
            'attr' => ['class' => 'form-control my-2', 'placeholder' => 'Enter First Name'],

        ])
        ->add('last_name', TextType::class, [
            'label' => 'Last Name',
            'attr' => ['class' => 'form-control my-2', 'placeholder' => 'Enter last Name'],
            

        ])
        ->add('password', PasswordType::class, [
            'label' => 'Password',
            'required' => false,
            'attr' => ['class' => 'form-control my-2', 'placeholder' => 'Enter password'],
            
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
