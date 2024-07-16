<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Form\ServerType;
use App\Repository\ServerRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use App\Entity\Server;



#[Route('/server-management')]
class ServerController extends AbstractController
{
    #[Route('/servers', name: 'servers_index', methods: ['GET'])]
    public function index(ServerRepository $serverRepository): Response
    {
        $servers = $serverRepository->findAll();
        return $this->json($servers);
    }

    #[Route('/newserver', name: 'servers_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $entityManager): Response
    {
        $server = new Server();
        $form = $this->createForm(ServerType::class, $server);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($server);
            $entityManager->flush();

            return $this->json($server, Response::HTTP_CREATED);
        }

        return $this->json([
            'errors' => (string) $form->getErrors(true, false),
        ], Response::HTTP_BAD_REQUEST);
    }

    #[Route('/{id}', name: 'servers_show', methods: ['GET'])]
    public function show(Server $server): Response
    {
        return $this->json($server);
    }

    #[Route('/{id}', name: 'servers_update', methods: ['PUT', 'PATCH'])]
    public function update(Request $request, Server $server, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ServerType::class, $server);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->json($server);
        }

        return $this->json([
            'errors' => (string) $form->getErrors(true, false),
        ], Response::HTTP_BAD_REQUEST);
    }

    #[Route('/{id}', name: 'api_servers_delete', methods: ['DELETE'])]
    public function delete(Request $request, Server $server, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $server->getId(), $request->request->get('_token'))) {
            $entityManager->remove($server);
            $entityManager->flush();
        }

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }

}
