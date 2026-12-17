CREATE TABLE IF NOT EXISTS portfolio_videos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title_en TEXT NOT NULL,
    title_fr TEXT NOT NULL,
    title_ar TEXT NOT NULL,
    category_en TEXT NOT NULL DEFAULT '',
    category_fr TEXT NOT NULL DEFAULT '',
    category_ar TEXT NOT NULL DEFAULT '',
    video_url TEXT NOT NULL DEFAULT '',
    duration TEXT NOT NULL DEFAULT '--:--',
    sort_order INTEGER NOT NULL CHECK (sort_order > 0),
    is_published INTEGER NOT NULL DEFAULT 1 CHECK (is_published IN (0, 1)),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_portfolio_videos_published_order
    ON portfolio_videos (is_published, sort_order, id);

INSERT OR IGNORE INTO portfolio_videos (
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
