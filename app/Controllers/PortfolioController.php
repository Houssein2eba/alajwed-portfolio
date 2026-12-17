<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\PortfolioVideo;
use PDO;

final class PortfolioController
{
    public function __construct(private PDO $database)
    {
    }

    public function index(): void
    {
        $requestedLanguage = $_GET['lang'] ?? 'en';
        $supportedLanguages = ['en', 'fr', 'ar'];
        $initialLanguage = \is_string($requestedLanguage) && \in_array($requestedLanguage, $supportedLanguages, true)
            ? $requestedLanguage
            : 'en';
        $publicVideos = PortfolioVideo::published($this->database);

        View::render('portfolio', compact('initialLanguage', 'publicVideos'));
    }
}
