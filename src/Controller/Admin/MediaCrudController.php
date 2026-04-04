<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Media;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\UrlField;

/**
 * @extends AbstractCrudController<Media>
 */
final class MediaCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Media::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Média')
            ->setEntityLabelInPlural('Médias')
            ->setHelp(Crud::PAGE_NEW, 'Renseigne soit une URL d’image sur internet, soit un fichier uploadé (pas les deux). Pour remplacer un fichier local par une URL, supprime ce média puis recréé-le avec l’URL.')
            ->setHelp(Crud::PAGE_EDIT, 'Renseigne soit une URL d’image sur internet, soit un fichier uploadé (pas les deux). Pour remplacer un fichier local par une URL, supprime ce média puis recréé-le avec l’URL.');
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield AssociationField::new('article', 'Article')->setRequired(true);

        yield Field::new('sourceKind', 'Source')
            ->setVirtual(true)
            ->onlyOnIndex()
            ->formatValue(function (mixed $value, ?object $entity): string {
                if (!$entity instanceof Media) {
                    return '—';
                }
                $file = $entity->getFileName();
                if (null !== $file && '' !== trim($file)) {
                    return 'Fichier local';
                }
                $remote = $entity->getRemoteUrl();

                return null !== $remote && '' !== trim($remote) ? 'URL distante' : '—';
            });

        yield UrlField::new('remoteUrl', 'URL de l’image (internet)')
            ->hideOnIndex()
            ->setRequired(false)
            ->setHelp('Optionnel si tu envoies un fichier ci-dessous. Adresse complète en http:// ou https://.');

        yield ImageField::new('fileName', 'Fichier image (local)')
            ->setBasePath('uploads/articles')
            ->setUploadDir('public/uploads/articles')
            ->setUploadedFileNamePattern('[randomhash].[extension]')
            ->setRequired(false)
            ->hideOnIndex()
            ->setHelp('Optionnel si tu as renseigné une URL. Formats image courants (JPEG, PNG, WebP, GIF…).');

        yield Field::new('resolvedHref', 'Lien affiché sur le site')
            ->setVirtual(true)
            ->onlyOnDetail()
            ->formatValue(function (mixed $value, ?object $entity): string {
                if (!$entity instanceof Media) {
                    return '—';
                }

                return $entity->getPublicWebPath() ?: '—';
            });
    }

    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if ($entityInstance instanceof Media) {
            $this->normalizeMediaSource($entityInstance);
        }

        parent::persistEntity($entityManager, $entityInstance);
    }

    public function updateEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if ($entityInstance instanceof Media) {
            $this->normalizeMediaSource($entityInstance);
        }

        parent::updateEntity($entityManager, $entityInstance);
    }

    private function normalizeMediaSource(Media $media): void
    {
        $remoteRaw = trim((string) ($media->getRemoteUrl() ?? ''));
        $media->setRemoteUrl('' !== $remoteRaw ? $remoteRaw : null);

        $file = $media->getFileName();
        $hasLocal = null !== $file && '' !== trim((string) $file);

        if ($hasLocal) {
            $media->setRemoteUrl(null);

            return;
        }

        $remote = $media->getRemoteUrl();
        if (null !== $remote && '' !== trim($remote)) {
            if (!filter_var($remote, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $remote)) {
                throw new \InvalidArgumentException('URL d’image invalide : utilise une adresse http:// ou https:// complète.');
            }
            $media->setFileName(null);

            return;
        }

        throw new \InvalidArgumentException('Ajoute un fichier image ou une URL (les deux ne peuvent pas être vides).');
    }
}
