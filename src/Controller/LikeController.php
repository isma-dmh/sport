<?php

namespace App\Controller;

use App\Entity\Joueur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


final class LikeController extends AbstractController
{
    #[Route("/like/joueur/{id}", name: "like.joueur")]
    public function like(Joueur $joueur, EntityManagerInterface $em): Response
    {

        $user = $this->getUser();

        if ($joueur->isLikedByUser($user)) {
            $joueur->removeLike($user);
            $em->flush();

            return $this->json([
                "message" => "Le like a ete supprime.",
                 "nbLike" => $joueur->howManyLikes()
                 ]);
        }

        $joueur->addLike($user);
        $em->flush();

        return $this->json([
            "message" => "Le like a ete ajoute.",
            "nbLike" => $joueur->howManyLikes()
            ]);
    }
}
