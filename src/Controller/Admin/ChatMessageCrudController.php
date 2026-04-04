<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\ChatMessage;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\EntityFilter;

/**
 * @extends AbstractCrudController<ChatMessage>
 */
final class ChatMessageCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return ChatMessage::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Message de chat')
            ->setEntityLabelInPlural('Messages de chat')
            ->setDefaultSort(['createdAt' => 'DESC'])
            ->setSearchFields(['body']);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(EntityFilter::new('room', 'Salon'))
            ->add(EntityFilter::new('author', 'Auteur'));
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield AssociationField::new('room', 'Salon')->autocomplete();
        yield AssociationField::new('author', 'Auteur')
            ->autocomplete()
            ->setFormTypeOption('required', false)
            ->setHelp('Laisser vide pour t’attribuer le message.')
            ->formatValue(function (mixed $value, ?object $entity): string {
                if (!$value instanceof User) {
                    return '—';
                }

                return $value->getDisplayName().' ('.$value->getEmail().')';
            });
        yield TextareaField::new('body', 'Contenu')
            ->setNumOfRows(8)
            ->setHelp('Max. 5000 caractères côté site public.');
        yield DateTimeField::new('createdAt', 'Envoyé le')->hideOnForm();
    }

    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if ($entityInstance instanceof ChatMessage) {
            if (null === $entityInstance->getCreatedAt()) {
                $entityInstance->setCreatedAt(new \DateTimeImmutable());
            }
            if (null === $entityInstance->getAuthor()) {
                $actor = $this->getUser();
                if ($actor instanceof User) {
                    $entityInstance->setAuthor($actor);
                }
            }
        }

        parent::persistEntity($entityManager, $entityInstance);
    }
}
