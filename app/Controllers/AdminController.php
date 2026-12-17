<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Core\Settings;
use App\Models\PortfolioVideo;
use PDO;

final class AdminController
{
    private const PAGE_SIZE = 5;

    public function __construct(private PDO $database)
    {
    }

    public function index(): void
    {
        $this->startSession();
        $errors = [];
        $flash = $_SESSION['admin_flash'] ?? '';
        unset($_SESSION['admin_flash']);

        $this->renderPage($errors, [], (string) $flash, $this->requestedPage());
    }

    public function login(): void
    {
        $this->startSession();
        if (!$this->hasValidCsrfToken()) {
            $this->fail('انتهت صلاحية الجلسة. حدّث الصفحة ثم حاول مجدداً.');
        }

        $username = $this->postedString('username');
        $password = $this->postedString('password');
        $configuredUsername = Settings::get('admin_username', '');
        $configuredPassword = Settings::get('admin_password', '');
        $configuredUsername = \is_string($configuredUsername) ? $configuredUsername : '';
        $configuredPassword = \is_string($configuredPassword) ? $configuredPassword : '';

        if ($configuredUsername === '' || $configuredPassword === '') {
            $this->fail('لم يتم إعداد الدخول. أضف ADMIN_USERNAME و ADMIN_PASSWORD إلى ملف .env.');
        }

        if (!hash_equals($configuredUsername, $username) || !hash_equals($configuredPassword, $password)) {
            $this->fail('اسم المستخدم أو كلمة المرور غير صحيحة.');
        }

        session_regenerate_id(true);
        $_SESSION['admin_authenticated'] = true;
        $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
        $this->redirect('/admin');
    }

    public function logout(): void
    {
        $this->startSession();
        $this->requireAuthentication();
        $this->requireCsrfToken();

        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
        $this->redirect('/admin');
    }

    public function saveVideo(): void
    {
        $this->startSession();
        $this->requireAuthentication();
        $this->requireCsrfToken();

        $idValue = $_POST['id'] ?? '';
        $id = $idValue === '' ? null : filter_var($idValue, FILTER_VALIDATE_INT);
        $returnPage = $this->postedPage();
        $errors = [];
        if ($id === false || $id !== null && $id < 1) {
            $errors[] = 'تعذر تحديد العمل المطلوب.';
        }

        $values = [];
        foreach (['en', 'fr', 'ar'] as $language) {
            $title = trim($this->postedString('title_' . $language));
            $category = trim($this->postedString('category_' . $language));

            if ($title === '' || $this->exceedsCharacterLimit($title, 200)) {
                $errors[] = 'أدخل عنواناً بالإنجليزية والفرنسية والعربية (بحد أقصى 200 حرف).';
                break;
            }
            if ($this->exceedsCharacterLimit($category, 100)) {
                $errors[] = 'يجب ألا يتجاوز التصنيف 100 حرف.';
                break;
            }

            $values['title_' . $language] = $title;
            $values['category_' . $language] = $category;
        }

        $videoUrl = trim($this->postedString('video_url'));
        $duration = trim($this->postedString('duration', '--:--'));
        $values['video_url'] = $videoUrl;
        $values['duration'] = $duration;
        $values['is_published'] = ($_POST['is_published'] ?? '') === '1' ? 1 : 0;

        if (!$this->isValidVideoUrl($videoUrl)) {
            $errors[] = 'أدخل رابط HTTPS صالحاً من YouTube أو Facebook أو رابط فيديو مباشر.';
        }
        if (!preg_match('/^(--:--|[0-9]{1,3}:[0-5][0-9])$/', $duration)) {
            $errors[] = 'اكتب المدة بالدقائق والثواني، مثال: 02:35.';
        }
        if ($id !== null && PortfolioVideo::find($this->database, $id) === null) {
            $errors[] = 'لم يعد هذا العمل موجوداً.';
        }

        if ($errors !== []) {
            $this->renderPage($errors, $_POST, '', $returnPage);
            return;
        }

        PortfolioVideo::save($this->database, $values, $id);

        $_SESSION['admin_flash'] = $id === null ? 'تمت إضافة العمل.' : 'تم تحديث العمل.';
        $this->redirect('/admin?page=' . ($id === null ? 1 : $returnPage));
    }

    public function deleteVideo(): void
    {
        $this->startSession();
        $this->requireAuthentication();
        $this->requireCsrfToken();

        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id === false || $id === null || $id < 1) {
            $this->fail('تعذر تحديد العمل المطلوب حذفه.');
        }

