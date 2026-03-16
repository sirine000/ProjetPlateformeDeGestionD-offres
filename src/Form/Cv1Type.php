<?php
namespace App\Form;

use App\Entity\Cv;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class Cv1Type extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
      
            ->add('posteRerchercher', TextType::class, [
                'label' => 'Poste recherché',
                'attr' => ['class' => 'form-control rounded-3'],
            ])
            ->add('TypeEmploi', ChoiceType::class, [
                'label' => 'Type d\'emploi',
                'choices' => ['Temps plein' => 'Temps plein', 'Temps partiel' => 'Temps partiel'],
                'attr' => ['class' => 'form-select rounded-3'],
            ])
            ->add('adresse', TextType::class, [
                'label' => 'Adresse',
                'attr' => ['class' => 'form-control rounded-3'],
            ])
            ->add('tel', TextType::class, [
                'label' => 'Téléphone',
                'attr' => ['class' => 'form-control rounded-3'],
            ])
            ->add('descriptionPoste', TextareaType::class, [
                'label' => 'Description du poste',
                'attr' => ['class' => 'form-control rounded-3', 'rows' => 5],
            ])
            ->add('experiences', CollectionType::class, [
                'entry_type' => ExperienceType::class, // Assume this exists
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
                'label' => 'Expériences',
            ])
            ->add('educations', CollectionType::class, [
                'entry_type' => EducationType::class, // Assume this exists
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
                'label' => 'Éducations',
            ])
            ->add('langue', TextType::class, [
                'label' => 'Langues',
                'attr' => ['class' => 'form-control rounded-3'],
            ])
            ->add('loisirs', TextType::class, [
                'label' => 'Loisirs',
                'attr' => ['class' => 'form-control rounded-3'],
            ])
            ->add('photoFile', FileType::class, [
                'label' => 'Photo de profil',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new File([
                        'maxSize' => '2M',
                        'mimeTypes' => ['image/jpeg', 'image/png', 'image/gif'],
                        'mimeTypesMessage' => 'Veuillez uploader une image valide (JPEG, PNG, GIF).',
                    ]),
                ],
                'attr' => ['class' => 'form-control rounded-3', 'onchange' => 'previewImage(this)'],
            ])
            ->add('removePhoto', CheckboxType::class, [
                'label' => 'Supprimer la photo actuelle',
                'mapped' => false,
                'required' => false,
            ]);

        // Add other fields if present in your Cv entity
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Cv::class,
        ]);
    }
}