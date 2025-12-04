<?php 
    $user = 'Franchesca'; // Step 1, the users name
    $pagbati = 'Hello,'.' '.$user; // Step 2, join string operation

    // Step 3, items, quantity, reg price, discount
    $offer = [
        ['name' => 'Mocha Frape', 'quantity' => 2, 'price' => 150, 'discount' => 130],
        ['name' => 'Special Latte', 'quantity' => 2, 'price' => 130, 'discount' => 120],
        ['name' => 'Pure Expresso', 'quantity' => 2, 'price' => 120, 'discount' => 110]
    ];
    
    $reg_price = $offer[0]['quantity'] * $offer[0]['price']; // Step 4, the original price
    $offer_price = $offer[0]['quantity'] * $offer[0]['discount']; // Step 5, the discounted price
    $saving = $offer_price - $reg_price; // Step 6, saved amount

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prlm's Cafe</title>
    <link href = "css/styles.css" rel = "stylesheet">

</head>
<body>
        <?php require 'includes/header.php' ?>

        <h1><?= $pagbati ?></h1> <!-- Step 7, shorthand echo, greetings -->

        <h1>Save Php<?= $saving ?>!</h1> <!-- Step 8, css circle top right corner -->

        <!-- Step 9, offer, quantity, name -->
        <p>Buy 2 and get 10% to 20% Discount. </p>
        <p>Limited Time Offer by Prlm's Cafe. </p>
        <p>Buy any of the coffee products and get that discount now.</p>

        <br> 

        <!-- Step 10, offer, reg/casual price -->
        <p>Buy two <?php echo $offer[0]['name']; ?> for Php <?php echo $offer_price; ?></p>
        <p>(Usual Price = Php <?php echo $reg_price; ?>)</p> 

        <?php require 'includes/footer.php'; ?> 
</body>
</html>