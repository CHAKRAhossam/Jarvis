<?php

namespace App\Form;

use App\Entity\Crontab;
use App\Entity\Server;
use App\Entity\Site;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CronType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('wwwData')
            ->add('cmdLine')
            ->add('logPath')
            ->add('timing', null, [
                'widget' => 'single_text',
            ])
            ->add('server', EntityType::class, [
                'class' => Server::class,
                'choice_label' => 'id',
            ])
            ->add('site', EntityType::class, [
                'class' => Site::class,
                'choice_label' => 'id',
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
