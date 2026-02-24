<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use App\Entity\User;
//use Symfony\Component\Security\Http\Attribute\IsGranted;

final class HomePageController extends AbstractController
{
    #[Route('/', name: 'app_home_page')]
    //#[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function index(/*#[CurrentUser] ?User $user*/): Response
    {

        $listeNoms = ['Nom1, Nom2, Nom3'];
        $age = 24;
        return $this->render('home_page/index.html.twig', [
            'controller_name' => 'HomePageController',
            'lesNoms' => $listeNoms,
            'age' => $age
            
        ]);
    }

    
}
