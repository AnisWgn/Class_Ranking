<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\LexiconEntry;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<LexiconEntry>
 */
final class LexiconEntryCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return LexiconEntry::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Entrée lexique')
            ->setEntityLabelInPlural('Lexique')
            ->setDefaultSort(['sortOrder' => 'ASC']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield IntegerField::new('sortOrder', 'Ordre')->setHelp('Ordre d’affichage sur le site (plus petit = plus haut).');
        yield TextField::new('title', 'Terme');
        yield TextareaField::new('definition', 'Définition')->setNumOfRows(12);
    }
}
