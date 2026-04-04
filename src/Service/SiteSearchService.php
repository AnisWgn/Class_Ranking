<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Article;
use App\Entity\LexiconEntry;
use App\Entity\User;
use App\Repository\ArticleRepository;
use App\Repository\LexiconEntryRepository;
use App\Repository\UserRepository;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

final class SiteSearchService
{
    private const MIN_QUERY_LEN = 1;

    private const MAX_QUERY_LEN = 120;

    private const LIMIT_USERS = 12;

    private const LIMIT_LEXICON = 12;

    private const LIMIT_ARTICLES = 12;

    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly LexiconEntryRepository $lexiconEntryRepository,
        private readonly ArticleRepository $articleRepository,
        private readonly UrlGeneratorInterface $urlGenerator,
        private readonly AvatarUrlResolver $avatarUrlResolver,
    ) {
    }

    /**
     * @return array{
     *     q: string,
     *     query_too_short: bool,
     *     users: list<array{id: int, displayName: string, avatar: string, url: string, rank: int}>,
     *     lexicon: list<array{id: int, title: string, url: string, excerpt: string}>,
     *     articles: list<array{id: int, title: string, url: string, excerpt: string}>
     * }
     */
    public function search(string $rawQuery): array
    {
        $q = mb_substr(trim($rawQuery), 0, self::MAX_QUERY_LEN);

        if (mb_strlen($q) < self::MIN_QUERY_LEN) {
            return [
                'q' => $q,
                'query_too_short' => '' !== $q,
                'users' => [],
                'lexicon' => [],
                'articles' => [],
            ];
        }

        return [
            'q' => $q,
            'query_too_short' => false,
            'users' => $this->mapUsers($this->userRepository->searchPublicUsers($q, self::LIMIT_USERS)),
            'lexicon' => $this->mapLexicon($this->lexiconEntryRepository->searchLimited($q, self::LIMIT_LEXICON)),
            'articles' => $this->mapArticles($this->articleRepository->searchByQuery($q, self::LIMIT_ARTICLES)),
        ];
    }

    /**
     * @param list<User> $users
     *
     * @return list<array{id: int, displayName: string, avatar: string, url: string, rank: int}>
     */
    private function mapUsers(array $users): array
    {
        $out = [];
        foreach ($users as $u) {
            $id = $u->getId();
            if (null === $id) {
                continue;
            }
            $out[] = [
                'id' => $id,
                'displayName' => $u->getDisplayName(),
                'avatar' => $this->avatarUrlResolver->resolve($u),
                'url' => $this->urlGenerator->generate('app_user_show', ['id' => $id]),
                'rank' => $this->userRepository->computeLeaderboardRank($u),
            ];
        }

        return $out;
    }

    /**
     * @param list<LexiconEntry> $entries
     *
     * @return list<array{id: int, title: string, url: string, excerpt: string}>
     */
    private function mapLexicon(array $entries): array
    {
        $out = [];
        foreach ($entries as $e) {
            $id = $e->getId();
            if (null === $id) {
                continue;
            }
            $def = strip_tags($e->getDefinition());
            $out[] = [
                'id' => $id,
                'title' => $e->getTitle(),
                'url' => $this->urlGenerator->generate('app_lexicon', ['q' => $e->getTitle()]).'#lexicon-entry-'.$id,
                'excerpt' => $this->excerpt($def, 140),
            ];
        }

        return $out;
    }

    /**
     * @param list<Article> $articles
     *
     * @return list<array{id: int, title: string, url: string, excerpt: string}>
     */
    private function mapArticles(array $articles): array
    {
        $out = [];
        foreach ($articles as $a) {
            $id = $a->getId();
            if (null === $id) {
                continue;
            }
            $body = strip_tags((string) $a->getDescription());
            $out[] = [
                'id' => $id,
                'title' => (string) $a->getTitle(),
                'url' => $this->urlGenerator->generate('app_article_show', ['id' => $id]),
                'excerpt' => $this->excerpt($body, 160),
            ];
        }

        return $out;
    }

    private function excerpt(string $text, int $maxLen): string
    {
        $text = preg_replace('/\s+/u', ' ', trim($text)) ?? '';
        if (mb_strlen($text) <= $maxLen) {
            return $text;
        }

        return rtrim(mb_substr($text, 0, $maxLen - 1)).'…';
    }
}
