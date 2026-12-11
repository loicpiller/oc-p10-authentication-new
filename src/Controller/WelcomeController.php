<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class WelcomeController extends AbstractController
{
    #[Route('/bienvenue', name: 'app_welcome')]
    public function welcome(): Response
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_projets');
        }

        return $this->render('auth/welcome.html.twig');
    }
}
