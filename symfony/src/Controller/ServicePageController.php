<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ServicePageController extends AbstractController
{
    /**
     * @return Response
     */
    #[Route('/services',name: 'service_page',methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('service/index.html.twig');
    }
}
