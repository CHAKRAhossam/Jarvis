<?php

namespace App\Form;

use App\Entity\Crontab;
use App\Entity\Server;
use App\Entity\Site;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CronType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('wwwData', TextType::class, [
                'label' => 'wwwData'
            ])
            ->add('cmdLine', TextType::class, [
                'label' => 'cmdLine'
            ])
            ->add('logPath', TextType::class, [
                'label' => 'logPath'
            ])
            ->add('timing', DateTimeType::class, [
                'label' => 'timing'
            ])
            ->add('server', EntityType::class, [
                'class' => Server::class,
                'choice_label' => function (Server $server) {
                    return $server->getHost() ;
                    
                }, // This should be a property that can be converted to string
                'label' => 'Server'
            ])
            ->add('site', EntityType::class, [
                'class' => Site::class,
                'choice_label' => 'host',
                'label' => 'site'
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
