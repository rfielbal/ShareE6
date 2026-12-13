<?php

namespace App\Form;

use App\Entity\Fichier;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PartageFichierType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $amis = $builder->getData()->getUser()->getAccepter();
        $builder
            ->add('destinataires', EntityType::class, [
                'class' => User::class,
                // Symfony refuse aussi un identifiant envoyé hors de cette liste.
                'choices' => $amis->filter(fn (User $ami) => $ami->isActif()),
                'choice_label' => fn (User $ami) => $ami->getPrenom().' '.$ami->getNom().' ('.$ami->getEmail().')',
                'label' => 'Mes amis',
                'multiple' => true,
                'expanded' => true,
                'required' => false,
            ])
            ->add('enregistrer', SubmitType::class, ['label' => 'Enregistrer le partage']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Fichier::class]);
    }
}
