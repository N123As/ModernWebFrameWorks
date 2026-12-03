<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class GarageController extends AbstractController
{
    /**
     * @return Response
     */
    #[Route('/',name: 'home',methods: ['GET'])]
    #[Route('/garage',name: 'garage',methods: ['GET'])]
    public function index(): Response { return $this->render('garage/index.html.twig'); }
}