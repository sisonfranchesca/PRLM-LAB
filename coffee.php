<?php 
    $user = 'Franchesca'; // Step 1, the users name
    $greet = 'Hello,'; // Step 2, hello

    if ($user !== '') { // Step 3, if statement
        $greet = 'Hello, '.''.$user; // Step 4, if statement has value
    }

    $product = 'Pre-made Instant Coffee'; // Step 5, product
    $cost = 150; // Step 6, cost of one pack

    // $counter = 1;
    // for ($counter <= 10) {
    //     echo $counter;
    //     echo '';
    //     echo $counter++;
    // }

    // $subtotal = $cost * $counter;
    // $discount = ($cost/100); 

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

        <h1><?php echo $greet; ?></h1>
        <h2>Pre-made instant coffee packs</h2>
    <table>
        <thead>
            <tr>
                <th>PACKS</th>
                <th>PRICE</th>
            </tr>
        </thead>

        <tbody>
                <td>1 Pack <?php echo $cost; ?></td>
        </tbody>
    </table>
    
        <?php require 'includes/footer.php'; ?> 
</body>
</html>