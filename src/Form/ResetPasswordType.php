<?php


namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;

class ResetPasswordType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
        ->add('password', RepeatedType::class, [
            'type' => PasswordType::class,
            'first_options'  => [
                'label' => 'New Password',
                'attr' => [
                    'class' => 'form-control my-2',
                    'required' => true,
                    'placeholder' => 'Choose a new password'
                ],
            ],
            'second_options' => [
                'label' => 'Confirm Password',
                'attr' => [
                    'class' => 'form-control my-2',
                    'required' => true,
                    'placeholder' => 'Re-enter the same password to confirm'
                ],
            ],
            'invalid_message' => 'The password fields must match.',
            'required' => true,
        ])
            ->add('submit', SubmitType::class, [
                'label' => 'Reset Password',
                'attr' => ['class' => 'btn btn-primary w-100 py-8 fs-4 mb-4 rounded-2',]
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => null,  // If you're not binding this form to an entity
        ]);
    }
}
