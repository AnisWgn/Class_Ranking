<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Config\UserMenu;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGeneratorInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\User\UserInterface;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
final class DashboardController extends AbstractDashboardController
{
    public function __construct(
        private readonly AdminUrlGeneratorInterface $adminUrlGenerator,
    ) {
    }

    /**
     * Évite la page « Welcome to EasyAdmin » : on ouvre directement la liste des articles
     * (menu latéral + contenu utile).
     */
    public function index(): Response
    {
        $url = $this->adminUrlGenerator
            ->setDashboard(self::class)
            ->setController(ArticleCrudController::class)
            ->setAction(Action::INDEX)
            ->generateUrl();

        return $this->redirect($url);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Class Ranking — Administration');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Tableau de bord', 'fa fa-home');

        yield MenuItem::section('Contenu');
        yield MenuItem::linkTo(ArticleCrudController::class, 'Articles', 'fa fa-newspaper');
        yield MenuItem::linkTo(MediaCrudController::class, 'Médias', 'fa fa-image');
        yield MenuItem::linkTo(ScoringFactorCrudController::class, 'Facteurs de notation', 'fa fa-scale-balanced');
        yield MenuItem::linkTo(LexiconEntryCrudController::class, 'Lexique', 'fa fa-book');

        yield MenuItem::section('Communauté');
        yield MenuItem::linkTo(ChatRoomCrudController::class, 'Salons de chat', 'fa fa-comments');
        yield MenuItem::linkTo(ChatMessageCrudController::class, 'Messages de chat', 'fa fa-comment-dots');

        yield MenuItem::section('Statistiques');
        yield MenuItem::linkTo(ArticleDailyViewCrudController::class, 'Vues par jour', 'fa fa-chart-line');

        yield MenuItem::section('Comptes');
        yield MenuItem::linkTo(UserCrudController::class, 'Utilisateurs', 'fa fa-user');

        if ($this->isGranted(User::ROLE_SUPER_ADMIN)) {
            yield MenuItem::section('Super admin');
            yield MenuItem::linkTo(AdminAuditLogCrudController::class, 'Journal d’audit', 'fa fa-clipboard-list');
        }

        yield MenuItem::section();
        yield MenuItem::linkToRoute('Site public', 'fa fa-external-link', 'app_home');
    }

    public function configureUserMenu(UserInterface $user): UserMenu
    {
        return parent::configureUserMenu($user)
            ->addMenuItems([
                MenuItem::linkToRoute('Retour au site', 'fa fa-house', 'app_home'),
            ]);
    }
}
