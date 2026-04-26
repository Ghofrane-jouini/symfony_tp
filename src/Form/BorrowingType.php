<?php

namespace App\Form;

use App\Entity\Borrowing;
use App\Entity\Student;
use App\Entity\Book;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BorrowingType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('dateBorrowed', DateTimeType::class, [
                'widget' => 'single_text',
                'attr' => [
                    'style' => 'width: 400px',
                    'autofocus' => true,
                    'class' => 'form-control mb-3 col-xs-4',
                ],
            ])
            ->add('bookReturned')
            ->add('student', EntityType::class, [
                'class' => Student::class,
                'choice_label' => 'name',
            ])
            ->add('book', EntityType::class, [
                'class' => Book::class,
                'choice_label' => 'title',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Borrowing::class,
        ]);
    }
}