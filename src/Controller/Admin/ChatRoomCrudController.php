<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\ChatRoom;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<ChatRoom>
 */
final class ChatRoomCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return ChatRoom::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Salon de chat')
            ->setEntityLabelInPlural('Salons de chat')
            ->setDefaultSort(['createdAt' => 'DESC']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield TextField::new('title', 'Titre')
            ->setHelp('Max. 200 caractères (comme sur le site).');
        yield DateTimeField::new('createdAt', 'Créé le')->hideOnForm();
        yield AssociationField::new('createdBy', 'Créé par')
            ->autocomplete()
            ->setFormTypeOption('required', false)
            ->setHelp('Laisser vide pour utiliser ton compte admin.')
            ->formatValue(function (mixed $value, ?object $entity): string {
                if (!$value instanceof User) {
                    return '—';
                }

                return $value->getDisplayName().' ('.$value->getEmail().')';
            });
        yield Field::new('messages', 'Messages')
            ->onlyOnIndex()
            ->formatValue(function (mixed $value, ?object $entity): int|string {
                if (!$entity instanceof ChatRoom) {
                    return '—';
                }

                return $entity->getMessages()->count();
            });
        yield Field::new('messages', 'Nombre de messages')
            ->onlyOnDetail()
            ->formatValue(function (mixed $value, ?object $entity): int|string {
                if (!$entity instanceof ChatRoom) {
                    return '—';
                }

                return $entity->getMessages()->count();
            });
    }

    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if ($entityInstance instanceof ChatRoom) {
            if (null === $entityInstance->getCreatedAt()) {
                $entityInstance->setCreatedAt(new \DateTimeImmutable());
            }
            if (null === $entityInstance->getCreatedBy()) {
                $actor = $this->getUser();
                if ($actor instanceof User) {
                    $entityInstance->setCreatedBy($actor);
                }
            }
        }

        parent::persistEntity($entityManager, $entityInstance);
    }
}
