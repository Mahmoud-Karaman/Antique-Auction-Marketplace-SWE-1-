    <?php

require_once __DIR__ . '/CollectorController.php';

class HomeController extends Controller
{
    private CollectorController $collector;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->collector = new CollectorController();
    }

    
    public function index(): void
    {
        $selectedCategory = $_GET['category'] ?? '';
        $selectedTag      = $_GET['tag'] ?? '';

        
        $feedback = $_SESSION['bid_feedback'] ?? null;
        unset($_SESSION['bid_feedback']);

        $this->view('Collector/collector-dashboard', [
            'items'            => $this->collector->filterItems($selectedCategory, $selectedTag),
            'selectedCategory' => $selectedCategory,
            'selectedTag'      => $selectedTag,
            'feedback'         => $feedback,
            'currentUser'      => $_SESSION['user'] ?? null,
        ]);
    }

    
    public function placeBid(): void
    {
        $home = BASE_URL . 'index.php?url=home/index';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: $home");
            exit;
        }

        $user = $_SESSION['user'] ?? null;

        if (!$user) {
            $_SESSION['flash_success'] = 'Please log in to place a bid.';
            header('Location: ' . BASE_URL . 'index.php?url=user/login');
            exit;
        }

        if (($user['role'] ?? '') !== 'Collector') {
            $_SESSION['bid_feedback'] = [
                'success' => false,
                'message' => 'Only Collector accounts can place bids.',
            ];
        } else {
            $_SESSION['bid_feedback'] = $this->collector->placeBid(
                (string)($_POST['item_id'] ?? ''),
                $_POST['bid_amount'] ?? 0,
                (string)$user['id']
            );
        }

        
        $query = array_filter([
            'url'      => 'home/index',
            'category' => $_POST['category'] ?? '',
            'tag'      => $_POST['tag'] ?? '',
        ], fn($v) => $v !== '');

        header('Location: ' . BASE_URL . 'index.php?' . http_build_query($query));
        exit;
    }

    
    public function bidHistory(string $itemId = ''): void
    {
        $data = $this->collector->viewBidHistory($itemId);

        $this->view('Collector/bid-history', [
            'item'        => $data['item'],
            'bids'        => $data['bids'],
            'currentUser' => $_SESSION['user'] ?? null,
        ]);
    }
}
