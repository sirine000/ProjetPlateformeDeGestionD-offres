<?php

namespace App\Form;

use App\Entity\Candidature;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\File;

class Candidature1Type extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('lettreDeMotivation', TextareaType::class, [
                'label' => 'Lettre de motivation',
                'required' => false,
                'attr' => [
                    'rows' => 6,
                    'placeholder' => 'Rédigez votre lettre de motivation ici...'
                ]
            ])
            ->add('cheminPdf', FileType::class, [
                'label' => 'CV (PDF)',
                'required' => false,
                'mapped' => false,
                'constraints' => [
                    new File([
                        'maxSize' => '2M',
                        'mimeTypes' => [
                            'application/pdf',
                            'application/x-pdf',
                        ],
                        'mimeTypesMessage' => 'Veuillez uploader un fichier PDF valide',
                    ])
                ],
                'attr' => [
                    'accept' => '.pdf'
                ]
            ])
        ;
        
        // Les champs suivants sont retirés car ils seront définis automatiquement :
        // - status (défini automatiquement à "en_attente")
        // - reponseRecruteur (laissé vide au début)
        // - dateCandidature (défini automatiquement à la date actuelle)
        // - candidat (récupéré automatiquement depuis l'utilisateur connecté)
        // - offre (récupéré automatiquement depuis l'offre sélectionnée)
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Candidature::class,
        ]);
    }
}