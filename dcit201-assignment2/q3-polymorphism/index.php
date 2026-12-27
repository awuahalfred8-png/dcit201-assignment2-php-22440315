<?php
// Name: Alfred Kwame Awuah | Student ID: 22440315 | Question 3
declare(strict_types=1);

require __DIR__ . '/payments.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111111'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];
$totalFees = 0.0;
foreach ($methods as $m) {
    echo checkout($m, 200) . "\n";
    $totalFees += $m->getFee(200);
}
printf("Total fees: GHS %.2f\n", $totalFees);

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo "Rejected: {$e->getMessage()}\n";
}
