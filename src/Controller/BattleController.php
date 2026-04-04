<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\UserRepository;
use App\Service\BattleSessionManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BattleController extends AbstractController
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly BattleSessionManager $battleSessionManager,
    ) {
    }

    #[Route('/bataille', name: 'app_battle', methods: ['GET'])]
    public function index(Request $request): Response
    {
        $session = $request->getSession();
        $ids = $this->userRepository->findAllPublicUserIds();
        $this->battleSessionManager->ensureInitialized($session, $ids);

        $vm = $this->battleSessionManager->buildViewModel($session, $this->userRepository);

        return $this->render('battle/index.html.twig', $vm);
    }

    #[Route('/bataille/voter', name: 'app_battle_vote', methods: ['POST'])]
    public function vote(Request $request): Response
    {
        $token = $request->request->getString('_token');
        if (!$this->isCsrfTokenValid('battle_vote', $token)) {
            $this->addFlash('error', 'Session expirée ou jeton invalide. Réessaie.');

            return $this->redirectToRoute('app_battle');
        }

        $winnerId = $request->request->getInt('winner_id');
        if ($winnerId <= 0) {
            $this->addFlash('error', 'Choix invalide.');

            return $this->redirectToRoute('app_battle');
        }

        $session = $request->getSession();
        $code = $this->battleSessionManager->recordVote($session, $winnerId);

        if (!\in_array($code, ['ok', 'ok_champion'], true)) {
            $this->addFlash('error', match ($code) {
                'no_active_duel' => 'Aucun duel en cours. Recharge la page.',
                'invalid_duel' => 'Ce duel n’existe plus.',
                'winner_not_in_duel' => 'Ce profil ne fait pas partie du duel affiché.',
                default => 'Impossible d’enregistrer ton choix.',
            });

            return $this->redirectToRoute('app_battle');
        }

        if ('ok_champion' === $code) {
            $this->addFlash('success', 'Tournoi terminé : tu as désigné ton champion.');
        }

        return $this->redirectToRoute('app_battle');
    }

    #[Route('/bataille/recommencer', name: 'app_battle_restart', methods: ['POST'])]
    public function restart(Request $request): Response
    {
        $token = $request->request->getString('_token');
        if (!$this->isCsrfTokenValid('battle_restart', $token)) {
            $this->addFlash('error', 'Session expirée ou jeton invalide. Réessaie.');

            return $this->redirectToRoute('app_battle');
        }

        $session = $request->getSession();
        $this->battleSessionManager->restart($session);
        $ids = $this->userRepository->findAllPublicUserIds();
        $this->battleSessionManager->initialize($session, $ids);

        $this->addFlash('success', 'Nouveau tournoi lancé avec les profils actuels.');

        return $this->redirectToRoute('app_battle');
    }
}