        $_SESSION['admin_flash'] = PortfolioVideo::delete($this->database, $id)
            ? 'تم حذف العمل.'
            : 'لم يعد هذا العمل موجوداً.';
        $this->redirect('/admin?page=' . $this->postedPage());
    }

    private function renderPage(array $errors, array $oldValues, string $flash = '', int $requestedPage = 1): void
    {
        $authenticated = ($_SESSION['admin_authenticated'] ?? false) === true;
        $configuredUsername = Settings::get('admin_username', '');
        $configuredPassword = Settings::get('admin_password', '');
        $adminConfigured = \is_string($configuredUsername) && $configuredUsername !== ''
            && \is_string($configuredPassword) && $configuredPassword !== '';
        $totalVideoCount = $authenticated ? PortfolioVideo::countAll($this->database) : 0;
        $totalPages = max(1, (int) ceil($totalVideoCount / self::PAGE_SIZE));
        $currentPage = min(max($requestedPage, 1), $totalPages);
        $videos = $authenticated ? PortfolioVideo::page($this->database, $currentPage, self::PAGE_SIZE) : [];
        $csrfToken = $_SESSION['admin_csrf'] ?? '';

        $data = [
            'authenticated' => $authenticated,
            'adminConfigured' => $adminConfigured,
            'errors' => $errors,
            'flash' => $flash,
            'videos' => $videos,
            'publishedCount' => $authenticated ? PortfolioVideo::countPublished($this->database) : 0,
            'linkedVideoCount' => $authenticated ? PortfolioVideo::countWithLinks($this->database) : 0,
            'totalVideoCount' => $totalVideoCount,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'csrfToken' => $csrfToken,
            'oldValues' => $oldValues,
        ];

        View::render($authenticated ? 'admin/dashboard' : 'admin/login', $data);
    }

    private function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        ini_set('session.use_strict_mode', '1');
        session_name('portfolio_admin');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
        session_start();

        if (!isset($_SESSION['admin_csrf'])) {
            $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
        }
    }

    private function hasValidCsrfToken(): bool
    {
        $postedToken = $this->postedString('csrf_token');
        $sessionToken = $_SESSION['admin_csrf'] ?? '';

        return \is_string($sessionToken) && $sessionToken !== '' && hash_equals($sessionToken, $postedToken);
    }

    private function requireCsrfToken(): void
    {
        if (!$this->hasValidCsrfToken()) {
            $this->fail('انتهت صلاحية الجلسة. حدّث الصفحة ثم حاول مجدداً.');
        }
    }

    private function requireAuthentication(): void
    {
        if (($_SESSION['admin_authenticated'] ?? false) !== true) {
            $this->fail('يرجى تسجيل الدخول لإدارة الأعمال.');
        }
    }

    private function fail(string $message): never
    {
        $_SESSION['admin_flash'] = $message;
        $this->redirect('/admin');
    }

    private function redirect(string $path): never
    {
        header('Location: ' . $path, true, 303);
        exit;
    }

    private function postedString(string $key, string $default = ''): string
    {
        return \is_string($_POST[$key] ?? null) ? $_POST[$key] : $default;
    }

    private function requestedPage(): int
    {
        $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);

        return $page !== false && $page > 0 ? $page : 1;
    }

    private function postedPage(): int
    {
        $page = filter_var($_POST['return_page'] ?? 1, FILTER_VALIDATE_INT);

        return $page !== false && $page > 0 ? $page : 1;
    }

    private function exceedsCharacterLimit(string $value, int $limit): bool
    {
        $characterCount = preg_match_all('/./us', $value, $matches);

        return $characterCount === false || $characterCount > $limit;
    }

    private function isValidVideoUrl(string $url): bool
    {
        if ($url === '') {
            return true;
        }
        if (\strlen($url) > 2048 || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        $parts = parse_url($url);
        if (!\is_array($parts) || strtolower($parts['scheme'] ?? '') !== 'https' || empty($parts['host'])) {
            return false;
        }

        $host = strtolower($parts['host']);
        $videoHosts = ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be', 'www.youtu.be', 'facebook.com', 'www.facebook.com', 'm.facebook.com', 'fb.watch', 'www.fb.watch'];
        $isVideoFile = preg_match('/\.(mp4|webm|ogg)$/i', $parts['path'] ?? '') === 1;

        return \in_array($host, $videoHosts, true) || $isVideoFile;
    }
}
