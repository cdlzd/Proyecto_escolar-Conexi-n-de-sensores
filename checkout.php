<?php
session_start();
require_once('stripe/init.php');

\Stripe\Stripe::setApiKey('sk_test_tu_clave_secreta');

$carrito = $_SESSION['carrito'] ?? [];

if (empty($carrito)) {
    die("Tu carrito está vacío.");
}

$line_items = [];

foreach ($carrito as $item) {
    $line_items[] = [
        'price_data' => [
            'currency' => 'eur',
            'product_data' => [
                'name' => $item['producto'],
            ],
            'unit_amount' => $item['precio'] * 100,
        ],
        'quantity' => 1,
    ];
}

$session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],
    'line_items' => $line_items,
    'mode' => 'payment',
    'success_url' => 'http://localhost/stripe_success.php',
    'cancel_url' => 'http://localhost/stripe_cancel.php',
]);
?>

<script src="https://js.stripe.com/v3/"></script>
<script>
    const stripe = Stripe('pk_test_tu_clave_publica');
    stripe.redirectToCheckout({ sessionId: '<?= $session->id ?>' });
</script>
