<?php

namespace App\Controller;

use App\Entity\Movie;
use App\Form\MovieType;
use App\Repository\MovieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MovieController extends AbstractController
{
    // Liste tous les films
    #[Route('/movies', name: 'app_movies')]
    public function index(MovieRepository $movieRepository): Response
    {
        $movies = $movieRepository->findAll();
        
        return $this->render('movie/index.html.twig', [
            'movies' => $movies,
        ]);
    }

    // Formulaire de création d'un film
    #[Route('/movies/new', name: 'app_movie_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $movie = new Movie();
        $form = $this->createForm(MovieType::class, $movie);
        
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($movie);
            $em->flush();
            
            $this->addFlash('success', 'Film ajouté avec succès !');
            
            return $this->redirectToRoute('app_movies');
        }
        
        return $this->render('movie/new.html.twig', [
            'form' => $form,
        ]);
    }

    // Affiche un film
    #[Route('/movies/{id}', name: 'app_movie_show')]
    public function show(Movie $movie): Response
    {
        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
        ]);
    }
}