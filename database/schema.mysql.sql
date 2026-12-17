CREATE TABLE IF NOT EXISTS portfolio_videos (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title_en VARCHAR(200) NOT NULL,
    title_fr VARCHAR(200) NOT NULL,
    title_ar VARCHAR(200) NOT NULL,
    category_en VARCHAR(100) NOT NULL DEFAULT '',
    category_fr VARCHAR(100) NOT NULL DEFAULT '',
    category_ar VARCHAR(100) NOT NULL DEFAULT '',
    video_url VARCHAR(2048) NOT NULL DEFAULT '',
    duration VARCHAR(6) NOT NULL DEFAULT '--:--',
    sort_order INT UNSIGNED NOT NULL,
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_portfolio_videos_published_order (is_published, sort_order, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO portfolio_videos (
    id, title_en, title_fr, title_ar,
    category_en, category_fr, category_ar,
    sort_order
) VALUES
    (1, 'Featured film 01', 'Film sélectionné 01', 'فيلم مختار 01',
        'FILM · PROJECT 01', 'FILM · PROJET 01', 'فيلم · مشروع 01', 1),
    (2, 'Podcast story 02', 'Récit podcast 02', 'حكاية بودكاست 02',
        'PODCAST · PROJECT 02', 'PODCAST · PROJET 02', 'بودكاست · مشروع 02', 2),
    (3, 'Brand story 03', 'Film de marque 03', 'حكاية علامة 03',
        'BRAND FILM · PROJECT 03', 'MARQUE · PROJET 03', 'فيلم علامة · مشروع 03', 3),
    (4, 'Short film 04', 'Court-métrage 04', 'فيلم قصير 04',
        'SHORT FILM · PROJECT 04', 'COURT-MÉTRAGE · PROJET 04', 'فيلم قصير · مشروع 04', 4),
    (5, 'Visual story 05', 'Récit visuel 05', 'حكاية بصرية 05',
        'MOTION · PROJECT 05', 'MOTION · PROJET 05', 'موشن · مشروع 05', 5);
