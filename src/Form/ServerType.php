<?php

namespace App\Form;

use App\Entity\Server;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Validator\Constraints as Assert;


class ServerType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
        ->add('host', TextType::class, [
            'label' => 'Host',
            'attr' => ['class' => 'form-control my-2', 'placeholder' => 'Enter host name'],
            'required' => false,
            'constraints' => [
                new Assert\NotBlank([
                    'message' => 'host field is required.'
                ]),
                new Assert\Hostname([
                    'message' => 'The server name must be a valid hostname.'
                ]),
            ],
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Server::class,
        ]);
    }
}
