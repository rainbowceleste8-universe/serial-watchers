<?php

namespace App\Controller;

use App\Entity\Director;
use App\Form\DirectorType;
use App\Repository\DirectorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DirectorController extends AbstractController
{
    // Liste tous les réalisateurs
    #[Route('/directors', name: 'app_directors')]
    public function index(DirectorRepository $directorRepository): Response
    {
        $directors = $directorRepository->findAll();
        
        return $this->render('director/index.html.twig', [
            'directors' => $directors,
        ]);
    }

    // Formulaire de création d'un réalisateur
    #[Route('/directors/new', name: 'app_director_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $director = new Director();
        $form = $this->createForm(DirectorType::class, $director);
        
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($director);
            $em->flush();
            
            $this->addFlash('success', 'Réalisateur ajouté avec succès !');
            
            return $this->redirectToRoute('app_directors');
        }
        
        return $this->render('director/new.html.twig', [
            'form' => $form,
        ]);
    }

    // Affiche un réalisateur et ses films
    #[Route('/directors/{id}', name: 'app_director_show')]
    public function show(Director $director): Response
    {
        return $this->render('director/show.html.twig', [
            'director' => $director,
        ]);
    }
}