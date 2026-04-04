<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\AdminAuditLog;
use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\ChoiceFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\DateTimeFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\TextFilter;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * @extends AbstractCrudController<AdminAuditLog>
 */
#[IsGranted(User::ROLE_SUPER_ADMIN)]
final class AdminAuditLogCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return AdminAuditLog::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Entrée de journal')
            ->setEntityLabelInPlural('Journal d’audit (admin)')
            ->setDefaultSort(['createdAt' => 'DESC'])
            ->setPaginatorFetchJoinCollection(true);
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions
            ->disable(Action::NEW, Action::EDIT, Action::DELETE, Action::BATCH_DELETE);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(DateTimeFilter::new('createdAt', 'Date / heure'))
            ->add(ChoiceFilter::new('action', 'Action')->setChoices([
                'Création' => AdminAuditLog::ACTION_CREATE,
                'Modification' => AdminAuditLog::ACTION_UPDATE,
                'Suppression' => AdminAuditLog::ACTION_DELETE,
            ]))
            ->add(TextFilter::new('entityShortName', 'Type d’entité'))
            ->add(TextFilter::new('entityLabel', 'Libellé cible'))
            ->add(TextFilter::new('actorEmail', 'E-mail acteur'));
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id');
        yield DateTimeField::new('createdAt', 'Quand');
        yield TextField::new('action', 'Action')->formatValue(static function (mixed $v, mixed $_entity): string {
            return match ($v) {
                AdminAuditLog::ACTION_CREATE => 'Création',
                AdminAuditLog::ACTION_UPDATE => 'Modification',
                AdminAuditLog::ACTION_DELETE => 'Suppression',
                default => (string) $v,
            };
        });
        yield TextField::new('entityShortName', 'Entité');
        yield TextField::new('entityId', 'ID cible');
        yield TextField::new('entityLabel', 'Libellé');
        yield TextField::new('entityFqcn', 'Classe PHP')->hideOnIndex();
        yield AssociationField::new('actor', 'Compte acteur')->autocomplete(false);
        yield TextField::new('actorEmail', 'E-mail acteur (copie)');
    }
}
