<?php

namespace App\Controller;

use App\Entity\Employe;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    private const STATUT_PAR_DEFAUT = 'CDI';

    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher,
        private Security $security,
    ) {
    }

    #[Route('/inscription', name: 'app_register')]
    public function register(Request $request): Response
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_projets');
        }

        $employe = (new Employe())
            ->setStatut(self::STATUT_PAR_DEFAUT)
            ->setDateArrivee(new \DateTimeImmutable('today', new \DateTimeZone('Europe/Paris')));

        $form = $this->createForm(RegistrationFormType::class, $employe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();
            \assert(\is_string($plainPassword));

            $employe->setPassword($this->passwordHasher->hashPassword($employe, $plainPassword));

            $this->entityManager->persist($employe);
            $this->entityManager->flush();

            $this->security->login($employe, 'form_login', 'main');

            return $this->redirectToRoute('app_projets');
        }

        return $this->render('auth/register.html.twig', [
            'registrationForm' => $form,
        ]);
    }
}
