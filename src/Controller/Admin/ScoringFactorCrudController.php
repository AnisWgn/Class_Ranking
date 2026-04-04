<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\ScoringFactor;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<ScoringFactor>
 */
final class ScoringFactorCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return ScoringFactor::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Facteur de notation')
            ->setEntityLabelInPlural('Facteurs de notation')
            ->setDefaultSort(['sortOrder' => 'ASC']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield IntegerField::new('sortOrder', 'Ordre')->setHelp('Plus petit = affiché en premier sur la page Règle.');
        yield TextField::new('title', 'Titre');
        yield TextareaField::new('description', 'Description')->setNumOfRows(10);
        yield IntegerField::new('weightPercent', 'Pondération (%)')->setHelp('Affichée à côté du titre (ex. 10).');
    }
}
