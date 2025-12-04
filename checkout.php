<?php
require_once 'config/config.php';

if (!isLoggedIn()) {
    redirect('/login.php?redirect=/checkout.php');
}

$db = Database::getInstance()->getConnection();

// Get cart items or single course
$cartItems = [];
$subtotal = 0;

if (isset($_GET['course'])) {
    // Direct purchase
    $courseId = (int)$_GET['course'];
    $stmt = $db->prepare("SELECT * FROM courses WHERE id = ? AND status = 'active'");
    $stmt->execute([$courseId]);
    $course = $stmt->fetch();
    
    if ($course) {
        $cartItems = [$course];
        $price = $course['discount_price'] ?: $course['price'];
        $subtotal = $price;
    }
} elseif (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    // Cart checkout
    $placeholders = str_repeat('?,', count($_SESSION['cart']) - 1) . '?';
    $stmt = $db->prepare("SELECT * FROM courses WHERE id IN ($placeholders) AND status = 'active'");
    $stmt->execute($_SESSION['cart']);
    $cartItems = $stmt->fetchAll();
    
    foreach ($cartItems as $item) {
        $price = $item['discount_price'] ?: $item['price'];
        $subtotal += $price;
    }
}

if (empty($cartItems)) {
    redirect('/courses.php');
}

// Get user details
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$tax = $subtotal * 0.18; // 18% GST
$total = $subtotal + $tax;

// Load payment configuration
$paymentConfig = require_once 'config/payment-config.php';

$pageTitle = 'Checkout - ' . SITE_NAME;
include 'includes/header.php';

// Add payment SDK scripts
echo '
<!-- PayPal SDK -->
<script src="https://www.paypal.com/sdk/js?client-id=' . htmlspecialchars($paymentConfig['paypal']['client_id']) . '&currency=INR"></script>
<!-- Google Pay SDK -->
<script src="https://pay.google.com/gp/p/js/pay.js"></script>
';
?>

<section class="checkout-section py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="display-5 fw-bold">Checkout</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="cart.php">Cart</a></li>
                        <li class="breadcrumb-item active">Checkout</li>
                    </ol>
                </nav>
            </div>
        </div>
        
        <div class="row">
            <!-- Billing Information -->
            <div class="col-lg-7 mb-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Billing Information</h5>
                        
                        <form id="checkoutForm" method="POST" action="process-payment.php">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="<?= htmlspecialchars($user['name']) ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?= htmlspecialchars($user['email']) ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Phone *</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" 
                                           value="<?= htmlspecialchars($user['phone'] ?? '') ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="country" class="form-label">Country *</label>
                                    <select class="form-select" id="country" name="country" required>
                                        <option value="India" selected>India</option>
                                        <option value="USA">United States</option>
                                        <option value="UK">United Kingdom</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                            
                            <input type="hidden" name="total_amount" value="<?= $total ?>">
                            <input type="hidden" name="course_ids" value="<?= implode(',', array_column($cartItems, 'id')) ?>">
                        </form>
                    </div>
                </div>

                <!-- Instant Download Section (Hidden until payment success) -->
                <div class="card border-0 shadow-sm mb-4" id="downloadSection" style="display: none;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">
                            <i class="fas fa-download me-2 text-success"></i>
                            Your Course Materials
                        </h5>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            Payment successful! Your courses are ready for download.
                        </div>
                        <div id="courseDownloads" class="list-group">
                            <!-- Dynamic content will be inserted here after payment -->
                        </div>
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                You can also access your courses anytime from your dashboard.
                            </small>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Method -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Payment Method</h5>
                        
                        <div class="payment-methods">
                            <div class="form-check mb-3 p-3 border rounded">
                                <input class="form-check-input" type="radio" name="payment_method" id="razorpay" value="razorpay" checked>
                                <label class="form-check-label w-100" for="razorpay">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>Razorpay</strong>
                                            <p class="mb-0 small text-muted">Credit/Debit Card, UPI, Net Banking</p>
                                        </div>
                                        <i class="fas fa-credit-card fa-2x text-primary"></i>
                                    </div>
                                </label>
                            </div>
                            
                            <div class="form-check mb-3 p-3 border rounded">
                                <input class="form-check-input" type="radio" name="payment_method" id="paypal" value="paypal">
                                <label class="form-check-label w-100" for="paypal">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>PayPal</strong>
                                            <p class="mb-0 small text-muted">Safe and secure international payments</p>
                                        </div>
                                        <i class="fab fa-paypal fa-2x text-primary"></i>
                                    </div>
                                </label>
                            </div>

                            <div class="form-check mb-3 p-3 border rounded">
                                <input class="form-check-input" type="radio" name="payment_method" id="googlepay" value="googlepay">
                                <label class="form-check-label w-100" for="googlepay">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>Google Pay</strong>
                                            <p class="mb-0 small text-muted">Quick and easy mobile payments</p>
                                        </div>
                                        <i class="fab fa-google-pay fa-2x text-primary"></i>
                                    </div>
                                </label>
                            </div>
                            
                            <div class="form-check mb-3 p-3 border rounded">
                                <input class="form-check-input" type="radio" name="payment_method" id="stripe" value="stripe">
                                <label class="form-check-label w-100" for="stripe">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>Stripe</strong>
                                            <p class="mb-0 small text-muted">International payments</p>
                                        </div>
                                        <i class="fab fa-stripe fa-2x text-primary"></i>
                                    </div>
                                </label>
                            </div>
                            
                            <div class="form-check p-3 border rounded">
                                <input class="form-check-input" type="radio" name="payment_method" id="paypal" value="paypal">
                                <label class="form-check-label w-100" for="paypal">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>PayPal</strong>
                                            <p class="mb-0 small text-muted">Pay with PayPal account</p>
                                        </div>
                                        <i class="fab fa-paypal fa-2x text-primary"></i>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Order Summary</h5>
                        
                        <!-- Course Items -->
                        <div class="order-items mb-4">
                            <?php foreach ($cartItems as $item): ?>
                            <div class="d-flex align-items-start mb-3 pb-3 border-bottom">
                                <img src="<?= UPLOAD_URL ?>/courses/<?= $item['thumbnail'] ?? 'default-course.jpg' ?>" 
                                     alt="<?= htmlspecialchars($item['title']) ?>" 
                                     class="rounded me-3" width="60" height="40" style="object-fit: cover;"
                                     onerror="this.src='<?= ASSETS_URL ?>/images/default-course.jpg'">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 small"><?= htmlspecialchars($item['title']) ?></h6>
                                    <p class="mb-0 text-muted small">
                                        <?php 
                                        $price = $item['discount_price'] ?: $item['price'];
                                        echo formatPrice($price);
                                        ?>
                                    </p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Price Breakdown -->
                        <div class="price-breakdown">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span><?= formatPrice($subtotal) ?></span>
                            </div>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span>Tax (GST 18%):</span>
                                <span><?= formatPrice($tax) ?></span>
                            </div>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between mb-4">
                                <strong>Total:</strong>
                                <strong class="h5 mb-0 text-primary"><?= formatPrice($total) ?></strong>
                            </div>
                        </div>
                        
                        <button type="submit" form="checkoutForm" class="btn btn-primary w-100 py-3 mb-3">
                            <i class="fas fa-lock me-2"></i>Complete Payment
                        </button>
                        
                        <div class="text-center">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt me-1"></i>
                                Your payment information is secure
                            </small>
                        </div>
                        
                        <div class="mt-4 pt-3 border-top">
                            <h6 class="fw-bold mb-3">What you'll get:</h6>
                            <ul class="list-unstyled small">
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Instant access to courses</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Lifetime access</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Certificate of completion</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Download resources</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Handle successful payment and show downloads
function showDownloadSection(orderData) {
    const downloadSection = document.getElementById('downloadSection');
    const courseDownloads = document.getElementById('courseDownloads');
    
    // Clear previous downloads
    courseDownloads.innerHTML = '';
    
    // Add download buttons for each course
    orderData.courses.forEach(course => {
        const downloadItem = document.createElement('a');
        downloadItem.href = course.download_url;
        downloadItem.className = 'list-group-item list-group-item-action d-flex justify-content-between align-items-center p-3';
        downloadItem.innerHTML = `
            <div>
                <h6 class="mb-1">${course.title}</h6>
                <p class="mb-0 small text-muted">Click to download or view online</p>
            </div>
            <button class="btn btn-primary btn-sm">
                <i class="fas fa-download me-1"></i> Download
            </button>
        `;
        courseDownloads.appendChild(downloadItem);
    });
    
    // Show the download section
    downloadSection.style.display = 'block';
    
    // Scroll to downloads
    downloadSection.scrollIntoView({ behavior: 'smooth' });
}

