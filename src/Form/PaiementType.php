<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class PaiementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('moyenPaiement', ChoiceType::class, [
                'label' => 'Moyen de paiement',
                'choices' => [
                    'Carte bancaire' => 'carte_bancaire',
                    'Virement bancaire' => 'virement',
                    'Prélèvement automatique' => 'prelevement',
                    'Espèces' => 'especes',
                    'Chèque' => 'cheque',
                ],
                'attr' => [
                    'class' => 'form-select',
                ],
                'placeholder' => 'Sélectionner un moyen de paiement...',
                'constraints' => [
                    new Assert\NotBlank(),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}
