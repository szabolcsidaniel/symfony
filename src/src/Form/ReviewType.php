<?php

namespace App\Form;

use App\Entity\Review;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Range;

class ReviewType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('companyName', TextType::class, [
                'label' => 'Cég neve',
                'constraints' => [
                    new NotBlank(message: 'A cég neve nem lehet üres.'),
                ],
            ])
            ->add('rating', IntegerType::class, [
                'label' => 'Értékelés (1–5)',
                'constraints' => [
                    new NotBlank(message: 'Az értékelés megadása kötelező.'),
                    new Range(min: 1, max: 5, notInRangeMessage: 'Az értékelésnek 1 és 5 között kell lennie.'),
                ],
            ])
            ->add('reviewText', TextareaType::class, [
                'label' => 'Vélemény',
                'constraints' => [
                    new NotBlank(message: 'A vélemény szövege nem lehet üres.'),
                ],
            ])
            ->add('authorEmail', EmailType::class, [
                'label' => 'E-mail cím',
                'constraints' => [
                    new NotBlank(message: 'Az e-mail cím megadása kötelező.'),
                    new Email(message: 'Érvényes e-mail címet adj meg.'),
                ],
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Vélemény beküldése',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Review::class,
        ]);
    }
}
