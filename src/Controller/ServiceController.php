<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ServiceController extends AbstractController
{
    #[Route('/showService/{name}', name: 'showService')]
    public function showService(string $name): Response
    {
        return $this->render('service/index.html.twig', [
            'name' => $name,
        ]);
    }

    #[Route('/goToIndex', name: 'goToIndex')]
    public function goToIndex(): Response
    {
        // Redirection vers la méthode index() de HomeController
        return $this->redirectToRoute('home');
    }
}