// Form validation and payment handling
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Validate form
    if (!this.checkValidity()) {
        this.classList.add('was-validated');
        return;
    }
    
    // Get selected payment method
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
    
    // Prepare order data
    const orderData = {
        total: <?= json_encode($total) ?>,
        courses: <?= json_encode(array_map(function($item) {
            return [
                'id' => $item['id'],
                'title' => $item['title'],
                'download_url' => SITE_URL . '/download.php?course=' . $item['id']
            ];
        }, $cartItems)) ?>
    };

    // Handle different payment methods
    switch(paymentMethod) {
        case 'paypal':
            // Initialize PayPal payment
            paypal.Buttons({
                createOrder: (data, actions) => {
                    return actions.order.create({
                        purchase_units: [{
                            amount: {
                                value: orderData.total
                            }
                        }]
                    });
                },
                onApprove: (data, actions) => {
                    return actions.order.capture().then(function(details) {
                        showDownloadSection(orderData);
                    });
                }
            }).render('#paypal-button-container');
            break;

        case 'googlepay':
            // Initialize Google Pay
            const paymentClient = new google.payments.api.PaymentsClient({
                environment: 'TEST' // Change to 'PRODUCTION' for live
            });
            
            const paymentDataRequest = {
                apiVersion: 2,
                apiVersionMinor: 0,
                allowedPaymentMethods: [{
                    type: 'CARD',
                    parameters: {
                        allowedAuthMethods: ['PAN_ONLY', 'CRYPTOGRAM_3DS'],
                        allowedCardNetworks: ['MASTERCARD', 'VISA']
                    }
                }],
                merchantInfo: {
                    merchantId: 'YOUR-MERCHANT-ID',
                    merchantName: 'Aditi Yoga'
                },
                transactionInfo: {
                    totalPriceStatus: 'FINAL',
                    totalPrice: orderData.total.toString(),
                    currencyCode: 'INR'
                }
            };
            
            paymentClient.loadPaymentData(paymentDataRequest)
                .then(function(paymentData) {
                    // Process payment
                    showDownloadSection(orderData);
                })
                .catch(function(err) {
                    console.error(err);
                });
            break;

        case 'razorpay':
            // Show loading
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
    
    // Submit form (in real implementation, integrate with payment gateway)
    setTimeout(() => {
        this.submit();
    }, 1000);
});
</script>

<?php include 'includes/footer.php'; ?>
