<?php


namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ResetPasswordType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('password', PasswordType::class, [
                'label' => 'New Password',
                'attr' => ['class' => 'form-control my-2','required' => true, 'placeholder' => 'choose a new password'],
            ])
            ->add('confirm_password', PasswordType::class, [
                'label' => 'Confirm Password',
                'attr' => ['class' => 'form-control my-2','required' => true, 'placeholder' => 're-enter same to confirm'],
                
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
