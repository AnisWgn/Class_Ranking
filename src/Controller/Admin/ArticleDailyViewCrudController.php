<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\ArticleDailyView;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;

/**
 * Compteurs de vues par jour (lecture seule).
 *
 * @extends AbstractCrudController<ArticleDailyView>
 */
final class ArticleDailyViewCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return ArticleDailyView::class;
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions
            ->disable(Action::NEW, Action::DELETE, Action::EDIT, Action::BATCH_DELETE);
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id');
        yield AssociationField::new('article', 'Article');
        yield DateField::new('statDate', 'Jour');
        yield IntegerField::new('viewCount', 'Vues');
    }
}
