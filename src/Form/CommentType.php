<?php

namespace App\Form;

use App\Entity\Comment;
use App\Entity\Joueur;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class CommentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('content', TextareaType::class,[
                "label" => "nouveau commentaire ...",
                "constraints" => [new NotBlank()]
            ])
             ->add("save", SubmitType::class, ["label" => "Publier"]);
        //     ->add('isApproved')
        //     ->add('createdAt', null, [
        //         'widget' => 'single_text',
        //     ])
        //     ->add('updatedAt', null, [
        //         'widget' => 'single_text',
        //     ])
        //     ->add('author', EntityType::class, [
        //         'class' => User::class,
        //         'choice_label' => 'id',
        //     ])
        //     ->add('joueur', EntityType::class, [
        //         'class' => Joueur::class,
        //         'choice_label' => 'id',
        //     ])
        // ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Comment::class,
        ]);
    }
}
