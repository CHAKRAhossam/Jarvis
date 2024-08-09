<?php
namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ButtonType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class SearchRowType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $columns = $options['columns'];

        $builder
            ->add('delete', ButtonType::class, [
                'label' => '<i class="ti ti-trash"></i>',
                'attr' => [
                    'class' => 'icon-trash text-danger',
                    'style' => 'font-size: 30px; border:none; background-color:white; margin-left:15px;',
                    'onclick' => 'deleteRow(this)',
                ],
                'label_html' => true,
            ])
            ->add('column', ChoiceType::class, [
                'choices' => array_flip($columns),
                'attr' => ['class' => 'form-control'],
                'label' => false,
                'constraints' => [
                    new NotBlank([
                        'message' => 'field required',
                    ]),
                ],
            ])
            ->add('condition', ChoiceType::class, [
                'choices' => [
                    'is' => 'is',
                    'is not' => 'is_not',
                    'contains' => 'contains',
                ],
                'attr' => ['class' => 'form-control'],
                'label' => false,
                'constraints' => [
                    new NotBlank([
                        'message' => 'field required',
                    ]),
                ],
            ])
            ->add('value', TextType::class, [
                'attr' => ['class' => 'form-control'],
                'label' => false,
                'constraints' => [
                    new NotBlank([
                        'message' => 'field required',
                    ]),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => null,
            'columns' => [],
        ]);

        $resolver->setAllowedTypes('columns', 'array');
    }
}
