<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;

class registrationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
    //   $builder
    //         ->add('email', EmailType::class, [
    //             'label' => 'Adresse Email',
    //             'attr' => [
    //                 'placeholder' => 'Adresse Email',
    //             ],
    //         ])
    //         ->add('password', PasswordType::class, [
    //             'label' => 'Mot de passe',
    //             'attr' => [
    //                 'placeholder' => 'Mot de passe',
    //             ],
    //         ])
    //         ->add('submit', SubmitType::class, [
    //             'label' => 'Se connecter',
    //             'attr' => ['class' => 'btn btn-primary formbutton'],
    //         ]);
    // }

  
    }
}
