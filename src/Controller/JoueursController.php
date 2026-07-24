<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Entity\Joueur;
use App\Form\CommentType;
use App\Form\JoueurType;
use App\Form\SearchType;
use App\Model\SearchData;
use App\Repository\JoueurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

final class JoueursController extends AbstractController
{
    #[Route('/liste-joueurs', name: 'app_joueurs_index')]
    public function index(JoueurRepository $repository, TranslatorInterface $translator, Request $request): Response
    {
        if ($this->getUser()) {
            /**
             *  @var User
             */
            $user = $this->getUser();
            if (!$user->isVerified()) {
                $this->addFlash("info", $translator->trans("Your email address is not verified !"));
            }
        }

        $searchData = new SearchData();
        $form = $this->createForm(SearchType::class, $searchData);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $searchData->page = $request->query->getInt("page", 1);
            $joueurs = $repository->findBySearch($searchData);

            return $this->render("joueurs/index.html.twig", [
                "form" => $form->createView(),
                "joueurs" => $joueurs
            ]);
        }

        return $this->render('joueurs/index.html.twig', [
            "form" => $form->createView(),
            "joueurs" => $repository->findJoueurs($request->query->getInt("page", 1))
        ]);
    }

    #[Route('/show-joueur/{id}', name: 'app_joueurs_show')]
    public function show(JoueurRepository $repository, int $id, Request $request, EntityManagerInterface $em): Response
    {
        $joueur = $repository->find($id);

        $comment = new Comment();
        $comment->setJoueur($joueur);
        if ($this->getUser()) {
            $comment->setAuthor($this->getUser());
        }

        $form  = $this->createForm(CommentType::class, $comment);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($comment);
            $em->flush();
            $this->addFlash("success", "Votre commentaire a bien ete enregistrer. Il sera soumis a moderation dans les plus bref delais.");

            return $this->redirectToRoute("app_joueurs_show", ["id" => $id]);
        }
        return $this->render('joueurs/show.html.twig', ["joueur" => $joueur, "form" => $form->createView()]);
    }

    #[Route('/joueur/{id}/update', name: 'app_joueurs_edit')]
    public function edit(Joueur $joueur, Request $request, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        if ($this->getUser()) {
            if (!$this->getUser()->isVerified()) {
                $this->addFlash("error", $translator->trans("You must confirm your email to edit Player ! "));
                return $this->redirectToRoute("app_joueurs_index");
            } else if ($joueur->getUser()->getEmail() !== $this->getUser()->getEmail()) {
                $this->addFlash("error", $translator->trans("You must to be the user " . $joueur->getUser()->getEmail() . " to edit this Player !"));
                return $this->redirectToRoute("app_joueurs_index");
            }
        } else {
            $this->addFlash("error", $translator->trans("You must login to edit Player !"));
            return $this->redirectToRoute("app_login");
        }

        $form = $this->createForm(JoueurType::class, $joueur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $em->flush();
            $this->addFlash("success", $translator->trans("Le joueur a bien été modifie"));
            return $this->redirectToRoute("app_joueurs_show", ["joueur" => $joueur, "id" => $joueur->getId()]);
        }

        return $this->render('joueurs/edit.html.twig', [

            "joueur" => $joueur,
            "monForm" => $form

        ]);
    }

    #[Route('/create-joueurs', name: 'app_joueurs_create')]
    public function create(Request $request, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {

        if ($this->getUser()) {
            if (!$this->getUser()->isVerified()) {
                $this->addFlash("error", $translator->trans("You must confirm your email to create Player ! "));
                return $this->redirectToRoute("app_joueurs_index");
            }
        } else {
            $this->addFlash("error", $translator->trans("You must login to create Player !"));
            return $this->redirectToRoute("app_login");
        }

        $joueur = new Joueur;
        $form = $this->createForm(JoueurType::class, $joueur);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $joueur->setUser($this->getUser());
            $em->persist($joueur);
            $em->flush();
            $this->addFlash("success", "Le joueur " . $joueur->getLastname() . " " . $joueur->getFirstname() . "a bien ete creee");
            return $this->redirectToRoute("app_joueurs_index");
        }

        return $this->render("joueurs/create.html.twig", [

            "form" => $form

        ]);
    }

    #[Route('/joueur/{id}/delete', name: 'app_joueurs_delete')]
    public function delete(Joueur $joueur, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        if ($this->getUser()) {
            if (!$this->getUser()->isVerified()) {
                $this->addFlash("error", $translator->trans("You must confirm your email to delete Player ! "));
                return $this->redirectToRoute("app_joueurs_index");
            } else if ($joueur->getUser()->getEmail() !== $this->getUser()->getEmail()) {
                $this->addFlash("error", $translator->trans("You must to be the user " . $joueur->getUser()->getEmail() . " to delete this Player !"));
                return $this->redirectToRoute("app_joueurs_index");
            }
        } else {
            $this->addFlash("error", $translator->trans("You must login to delete Player !"));
            return $this->redirectToRoute("app_login");
        }

        $fullname = $joueur->getFirstname() . " " . $joueur->getLastname();
        $em->remove($joueur);
        $em->flush();
        $this->addFlash("info", "Le joueur " . $fullname . " a bien ete supprimee");
        return $this->redirectToRoute("app_joueurs_index");
    }
}
