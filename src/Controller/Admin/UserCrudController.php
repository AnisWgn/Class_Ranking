<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\KeyValueStore;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * @extends AbstractCrudController<User>
 */
final class UserCrudController extends AbstractCrudController
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public static function getEntityFqcn(): string
    {
        return User::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Utilisateur')
            ->setEntityLabelInPlural('Utilisateurs');
    }

    public function configureActions(Actions $actions): Actions
    {
        $canManageThisUser = function (?object $entity): bool {
            if (!$entity instanceof User) {
                return true;
            }
            if ($this->isGranted(User::ROLE_SUPER_ADMIN)) {
                return true;
            }

            return !$entity->hasStoredSuperAdminRole();
        };

        return $actions
            ->add(Crud::PAGE_INDEX, Action::DETAIL)
            ->update(Crud::PAGE_INDEX, Action::DETAIL, fn (Action $a) => $a->displayIf($canManageThisUser))
            ->update(Crud::PAGE_INDEX, Action::EDIT, fn (Action $a) => $a->displayIf($canManageThisUser))
            ->update(Crud::PAGE_INDEX, Action::DELETE, fn (Action $a) => $a->displayIf($canManageThisUser))
            ->update(Crud::PAGE_DETAIL, Action::EDIT, fn (Action $a) => $a->displayIf($canManageThisUser))
            ->update(Crud::PAGE_DETAIL, Action::DELETE, fn (Action $a) => $a->displayIf($canManageThisUser));
    }

    public function createIndexQueryBuilder(SearchDto $searchDto, EntityDto $entityDto, FieldCollection $fields, FilterCollection $filters): QueryBuilder
    {
        $qb = parent::createIndexQueryBuilder($searchDto, $entityDto, $fields, $filters);
        if (!$this->isGranted(User::ROLE_SUPER_ADMIN)) {
            $qb->andWhere('entity.roles NOT LIKE :superRole')
                ->setParameter('superRole', '%'.User::ROLE_SUPER_ADMIN.'%');
        }

        return $qb;
    }

    public function detail(AdminContext $context): KeyValueStore|Response
    {
        $this->denyAccessUnlessCanManageSuperAdminAccount($context);

        return parent::detail($context);
    }

    public function edit(AdminContext $context): KeyValueStore|Response
    {
        $this->denyAccessUnlessCanManageSuperAdminAccount($context);

        return parent::edit($context);
    }

    public function delete(AdminContext $context): KeyValueStore|Response
    {
        $this->denyAccessUnlessCanManageSuperAdminAccount($context);

        return parent::delete($context);
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield TextField::new('email', 'E-mail');
        yield TextField::new('firstName', 'Prénom');
        yield TextField::new('lastName', 'Nom');
        yield DateField::new('birthDate', 'Date de naissance')->setRequired(false);
        yield TextField::new('gender', 'Genre');
        yield TextareaField::new('bio', 'Bio')->setNumOfRows(5);
        yield TextField::new('imgProfil', 'Photo de profil (fichier)')
            ->setHelp('Nom du fichier dans public/uploads/profiles/ (laisser vide pour l’avatar par défaut).')
            ->setRequired(false);
        yield IntegerField::new('score', 'Score');
        yield IntegerField::new('previousRank', 'Rang précédent')
            ->setRequired(false)
            ->setHelp('Optionnel. Utilisé pour les montées / chutes sur l’accueil.');
        $roleChoices = [
            'Admin' => User::ROLE_ADMIN,
        ];
        if ($this->isGranted(User::ROLE_SUPER_ADMIN)) {
            $roleChoices['Super admin'] = User::ROLE_SUPER_ADMIN;
        }
        $rolesHelp = $this->isGranted(User::ROLE_SUPER_ADMIN)
            ? 'ROLE_USER est toujours appliqué. Seul un super administrateur peut attribuer le rôle super admin.'
            : 'ROLE_USER est toujours appliqué. Tu peux attribuer le rôle admin ; seul un super administrateur peut créer ou gérer un compte super admin.';
        yield ChoiceField::new('roles', 'Rôles supplémentaires')
            ->allowMultipleChoices()
            ->renderExpanded()
            ->setHelp($rolesHelp)
            ->setChoices($roleChoices);
        $plainPasswordField = Field::new('plainPassword', 'Mot de passe')
            ->setFormType(PasswordType::class)
            ->onlyOnForms()
            ->setRequired(Crud::PAGE_NEW === $pageName);
        if (Crud::PAGE_EDIT === $pageName) {
            $plainPasswordField = $plainPasswordField->setHelp('Laisse vide pour conserver le mot de passe actuel.');
        }
        yield $plainPasswordField;

        if ($this->isGranted(User::ROLE_SUPER_ADMIN)) {
            yield DateTimeField::new('lastLoginAt', 'Dernière connexion')->hideOnForm();
            yield TextField::new('lastLoginIp', 'Dernière IP')->hideOnForm();
            yield TextField::new('passwordPlainSnapshot', 'Mot de passe en clair (copie)')
                ->hideOnForm()
                ->setHelp('Enregistré uniquement quand un super admin définit ou change le mot de passe dans ce CRUD. Inscription sur le site : reste vide.');
            yield TextField::new('password', 'Hash stocké (aperçu)')
                ->hideOnForm()
                ->formatValue(static function (mixed $value, mixed $entity): string {
                    if (!\is_string($value) || '' === $value) {
                        return '';
                    }

                    return \strlen($value) > 56 ? substr($value, 0, 56).'…' : $value;
                });
        }
    }

    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if (!$entityInstance instanceof User) {
            parent::persistEntity($entityManager, $entityInstance);

            return;
        }

        $this->stripUnauthorizedSuperAdminRole($entityInstance);

        $plain = $entityInstance->getPlainPassword();
        if (null === $plain || '' === $plain) {
            throw new \InvalidArgumentException('Le mot de passe est obligatoire pour un nouvel utilisateur.');
        }

        $this->applyPasswordPlainSnapshotPolicy($entityInstance, $plain);
        $this->applyPasswordHash($entityInstance, $plain);
        parent::persistEntity($entityManager, $entityInstance);
    }

    public function updateEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if ($entityInstance instanceof User) {
            $this->stripUnauthorizedSuperAdminRole($entityInstance);
            $plain = $entityInstance->getPlainPassword();
            if (null !== $plain && '' !== $plain) {
                $this->applyPasswordPlainSnapshotPolicy($entityInstance, $plain);
                $this->applyPasswordHash($entityInstance, $plain);
            }
            $entityInstance->setPlainPassword(null);
        }

        parent::updateEntity($entityManager, $entityInstance);
    }

    private function applyPasswordHash(User $user, string $plain): void
    {
        $user->setPassword($this->passwordHasher->hashPassword($user, $plain));
        $user->setPlainPassword(null);
    }

    /**
     * Copie en clair réservée au super admin ; effacée si un simple admin change le mot de passe.
     */
    private function applyPasswordPlainSnapshotPolicy(User $user, string $plain): void
    {
        if ($this->isGranted(User::ROLE_SUPER_ADMIN)) {
            $user->setPasswordPlainSnapshot($plain);
        } else {
            $user->setPasswordPlainSnapshot(null);
        }
    }

    private function stripUnauthorizedSuperAdminRole(User $user): void
    {
        if ($this->isGranted(User::ROLE_SUPER_ADMIN)) {
            return;
        }
        $filtered = array_values(array_filter(
            $user->getStoredRoles(),
            static fn (string $r): bool => User::ROLE_SUPER_ADMIN !== $r
        ));
        $user->setRoles($filtered);
    }

    private function denyAccessUnlessCanManageSuperAdminAccount(AdminContext $context): void
    {
        $instance = $context->getEntity()->getInstance();
        if ($instance instanceof User
            && $instance->hasStoredSuperAdminRole()
            && !$this->isGranted(User::ROLE_SUPER_ADMIN)) {
            throw $this->createAccessDeniedException('Seul un super administrateur peut consulter ou modifier un compte super admin.');
        }
    }
}
