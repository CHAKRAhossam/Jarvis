<?php

namespace App\Form;

use App\Entity\Command;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Entity\User;
use App\Entity\Site;

class CommandType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('command', TextType::class, [
                'label' => 'Command',
                'attr' => ['class' => 'form-control']
            ])
            ->add('planning_date', DateTimeType::class, [
                'label' => 'Planning Date',
                'widget' => 'single_text',
                'attr' => ['class' => 'form-control']
            ])
            ->add('log_path', TextType::class, [
                'label' => 'Log Path',
                'attr' => ['class' => 'form-control']
            ])
            ->add('status', TextType::class, [
                'label' => 'Status',
                'attr' => ['class' => 'form-control']
            ])
            ->add('user', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'email',
                'label' => 'User',
                'attr' => ['class' => 'form-control']
            ])
            ->add('site', EntityType::class, [
                'class' => Site::class,
                'choice_label' => 'host',
                'label' => 'Site',
                'attr' => ['class' => 'form-control']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Command::class,
        ]);
    }
}
