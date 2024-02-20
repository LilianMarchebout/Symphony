<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/magasin', name: 'magasin')]
class MagasinController extends AbstractController
{
    #[Route(
        '/valeur-stock/{id}',
        name: '_valeur-stock',
        requirements: [
            'id' => '[1-9]\d*',
        ],
    )]
    public function valeurStockAction(int $id) : Response {

        $results = array (
            'result' => 3.14*$id,
        );
        return $this->render('Magasin/valeurStock.html.twig', $results);
    }


    #[Route(
        '/stock/{id}/{valinf}/{valsup}',
        name: '_valeur-stock',
        requirements: [
            'id' => '[1-9]\d*',
        ],
        defaults: [
            'valinf' => 0,
            'valsup' => -1,
        ],
    )]
    public function stockAction(int $id, int $valinf, int $valsup) : Response {

        // liste fictive en attendant l'interrogation de la base de données
        $produits = array(
            [ 'denomination' => 'marteau',   'quantite' => 37, 'prixUnitaire' => 22 ],
            [ 'denomination' => 'tournevis', 'quantite' => 12, 'prixUnitaire' => 24 ],
            [ 'denomination' => 'perçeuse',  'quantite' => 8,  'prixUnitaire' => 258 ],
        );
        $args = array(
            'id' => $id,
            'valinf' => $valinf,
            'valsup' => $valsup,
            'produits' => $produits,
        );

        return $this->render('Magasin/stock.html.twig', $produit);
    }
}