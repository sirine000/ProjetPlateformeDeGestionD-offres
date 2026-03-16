<?php
// src/Form/MeetingType.php

namespace App\Form;

use App\Entity\Meeting;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class MeetingType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Titre du rendez-vous',
                'attr' => ['placeholder' => 'Ex: Entretien technique']
            ])
            ->add('startTime', DateTimeType::class, [
                'label' => 'Date et heure de début',
                'widget' => 'single_text',
                'html5' => false,
                'attr' => ['class' => 'datetime-picker'],
                'data' => new \DateTime('+1 day 09:00')
            ])
            ->add('endTime', DateTimeType::class, [
                'label' => 'Date et heure de fin',
                'widget' => 'single_text',
                'html5' => false,
                'attr' => ['class' => 'datetime-picker'],
                'data' => new \DateTime('+1 day 10:00')
            ])
            ->add('meetingLink', UrlType::class, [
                'label' => 'Lien de la réunion (Teams, Zoom, etc.)',
                'required' => false,
                'attr' => ['placeholder' => 'https://']
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
                'attr' => ['rows' => 4, 'placeholder' => 'Détails supplémentaires sur le rendez-vous...']
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'Planifié' => 'planned',
                    'Confirmé' => 'confirmed',
                    'Annulé' => 'cancelled',
                    'Terminé' => 'completed'
                ]
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Meeting::class,
        ]);
    }
}