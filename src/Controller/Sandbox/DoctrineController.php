<?php

namespace App\Controller\Sandbox;

use App\Entity\Sandbox\Film;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;

#[Route('/sandbox/doctrine', name: 'sandbox_doctrine')]
class DoctrineController extends AbstractController
{
    #[Route('/', name: '')]
    public function index(): JsonResponse
    {
        return $this->json([
            'message' => 'Welcome to your new controller!',
            'path' => 'src/Controller/Sandbox/DoctrineController.php',
        ]);
    }

    #[Route('/list', name: '_list')]
    public function listAction(EntityManagerInterface $em): Response
    {
        $filmRepo = $em->getRepository(Film::class);
        $films = $filmRepo->findAll();
        $args = array (
            'films' => $films,
        );
        return $this->render('Sandbox/Doctrine/list.html.twig', $args);
    }

    #[Route('/view/{id}', name: '_view', requirements: ['id' => '[1-9]\d*'])]
    public function viewAction(int $id, EntityManagerInterface $em): Response
    {
        $filmRepo = $em->getRepository(Film::class);
        $film = $filmRepo->find($id);

        $args = array (
            'film' => $film,
            'id' => $id,
        );
        return $this->render('Sandbox/Doctrine/view.html.twig', $args);
    }

    #[Route(
        '/delete/{id}',
        name: '_delete',
        requirements: ['id' => '[1-9]\d*'],
    )]
    public function deleteAction(int $id, EntityManagerInterface $em): Response
    {

        $filmRepo = $em->getRepository(Film::class);
        $film = $filmRepo->find($id);
        if (is_null(($film))) {
            $this->addFlash('info', 'suppression film ' . $id . ' echec');
            throw new NotFoundHttpException('film ' . $id . ' inconnu');
        }
        $em->remove($film);
        $em->flush();
        $this->addFlash('info', 'suppression film ' . $id . ' reussie');

        return $this->redirectToRoute('sandbox_doctrine_list');
    }

    #[Route('/ajoutendur', name:'_ajoutendur')]
    public function ajouterendurAction(EntityManagerInterface $em) : Response
    {
        $film = new Film();
        $film
            ->setTitre('Le grand bleu')
            ->setAnnee(1988)
            ->setPrix(9.99)
            ->setQuantite(88);
        dump($film);

        $em->persist($film);
        $em->flush();
        dump($film);

        return $this->redirectToRoute('sandbox_doctrine_view', ['id' => $film->getId()]);
    }

    #[Route('/modifierendur', name: '_modifierendur')]
    public function modifierendurAction(EntityManagerInterface $em): Response
    {
        $id = 2;
        $filmRepository = $em->getRepository(Film::class);
        $film = $filmRepository->find($id);
        // normalement il faut tester si $film est null
        $film
            ->setPrix(15.98)
            ->setQuantite($film->getQuantite() + 10);

        //$em->persist($film);   // inutile, c'est automatiqe
        $em->flush();            // ne pas oublier sinon rien ne se passe

        return $this->redirectToRoute('sandbox_doctrine_view', ['id' => $film->getId()]);
    }

    #[Route('/effacerendur', name:'_effacerendur')]
    public function effacerendurAction(EntityManagerInterface $em) : Response
    {
        $id = 3;
        $filmRepo = $em->getRepository(Film::class);
        $film = $filmRepo->find($id);

        $em->remove($film);
        $em->flush();

        return $this->redirectToRoute('sandbox_doctrine_list');
    }

}
