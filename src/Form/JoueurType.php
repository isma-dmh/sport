<?php

namespace App\Form;

use App\Entity\Joueur;
use App\Enum\Poste;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vich\UploaderBundle\Form\Type\VichImageType;

class JoueurType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('lastname',TextType::class,[
                "label" => "playerForm.lastname"
            ])
            ->add('firstname',TextType::class,[
                "label" => "playerForm.firstname"
            ])
            ->add('date_of_birth', null, [
                'widget' => 'single_text',
                "label" => "playerForm.dateOfBirth"
            ])
            ->add('poste', EnumType::class, [
                'class' => Poste::class,
                'label' => 'playerForm.position',
            ])
            ->add('equipe', TextType::class, ["label" => "playerForm.team"] )
            ->add('imageFile',VichImageType::class,[
                "required"=>false,
                "allow_delete" => true,
                "delete_label" => "Supprimer l'image du joueur",
                "download_uri" => true,
                "image_uri" => true,
                "asset_helper" => true,
                "imagine_pattern" => "avatar_thumbnail"
            ])
            ->add("save", SubmitType::class, ["label" => "playerForm.save"])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Joueur::class,
        ]);
    }
}
