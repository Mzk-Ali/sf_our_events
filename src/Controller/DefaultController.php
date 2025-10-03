<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DefaultController extends AbstractController
{
    #[Route('/', name: 'default_home', methods: ['GET'])]
    public function home()
    {

        return $this->render(view: 'default/home.html.twig');
    }

    /**
     * Page catégorie des évènements
     * ex. https://localhost:8000/categorie/sport
     * ex. https://localhost:8000/categorie/concert
     * @return Response
     */
    #[Route('/categorie/{type}', name: 'default_category', methods: ['GET'])]
    public function category($type)
    {
        return $this->render(view: 'default/category.html.twig', [
            'type' => $type,
        ]);
    }

    /**
     * Page pour afficher un évènement
     * ex. https://localhost:8000/{param:category}/{param:titre}_{param:id}
     * ex. https://localhost:8000/spectacle/week-end-raclette-a-baggersee_875456
     * @return Response
     */
    #[Route('/{category}/{title}_{id}', name: 'default_event', methods: ['GET'])]
    public function event($category, $title, $id)
    {
        return new Response(content: "
            <h1>Catégorie : $category,
                <br> Titre : $title,
                <br> Id : $id
            </h1>
        ");
    }
}
