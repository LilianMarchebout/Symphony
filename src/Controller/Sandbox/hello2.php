<?php

namespace App\Controller\Sandbox;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class hello2 extends AbstractController
{
    #[Route('/sandbox/overview/hello2', name: 'sandbox_overview_hello2')]
    public function indexAction() : Response {
        return new Response('<body>Hello World number 2 !</body>');
    }
}
