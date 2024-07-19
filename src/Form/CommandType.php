<?php

namespace App\Form;

use App\Entity\Command;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Entity\Site;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;

class CommandType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('site', EntityType::class, [
                'class' => Site::class,
                'choice_label' => 'host',
                'placeholder' => 'Select site',
                'attr' => ['class' => 'form-select']
            ])
            ->add('command', TextType::class, [
                'attr' => ['class' => 'form-control']
            ])
            ->add('logPath', TextType::class, [
                'attr' => ['class' => 'form-control']
            ])
            ->add('status', TextType::class, [
                'attr' => ['class' => 'form-control']
            ])
            ->add('planningDate', DateTimeType::class, [
                'widget' => 'single_text',
                'required' => false,
                'attr' => ['class' => 'form-control']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Command::class,
        ]);
    }
}
