<?php

namespace App\Form;

use App\Entity\Site;
use App\Entity\Server;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\Image;


class SiteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('server_path', TextType::class, [
                'label' => 'Server Path',
            ])
            ->add('host', TextType::class, [
                'label' => 'Host',
            ])
            ->add('plateform', TextType::class, [
                'label' => 'Platform',
                'required' => false,
                'attr' => [
                    'list' => 'platform-list',
                ],
            ])
            ->add('server', EntityType::class, [
                'class' => Server::class,
                'choice_label' => function (Server $server) {
                    return $server->getHost() ;
                    
                },
                'label' => 'Server',
            ])
            ->add('image', FileType::class, [
                'label' => 'Site Image (JPEG, PNG file)',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new Image([
                        'mimeTypes' => ['image/jpeg', 'image/png'],
                        'mimeTypesMessage' => 'Please upload a valid image',
                    ])
                ],
            ])
            ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Site::class,
        ]);
    }
}
