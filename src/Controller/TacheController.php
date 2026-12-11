<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Repository\StatutRepository;
use App\Security\Voter\ProjetVoter;
use App\Form\TacheType;
use App\Entity\Projet;
use App\Entity\Tache;
use Doctrine\ORM\EntityManagerInterface;

class TacheController extends AbstractController
{

    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    #[Route('/projets/{id}/taches/ajouter', name: 'app_tache_add')]
    #[IsGranted(ProjetVoter::ACCES_PROJET, 'projet')]
    public function ajouterTache(Projet $projet, Request $request): Response
    {
        if ($projet->isArchive()) {
            return $this->redirectToRoute('app_projets');
        }

        $tache = new Tache();

        $form = $this->createForm(TacheType::class, $tache, ['projet' => $projet]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $tache->setProjet($projet);
            $this->entityManager->persist($tache);
            $this->entityManager->flush();

            return $this->redirectToRoute('app_projet', ['id' => $projet->getId()]);
        }

        return $this->render('tache/nouveau.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/taches/{id}/supprimer', name: 'app_tache_delete')]
    #[IsGranted(ProjetVoter::ACCES_TACHE, 'tache')]
    public function supprimerTache(Tache $tache): Response
    {
        $projet = $tache->getProjet();

        if (!$projet || $projet->isArchive()) {
            return $this->redirectToRoute('app_projets');
        }

        $this->entityManager->remove($tache);
        $this->entityManager->flush();

        return $this->redirectToRoute('app_projet', ['id' => $projet->getId()]);
    }


    #[Route('/taches/{id}', name: 'app_tache')]
    #[IsGranted(ProjetVoter::ACCES_TACHE, 'tache')]
    public function tache(Tache $tache, Request $request): Response
    {
        $projet = $tache->getProjet();

        if (!$projet || $projet->isArchive()) {
            return $this->redirectToRoute('app_projets');
        }

        $form = $this->createForm(TacheType::class, $tache, ['projet' => $projet]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();

            return $this->redirectToRoute('app_projet', ['id' => $projet->getId()]);
        }

        return $this->render('tache/tache.html.twig', [
            'form' => $form->createView(),
            'tache' => $tache,
        ]);
    }
}
