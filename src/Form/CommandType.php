<?php

namespace App\Form;

use App\Entity\Command;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Entity\Site;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;

use Symfony\Component\Validator\Constraints\GreaterThanOrEqual;


class CommandType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('site', EntityType::class, [
                'class' => Site::class,
                'choice_label' => 'host',
                'required' => false,
                'placeholder' => 'Select site',
                'attr' => ['class' => 'form-select'],
                'constraints' => [
                    new NotBlank(['message' => 'Site field is required.']),
                ],
            ])
            ->add('command', TextType::class, [
                'label' => 'Command',
                'required' => false,
                'attr' => ['class' => 'form-control'],
                'constraints' => [
                    new NotBlank(['message' => 'Command field is required.']),
                ],
            ])
            ->add('logPath', TextType::class, [
                'label' => 'Log Path',
                'required' => false,
                'attr' => ['class' => 'form-control'],
                'constraints' => [
                    new NotBlank(['message' => 'Log path field is required.']),
                ],
            ])
            ->add('status', HiddenType::class, [
                'data' => 'inprogress',  // Default value
                'constraints' => [
                    new NotBlank(['message' => 'Status field is required.']),
                ],
            ])
            
            ->add('planningDate', DateTimeType::class, [
                'widget' => 'single_text',
                'label' => 'Planning Date',
                'required' => false,
                'attr' => ['class' => 'form-control'],
                'constraints' => [
                    new GreaterThanOrEqual([
                        'value' => 'now',
                        'message' => 'The planning date must be in the future.'
                    ]),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Command::class,
        ]);
    }
}
