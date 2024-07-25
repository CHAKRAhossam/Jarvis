<?php

namespace App\Form;

use App\Entity\Crontab;
use App\Entity\Server;
use App\Entity\Site;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
use App\Validator\Constraints\CronExpression;

class CronType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('defaultUser', TextType::class, [
                'label' => 'User',
                'required' => false,
                'attr' => ['class' => 'form-control','placeholder' => 'enter user name (default: www-data)'],
                'constraints' => [
                    new Assert\NotBlank([
                        'message' => 'User field is required (default: www-data).'
                    ]),
                ],
            ])
            ->add('cmdLine', TextType::class, [
                'label' => 'cmdLine',
                'required' => false,
                'constraints' => [
                    new Assert\NotBlank([
                        'message' => 'cmdLine field is required.'
                    ]),
                ],
            ])
            ->add('logPath', TextType::class, [
                'label' => 'logPath',
                'required' => false,
                'constraints' => [
                    new Assert\NotBlank([
                        'message' => 'logPath field is required.'
                    ]),
                ],
            ])
            ->add('timing', TextType::class, [
                'label' => 'Timing',
                'required' => false,
                'attr' => ['class' => 'form-control', 'placeholder' => 'Enter cron expression e.g. ( * * * * * )'],
                'constraints' => [
                    new Assert\NotBlank([
                        'message' => 'Timing field is required.',
                    ]),
                    new CronExpression([
                        'message' => 'The cron expression "{{ string }}" is not valid. Please provide a valid cron expression.',
                    ]),
                ],
            ])    
            ->add('server', EntityType::class, [
                'class' => Server::class,
                'required' => false,
                'placeholder' => 'Select server',
                'choice_label' => function (Server $server) {
                    return $server->getHost();
                },
                'label' => 'Server',
                'constraints' => [
                    new Assert\NotBlank([
                        'message' => 'Server field is required.'
                    ]),
                ],
            ])
            ->add('site', EntityType::class, [
                'class' => Site::class,
                'required' => false,
                'placeholder' => 'Select site',
                'choice_label' => function (Site $site) {
                    return $site->getHost();
                },
                'label' => 'Site',
                'constraints' => [
                    new Assert\NotBlank([
                        'message' => 'Site field is required.'
                    ]),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Crontab::class,
        ]);
    }
}
