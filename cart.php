<?php
require_once 'config/config.php';

if (!isLoggedIn()) {
    redirect('/login.php?redirect=/cart.php');
}

$db = Database::getInstance()->getConnection();
$cartItems = [];
$subtotal = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $placeholders = str_repeat('?,', count($_SESSION['cart']) - 1) . '?';
    $stmt = $db->prepare("SELECT * FROM courses WHERE id IN ($placeholders) AND status = 'active'");
    $stmt->execute($_SESSION['cart']);
    $cartItems = $stmt->fetchAll();
    
    foreach ($cartItems as $item) {
        $price = $item['discount_price'] ?: $item['price'];
        $subtotal += $price;
    }
}

// Handle remove from cart
if (isset($_POST['remove_item'])) {
    $courseId = (int)$_POST['course_id'];
    $key = array_search($courseId, $_SESSION['cart']);
    if ($key !== false) {
        unset($_SESSION['cart'][$key]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index array
        redirect('/cart.php');
    }
}

$pageTitle = 'Shopping Cart - ' . SITE_NAME;
include 'includes/header.php';
?>

<section class="cart-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 mb-4">
                <h1 class="display-5 fw-bold">Shopping Cart</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
                        <li class="breadcrumb-item active">Cart</li>
                    </ol>
                </nav>
            </div>
        </div>
        
        <?php if (empty($cartItems)): ?>
            <div class="row">
                <div class="col-12">
                    <div class="empty-state text-center py-5">
                        <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                        <h3>Your cart is empty</h3>
                        <p class="text-muted mb-4">Start adding courses to your cart!</p>
                        <a href="courses.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-book me-2"></i>Browse Courses
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-8 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4"><?= count($cartItems) ?> Course(s) in Cart</h5>
                            
                            <?php foreach ($cartItems as $item): ?>
                            <div class="cart-item d-flex align-items-center border-bottom pb-3 mb-3">
                                <img src="<?= UPLOAD_URL ?>/courses/<?= $item['thumbnail'] ?? 'default-course.jpg' ?>" 
                                     alt="<?= htmlspecialchars($item['title']) ?>" 
                                     class="rounded me-3" width="120" height="80" style="object-fit: cover;"
                                     onerror="this.src='<?= ASSETS_URL ?>/images/default-course.jpg'">
                                
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold mb-1">
                                        <a href="course-details.php?slug=<?= $item['slug'] ?>" class="text-decoration-none text-dark">
                                            <?= htmlspecialchars($item['title']) ?>
                                        </a>
                                    </h6>
                                    <p class="text-muted small mb-2">
                                        <?= htmlspecialchars(substr($item['short_description'] ?? '', 0, 80)) ?>...
                                    </p>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="badge bg-primary-subtle text-primary"><?= ucfirst($item['level']) ?></span>
                                        <span class="text-muted small">
                                            <i class="fas fa-clock"></i> <?= $item['duration'] ?? 'Self-paced' ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="text-end ms-3">
                                    <div class="price mb-2">
                                        <?php if ($item['discount_price']): ?>
                                            <h5 class="fw-bold mb-0"><?= formatPrice($item['discount_price']) ?></h5>
                                            <small class="text-muted text-decoration-line-through"><?= formatPrice($item['price']) ?></small>
                                        <?php else: ?>
                                            <h5 class="fw-bold mb-0"><?= formatPrice($item['price']) ?></h5>
                                        <?php endif; ?>
                                    </div>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="course_id" value="<?= $item['id'] ?>">
                                        <button type="submit" name="remove_item" class="btn btn-link text-danger btn-sm p-0">
                                            <i class="fas fa-trash"></i> Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4">Order Summary</h5>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span id="subtotal"><?= formatPrice($subtotal) ?></span>
                            </div>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span>Discount:</span>
                                <span id="discount" class="text-success">₹0.00</span>
                            </div>
                            
                            <div class="d-flex justify-content-between mb-3">
                                <span>Tax (18%):</span>
                                <span id="tax"><?= formatPrice($subtotal * 0.18) ?></span>
                            </div>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between mb-4">
                                <strong>Total:</strong>
                                <strong id="total" class="h5 mb-0"><?= formatPrice($subtotal * 1.18) ?></strong>
                            </div>
                            
                            <!-- Coupon Code -->
                            <div class="mb-4">
                                <label class="form-label small">Have a coupon code?</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="couponCode" placeholder="Enter code">
                                    <button class="btn btn-outline-primary" type="button" id="applyCouponBtn" 
                                            onclick="applyCoupon(document.getElementById('couponCode').value)">
                                        Apply
                                    </button>
                                </div>
                            </div>
                            
                            <a href="checkout.php" class="btn btn-primary w-100 py-3 mb-2">
                                <i class="fas fa-lock me-2"></i>Proceed to Checkout
                            </a>
                            
                            <a href="courses.php" class="btn btn-outline-primary w-100">
                                <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                            </a>
                            
                            <div class="mt-4 pt-3 border-top">
                                <div class="d-flex align-items-center text-muted small">
                                    <i class="fas fa-shield-alt me-2"></i>
                                    <span>Secure checkout with SSL encryption</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
