<?php

namespace App\Form;

use App\Entity\Appareil;
use App\Entity\Lieu;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class AppareilType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('lieu', EntityType::class, [
                'class' => Lieu::class,
                'choice_label' => 'nom',
                'label' => 'Lieu',
                'attr' => [
                    'class' => 'form-select',
                ],
                'placeholder' => 'Sélectionner un lieu...',
                'constraints' => [
                    new Assert\NotBlank(),
                ],
            ])
            ->add('nom', TextType::class, [
                'label' => 'Nom de l\'appareil',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex: Climatisation salon'
                ],
                'constraints' => [
                    new Assert\NotBlank(),
                ],
            ])
            ->add('type', ChoiceType::class, [
                'label' => 'Type',
                'choices' => [
                    'Climatisation' => 'climatisation',
                    'Chauffage' => 'chauffage',
                    'Éclairage' => 'eclairage',
                    'Électroménager' => 'electromenager',
                    'Multimédia' => 'multimedia',
                    'Autre' => 'autre',
                ],
                'attr' => [
                    'class' => 'form-select',
                ],
                'placeholder' => 'Choisir un type...',
                'constraints' => [
                    new Assert\NotBlank(),
                ],
            ])
            ->add('puissance', NumberType::class, [
                'label' => 'Puissance (Watts)',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex: 1500',
                    'step' => '0.01',
                ],
            ])
            ->add('consommationHoraire', NumberType::class, [
                'label' => 'Consommation horaire (kWh)',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex: 1.5',
                    'step' => '0.01',
                ],
            ])
            ->add('localisation', TextType::class, [
                'label' => 'Localisation',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex: Salon, Cuisine, Chambre'
                ],
            ])
            ->add('estProgrammable', CheckboxType::class, [
                'label' => 'Appareil programmable',
                'required' => false,
                'attr' => [
                    'class' => 'form-check-input',
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Appareil::class,
        ]);
    }
}
