<?php
// src/Form/JobType.php
namespace App\Form;

use App\Entity\Job;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\{
    TextType, MoneyType, TextareaType, DateTimeImmutableType
};
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class JobType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, ['label' => 'Job Title'])
            ->add('company', TextType::class)
            ->add('location', TextType::class)
            ->add('salary', MoneyType::class, [
                'currency' => 'USD',
                'scale' => 2,
            ])
            ->add('description', TextareaType::class)
            // postedAt will be set in controller, no input field
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Job::class,
        ]);
    }
}
