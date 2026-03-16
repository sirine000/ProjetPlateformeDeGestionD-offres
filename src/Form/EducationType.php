<?php
namespace App\Form;

use App\Entity\Education;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EducationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('specialite', TextType::class, ['label' => 'Spécialité'])
            ->add('ecole', TextType::class, ['label' => 'École'])
            ->add('dateDebut', DateType::class, ['widget' => 'single_text', 'label' => 'Date de début'])
            ->add('dateFin', DateType::class, ['widget' => 'single_text', 'label' => 'Date de fin'])
// Dans EducationType.php
            ->add('diplome', ChoiceType::class, [
            'label' => 'Diplôme',
            'choices' => [
                'Baccalauréat' => 'baccalaureat',
                'BTS' => 'bts',
                'DUT' => 'dut',
                'Licence' => 'licence',
                'Master' => 'master',
                'Doctorat' => 'doctorat',
                'Autre' => 'other',
            ],
            'attr' => ['class' => 'form-control'],
            'required' => false, // Adjust based on your needs
        ]); }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Education::class,
        ]);
    }
}