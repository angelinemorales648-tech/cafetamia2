<?php
/**
 * create-checkout-session-paymongo.php
 * Cafe Tamia — PayMongo Checkout Session Creator
 *
 * HOW TO USE:
 *  1. Set your PayMongo SECRET KEY below.
 *  2. Set your SUCCESS_URL and CANCEL_URL.
 *  3. This file receives order data via GET params from Orders.php,
 *     calls the PayMongo API, and redirects to the hosted checkout page.
 *
 * PayMongo Docs: https://developers.paymongo.com/reference/checkout-session-resource
 */

// ── CONFIG ────────────────────────────────────────────────────────────────────
define('PAYMONGO_SECRET_KEY', 'sk_test_VDMW1GUYcgE81uyVUarMTzyD'); // Replace with your live key in production
define('SUCCESS_URL', 'https://yourdomain.com/order-success.php');   // Change to your success page
define('CANCEL_URL',  'https://yourdomain.com/Orders.php');           // Change to your cancel/back page
// ──────────────────────────────────────────────────────────────────────────────

header('Content-Type: text/html; charset=UTF-8');

// ── Read & validate incoming data ────────────────────────────────────────────
$customerName    = isset($_GET['name'])    ? trim($_GET['name'])    : '';
$customerAddress = isset($_GET['address']) ? trim($_GET['address']) : '';
$customerContact = isset($_GET['contact']) ? trim($_GET['contact']) : '';
$totalAmount     = isset($_GET['total'])   ? (int)$_GET['total']   : 0;
$itemsJson       = isset($_GET['items'])   ? $_GET['items']        : '[]';

$items = json_decode($itemsJson, true);

if (empty($customerName) || empty($customerAddress) || empty($customerContact)
    || $totalAmount <= 0 || empty($items)) {
    http_response_code(400);
    die('<h2 style="font-family:sans-serif;color:red;">Invalid order data. Please go back and try again.</h2>
         <a href="Orders.php">← Back to Order</a>');
}

// ── Build PayMongo line items ─────────────────────────────────────────────────
$lineItems = [];
foreach ($items as $item) {
    $lineItems[] = [
        'currency'    => 'PHP',
        'amount'      => (int)($item['price'] * 100), // PayMongo expects centavos
        'description' => 'Cafe Tamia — ' . $item['name'],
        'name'        => $item['name'],
        'quantity'    => (int)$item['qty'],
    ];
}

// ── Build request payload ─────────────────────────────────────────────────────
$payload = [
    'data' => [
        'attributes' => [
            'billing'           => [
                'name'  => $customerName,
                'phone' => $customerContact,
                'address' => [
                    'line1'   => $customerAddress,
                    'country' => 'PH',
                ],
            ],
            'line_items'        => $lineItems,
            'payment_method_types' => ['gcash', 'card', 'paymaya', 'grab_pay'],
            'success_url'       => SUCCESS_URL . '?name=' . urlencode($customerName) . '&total=' . $totalAmount,
            'cancel_url'        => CANCEL_URL,
            'description'       => 'Cafe Tamia Order — ' . $customerName,
            'statement_descriptor' => 'CAFE TAMIA',
            'metadata'          => [
                'customer_name'    => $customerName,
                'customer_address' => $customerAddress,
                'customer_contact' => $customerContact,
            ],
        ],
    ],
];

// ── Call PayMongo API ─────────────────────────────────────────────────────────
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL            => 'https://api.paymongo.com/v1/checkout_sessions',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => json_encode($payload),
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'Accept: application/json',
        'Authorization: Basic ' . base64_encode(PAYMONGO_SECRET_KEY . ':'),
    ],
    CURLOPT_TIMEOUT        => 30,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

// ── Handle response ───────────────────────────────────────────────────────────
if ($curlError) {
    error_log('[Cafe Tamia PayMongo] cURL error: ' . $curlError);
    die(renderError('Network error connecting to payment gateway. Please try again.'));
}

$result = json_decode($response, true);

if ($httpCode !== 200 || empty($result['data']['attributes']['checkout_url'])) {
    $errDetail = isset($result['errors'][0]['detail']) ? $result['errors'][0]['detail'] : 'Unknown error';
    error_log('[Cafe Tamia PayMongo] API error ' . $httpCode . ': ' . $errDetail);
    die(renderError('Payment gateway error: ' . htmlspecialchars($errDetail) . '<br><small>HTTP ' . $httpCode . '</small>'));
}

$checkoutUrl = $result['data']['attributes']['checkout_url'];

// ── Redirect to PayMongo checkout page ───────────────────────────────────────
header('Location: ' . $checkoutUrl, true, 302);
exit;

// ── Helper ────────────────────────────────────────────────────────────────────
function renderError(string $msg): string {
    return '<!DOCTYPE html><html lang="en"><head>
        <meta charset="UTF-8">
        <title>Payment Error — Cafe Tamia</title>
        <style>
            body { font-family: sans-serif; background:#0a0a0a; color:#f0ebe3;
                   display:flex; align-items:center; justify-content:center; height:100vh; margin:0; }
            .box { text-align:center; max-width:420px; padding:32px; background:#111;
                   border:1px solid rgba(201,168,76,0.3); border-radius:12px; }
            h2 { color:#c9a84c; margin-bottom:14px; }
            a  { display:inline-block; margin-top:20px; color:#c9a84c; text-decoration:none;
                 border:1px solid #c9a84c; padding:10px 20px; border-radius:6px; }
            a:hover { background:#c9a84c; color:#000; }
        </style></head><body>
        <div class="box">
            <h2>⚠️ Payment Error</h2>
            <p>' . $msg . '</p>
            <a href="Orders.php">← Back to Order</a>
        </div></body></html>';
}
?>
