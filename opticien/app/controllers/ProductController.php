<?php
// app/controllers/ProductController.php
class ProductController extends Controller {
    
    public function index() {
        $categories = Category::all();
        $featured = Product::filter([], 3, 0);
        $translations = $this->getTranslations();
        $this->render('home', [
            'title'      => $translations['welcome_title'],
            'subtitle'   => $translations['welcome_subtitle'],
            'categories' => $categories,
            'featured'   => $featured
        ]);
    }
    
    public function filter() {
        $categories = Category::all();
        $brands = Product::getUniqueBrands();
        $colors = Product::getUniqueColors();

        $params = [
            'search'       => $this->sanitizeInput($_GET['search'] ?? ''),
            'categorie_id' => $this->sanitizeInput($_GET['categorie_id'] ?? ''),
            'min_prix'     => $_GET['min_prix'] ?? '',
            'max_prix'     => $_GET['max_prix'] ?? '',
            'marque'       => $this->sanitizeInput($_GET['marque'] ?? ''),
            'genre'        => $this->sanitizeInput($_GET['genre'] ?? ''),
            'couleur'      => $this->sanitizeInput($_GET['couleur'] ?? ''),
            'sort'         => $this->sanitizeInput($_GET['sort'] ?? 'id_desc')
        ];

        $limit = 6;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page < 1) $page = 1;
        $offset = ($page - 1) * $limit;

        $products = Product::filter($params, $limit, $offset);
        $totalProducts = Product::countFiltered($params);
        $totalPages = ceil($totalProducts / $limit);

        if (isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode([
                'products'   => $products,
                'total'      => $totalProducts,
                'totalPages' => $totalPages,
                'page'       => $page
            ]);
            exit();
        }

        $this->render('catalog', [
            'categories'    => $categories,
            'brands'        => $brands,
            'colors'        => $colors,
            'products'      => $products,
            'totalProducts' => $totalProducts,
            'totalPages'    => $totalPages,
            'currentPage'   => $page,
            'params'        => $params,
            'title'         => $translations['catalog_title'] ?? 'Notre Catalogue'
        ]);
    }

    public function show() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $product = Product::findById($id);
        if (!$product) {
            header('Location: ' . BASE_URL . 'products');
            exit();
        }
        $this->render('product_detail', [
            'product' => $product,
            'title'   => $product['nom'],
            'reviews' => Review::getByProduct($id),
            'rating'  => Review::getAverageRating($id)
        ]);
    }

    public function addReview() {
        $this->requireRole(['client', 'admin']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
            $productId = (int)$_POST['product_id'];
            $rating = (int)$_POST['rating'];
            $comment = $this->sanitizeInput($_POST['comment'] ?? '');

            if ($productId > 0 && $rating >= 1 && $rating <= 5) {
                Review::create($_SESSION['user_id'], $productId, $rating, $comment);
                $_SESSION['success'] = "Votre avis a été publié avec succès.";
            } else {
                $_SESSION['error'] = "Données invalides pour l'avis.";
            }
        }
        header('Location: ' . BASE_URL . 'product?id=' . ($_POST['product_id'] ?? 0));
        exit();
    }
}

