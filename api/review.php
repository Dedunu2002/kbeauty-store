<?php
// api/review.php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'redirect' => SITE_URL . '/auth/login.php']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$productId = (int)($input['product_id'] ?? 0);
$rating = (int)($input['rating'] ?? 0);
$comment = trim($input['comment'] ?? '');
$userId = $_SESSION['user_id'];
$db = getDB();

if (!$productId || $rating < 1 || $rating > 5) {
    echo json_encode(['success' => false, 'message' => 'Invalid review data']);
    exit;
}

// Check for existing review
$stmt = $db->prepare("SELECT id FROM reviews WHERE user_id = ? AND product_id = ?");
$stmt->execute([$userId, $productId]);
if ($stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'You already reviewed this product 🌸']);
    exit;
}

$stmt = $db->prepare("INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
$stmt->execute([$productId, $userId, $rating, $comment]);

// Update product rating
$stmt = $db->prepare("UPDATE products p SET p.rating = (SELECT AVG(r.rating) FROM reviews r WHERE r.product_id = p.id), p.review_count = (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id) WHERE p.id = ?");
$stmt->execute([$productId]);

echo json_encode(['success' => true, 'message' => 'Review submitted! 🌸']);
