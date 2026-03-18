<?php

namespace App\Form;

use App\Entity\Offre;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class OffreType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nomOffre', TextType::class, [
                'label' => 'Nom de l\'offre',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Veuillez entrer le nom de l\'offre.']),
                    new Assert\Length([
                        'max' => 255,
                        'maxMessage' => 'Le nom de l\'offre ne peut pas dépasser {{ limit }} caractères.'
                    ]),
                ],
            ])
            ->add('logo_file', FileType::class, [
                'label' => 'Logo de l\'entreprise',
                'required' => false,
                'mapped' => false,
                'constraints' => [
                    new Assert\File([
                        'maxSize' => '2M',
                        'mimeTypes' => ['image/jpeg', 'image/png', 'image/gif'],
                        'maxSizeMessage' => 'Le fichier est trop volumineux. Veuillez choisir un fichier de moins de 2MB.',
                        'mimeTypesMessage' => 'Veuillez sélectionner une image valide (JPG, PNG ou GIF).',
                    ]),
                ],
            ])
            ->add('entreprise', TextType::class, [
                'label' => 'Entreprise',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Veuillez entrer le nom de l\'entreprise.']),
                    new Assert\Length([
                        'max' => 255,
                        'maxMessage' => 'Le nom de l\'entreprise ne peut pas dépasser {{ limit }} caractères.'
                    ]),
                ],
            ])
            ->add('DescripionEntreprise', TextareaType::class, [
                'label' => 'Description de l\'entreprise',
                'required' => false,
                'constraints' => [
                    new Assert\Length([
                        'max' => 1000,
                        'maxMessage' => 'La description de l\'entreprise ne peut pas dépasser {{ limit }} caractères.'
                    ]),
                ],
            ])
            ->add('adresse', TextType::class, [
                'label' => 'Adresse',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Veuillez entrer l\'adresse.']),
                    new Assert\Length([
                        'max' => 255,
                        'maxMessage' => 'L\'adresse ne peut pas dépasser {{ limit }} caractères.'
                    ]),
                ],
            ])
            ->add('nbrePoste', NumberType::class, [
                'label' => 'Nombre de postes',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Veuillez entrer le nombre de postes.']),
                    new Assert\GreaterThan([
                        'value' => 0,
                        'message' => 'Veuillez entrer un nombre de postes positif.'
                    ]),
                ],
            ])
            ->add('typeEmploi', ChoiceType::class, [
                'label' => 'Type d\'emploi',
                'choices' => [
                    'Temps plein' => 'Temps plein',
                    'Temps partiel' => 'Temps partiel',
                    'Freelance' => 'Freelance',
                    'Stage' => 'Stage',
                ],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Veuillez sélectionner un type d\'emploi.']),
                ],
            ])
            ->add('experience', TextType::class, [
                'label' => 'Expérience',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Veuillez entrer l\'expérience requise.']),
                    new Assert\Length([
                        'max' => 255,
                        'maxMessage' => 'L\'expérience ne peut pas dépasser {{ limit }} caractères.'
                    ]),

                    
                ],
            ])
            ->add('niveauEtude', ChoiceType::class, [
                'label' => 'Niveau d\'étude',
                'choices' => [
                    'Sans diplôme' => 'Sans diplôme',
                    'Bac' => 'Bac',
                    'Bac+2' => 'Bac+2',
                    'Bac+3' => 'Bac+3',
                    'Bac+5' => 'Bac+5',
                    'Doctorat' => 'Doctorat',
                ],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Veuillez sélectionner un niveau d\'étude.']),
                ],
            ])
            ->add('renumeration', TextType::class, [
                'label' => 'Rémunération',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Veuillez entrer la rémunération.']),
                    new Assert\Length([
                        'max' => 255,
                        'maxMessage' => 'La rémunération ne peut pas dépasser {{ limit }} caractères.'
                    ]),
                ],
            ])
            ->add('langue', ChoiceType::class, [
                'label' => 'Langues requises',
                'choices' => [
                    'Français' => 'Français',
                    'Anglais' => 'Anglais',
                    'Arabe' => 'Arabe',
                    'Espagnol' => 'Espagnol',
                    'Allemand' => 'Allemand',
                    'Italien' => 'Italien',
                ],
                'multiple' => true,
                'expanded' => true,
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Veuillez sélectionner au moins une langue.']),
                ],
            ])
            ->add('genre', ChoiceType::class, [
                'label' => 'Genre',
                'choices' => [
                    'Homme' => 'Homme',
                    'Femme' => 'Femme',
                    'Non spécifié' => 'Non spécifié',
                ],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Veuillez sélectionner un genre.']),
                ],
            ])
            ->add('DescriptionPoste', TextareaType::class, [
                'label' => 'Description du poste',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Veuillez entrer la description du poste.']),
                    new Assert\Length([
                        'max' => 1000,
                        'maxMessage' => 'La description du poste ne peut pas dépasser {{ limit }} caractères.'
                    ]),
                ],
            ])
            ->add('exigence', TextareaType::class, [
                'label' => 'Exigences',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Veuillez entrer les exigences du poste.']),
                    new Assert\Length([
                        'max' => 1000,
                        'maxMessage' => 'Les exigences ne peuvent pas dépasser {{ limit }} caractères.'
                    ]),
                ],
            ])
            ->add('typeContrat', ChoiceType::class, [
                'label' => 'Type de contrat',
                'choices' => [
                    'CDI' => 'CDI',
                    'CDD' => 'CDD',
                    'Intérim' => 'Intérim',
                    'Stage' => 'Stage',
                ],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Veuillez sélectionner un type de contrat.']),
                ],
            ])
            ->add('tel', TextType::class, [
                'label' => 'Téléphone',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Veuillez entrer un numéro de téléphone valide.']),
                    new Assert\Regex([
                        'pattern' => '/^[0-9]{8}$/',
                        'message' => 'Veuillez entrer un numéro de téléphone valide (+216 suivi de 8 chiffres).'
                    ]),
                ],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Veuillez entrer un email valide.']),
                    new Assert\Email(['message' => 'Veuillez entrer un email valide (ex: contact@entreprise.com).']),
                ],
            ])
            
               ->add('remove_logo', CheckboxType::class, [
        'label' => 'Supprimer le logo actuel',
        'required' => false,
        'mapped' => false,
    ]);
            
            ;

        $builder->get('langue')
            ->addModelTransformer(new \Symfony\Component\Form\CallbackTransformer(
                function ($languesAsString) {
                    return $languesAsString ? explode(', ', $languesAsString) : [];
                },
                function ($languesAsArray) {
                    return is_array($languesAsArray) ? implode(', ', $languesAsArray) : '';
                }
            ));
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Offre::class,
        ]);
    }
}