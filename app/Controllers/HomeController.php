<?php

require_once ROOT . '/app/Core/Controller.php';

class HomeController extends Controller {

    private function publicContext(array $extra = []): array {
        return array_merge(getPublicSiteContext(), $extra);
    }

    private function renderPublic(string $view, array $data = []): void {
        ensurePublicWebsiteSchema();
        $this->render($view, $this->publicContext($data), 'landing');
    }

    public function index(): void {
        $this->renderPublic('home/index', [
            'title'               => getSetting('school_name', 'Shalaka Jatan Ali Secondary School'),
            'currentPage'         => 'home',
            'latestAnnouncements' => getPublicAnnouncements(3),
        ]);
    }

    public function about(): void {
        $this->renderPublic('home/about', [
            'title'       => 'About Us',
            'currentPage' => 'about',
        ]);
    }

    public function programs(): void {
        $this->renderPublic('home/programs', [
            'title'       => 'Academic Programs',
            'currentPage' => 'programs',
        ]);
    }

    public function contact(): void {
        $this->renderPublic('home/contact', [
            'title'       => 'Contact Us',
            'currentPage' => 'contact',
        ]);
    }

    public function news(): void {
        $page    = max(1, (int)$this->get('page', 1));
        $perPage = 9;
        $total   = countPublicAnnouncements();
        $offset  = ($page - 1) * $perPage;

        $this->renderPublic('home/news', [
            'title'         => 'News & Announcements',
            'currentPage'   => 'news',
            'announcements' => getPublicAnnouncements($perPage, $offset),
            'pagination'    => $this->paginate([], $total, $perPage),
        ]);
    }

    public function newsShow(string $id): void {
        $article = getPublicAnnouncementById((int)$id);
        if (!$article) {
            http_response_code(404);
            require VIEWS_PATH . '/errors/404.php';
            return;
        }

        try {
            $db = getDB();
            $db->prepare('UPDATE announcements SET views = views + 1 WHERE id = ?')->execute([(int)$id]);
        } catch (Exception $e) {
            // non-critical
        }

        $this->renderPublic('home/news-show', [
            'title'       => $article['title'],
            'currentPage' => 'news',
            'article'     => $article,
            'recentNews'  => array_filter(
                getPublicAnnouncements(4),
                fn($a) => (int)$a['id'] !== (int)$id
            ),
        ]);
    }
}
