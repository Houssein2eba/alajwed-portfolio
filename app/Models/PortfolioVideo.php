<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class PortfolioVideo
{
    public static function published(PDO $database): array
    {
        $statement = $database->query(
            'SELECT id, title_en, title_fr, title_ar, category_en, category_fr, category_ar, video_url, duration
             FROM portfolio_videos
             WHERE is_published = 1
             ORDER BY sort_order ASC, id ASC
             LIMIT 5'
        );

        return $statement->fetchAll();
    }

    public static function page(PDO $database, int $page, int $perPage): array
    {
        $offset = ($page - 1) * $perPage;
        $statement = $database->prepare(
            'SELECT * FROM portfolio_videos
             ORDER BY sort_order ASC, id ASC
             LIMIT :limit OFFSET :offset'
        );
        $statement->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public static function countAll(PDO $database): int
    {
        return (int) $database->query('SELECT COUNT(*) FROM portfolio_videos')->fetchColumn();
    }

    public static function countPublished(PDO $database): int
    {
        return (int) $database
            ->query('SELECT COUNT(*) FROM portfolio_videos WHERE is_published = 1')
            ->fetchColumn();
    }

    public static function countWithLinks(PDO $database): int
    {
        return (int) $database
            ->query("SELECT COUNT(*) FROM portfolio_videos WHERE video_url <> ''")
            ->fetchColumn();
    }

    public static function find(PDO $database, int $id): ?array
    {
        $statement = $database->prepare('SELECT * FROM portfolio_videos WHERE id = :id');
        $statement->execute(['id' => $id]);
        $video = $statement->fetch();

        return $video === false ? null : $video;
    }

    public static function save(PDO $database, array $values, ?int $id): void
    {
        if ($id !== null) {
            $values['id'] = $id;
            $statement = $database->prepare(
                'UPDATE portfolio_videos SET
                    title_en = :title_en, title_fr = :title_fr, title_ar = :title_ar,
                    category_en = :category_en, category_fr = :category_fr, category_ar = :category_ar,
                    video_url = :video_url, duration = :duration,
                    is_published = :is_published, updated_at = CURRENT_TIMESTAMP
                 WHERE id = :id'
            );
            $statement->execute($values);
            return;
        }

        $database->beginTransaction();
        try {
            $database->exec('UPDATE portfolio_videos SET sort_order = sort_order + 1');
            $statement = $database->prepare(
                'INSERT INTO portfolio_videos (
                    title_en, title_fr, title_ar, category_en, category_fr, category_ar,
                    video_url, duration, sort_order, is_published
                 ) VALUES (
                    :title_en, :title_fr, :title_ar, :category_en, :category_fr, :category_ar,
                    :video_url, :duration, 1, :is_published
                 )'
            );
            $statement->execute($values);
            $database->commit();
        } catch (\Throwable $exception) {
            if ($database->inTransaction()) {
                $database->rollBack();
            }
            throw $exception;
        }
    }

    public static function delete(PDO $database, int $id): bool
    {
        $statement = $database->prepare('DELETE FROM portfolio_videos WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }
}
