<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\ChatMessage;
use App\Entity\ChatRoom;
use App\Entity\User;
use App\Repository\ChatMessageRepository;
use App\Repository\ChatRoomRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/communaute')]
#[IsGranted('ROLE_USER')]
final class CommunityController extends AbstractController
{
    private const TITLE_MAX = 200;

    private const BODY_MAX = 5000;

    public function __construct(
        private readonly ChatRoomRepository $chatRoomRepository,
        private readonly ChatMessageRepository $chatMessageRepository,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    #[Route('', name: 'app_community', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('community/index.html.twig', [
            'rooms' => $this->chatRoomRepository->findAllNewestFirst(),
        ]);
    }

    #[Route('/salon/nouveau', name: 'app_community_room_create', methods: ['POST'])]
    public function createRoom(Request $request): Response
    {
        $token = $request->request->getString('_token');
        if (!$this->isCsrfTokenValid('community_create_room', $token)) {
            $this->addFlash('error', 'Session expirée ou jeton invalide. Réessaie.');

            return $this->redirectToRoute('app_community');
        }

        $title = trim($request->request->getString('title'));
        if ('' === $title || mb_strlen($title) > self::TITLE_MAX) {
            $this->addFlash('error', 'Titre obligatoire (2 à '.self::TITLE_MAX.' caractères).');

            return $this->redirectToRoute('app_community');
        }

        $actor = $this->getUser();
        if (!$actor instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $room = (new ChatRoom())
            ->setTitle($title)
            ->setCreatedBy($actor)
            ->setCreatedAt(new \DateTimeImmutable());

        $this->entityManager->persist($room);
        $this->entityManager->flush();

        $this->addFlash('success', 'Salon « '.$title.' » créé.');

        return $this->redirectToRoute('app_community_room', ['id' => $room->getId()]);
    }

    #[Route('/salon/{id<\d+>}', name: 'app_community_room', methods: ['GET'])]
    public function room(int $id): Response
    {
        $room = $this->chatRoomRepository->find($id);
        if (!$room instanceof ChatRoom) {
            throw $this->createNotFoundException();
        }

        return $this->render('community/room.html.twig', [
            'room' => $room,
            'messages' => $this->chatMessageRepository->findByRoomOrdered($room),
        ]);
    }

    #[Route('/salon/{id<\d+>}/message', name: 'app_community_message', methods: ['POST'])]
    public function postMessage(Request $request, int $id): Response
    {
        $room = $this->chatRoomRepository->find($id);
        if (!$room instanceof ChatRoom) {
            throw $this->createNotFoundException();
        }

        $token = $request->request->getString('_token');
        if (!$this->isCsrfTokenValid('community_post_message', $token)) {
            $this->addFlash('error', 'Session expirée ou jeton invalide. Réessaie.');

            return $this->redirectToRoute('app_community_room', ['id' => $id]);
        }

        $body = trim($request->request->getString('body'));
        if ('' === $body) {
            $this->addFlash('error', 'Message vide.');

            return $this->redirectToRoute('app_community_room', ['id' => $id]);
        }

        if (mb_strlen($body) > self::BODY_MAX) {
            $this->addFlash('error', 'Message trop long (max '.self::BODY_MAX.' caractères).');

            return $this->redirectToRoute('app_community_room', ['id' => $id]);
        }

        $actor = $this->getUser();
        if (!$actor instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $message = (new ChatMessage())
            ->setRoom($room)
            ->setAuthor($actor)
            ->setBody($body)
            ->setCreatedAt(new \DateTimeImmutable());

        $this->entityManager->persist($message);
        $this->entityManager->flush();

        return $this->redirectToRoute('app_community_room', ['id' => $id]);
    }
}
