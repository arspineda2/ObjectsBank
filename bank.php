<?php //Pineda, Angel Raphaelle S. - WD 201
//Step #6  
require_once 'classes/Account.php';  
require_once 'classes/Customer.php'; 

$account = //Step #7 indexed array is created
[
    new Account(20489446, 'Checking', -20.00),
    new Account(20148896, 'Savings', 380.00),
    new Account(20997754, 'Payroll', 8500.50), // added third and fourth account
    new Account(20561239, 'Loan', -12500.75)
];

//Step #8 new Customer object is created to represent the customer
$customer = new Customer('Angel', 'Pineda', 'pinedaangelraphaelle@gmail.com', 'PassWord123', $account);
include 'includes/header.php'; 
?>

<h1>NAME: <?= $customer->getFullName(); ?></h1> <!---Step #9 getFullName() method returns the customer's full name--->

<table>

    <thead>
        <tr>
            <th>ACCOUNT NUMBER</th>
            <th>ACCOUNT TYPE</th>
            <th>BALANCE</th>
        </tr>
    </thead>

    <tbody>
        <?php // Step #10  loop through the array
        foreach ($customer->accounts as $account): 
            $isOverdrawn = $account->getBalance() ? 'overdrawn' : 'important';
        ?>
            <tr> <!---Step #11 account number and type aree shown to the page--->
                <td>
                    <?= $account->number; ?>
                </td>
                
                <td>
                    <?= $account->type; ?>
                </td>
                
                <td class="<?= $isOverdrawn; ?>">
                    ₱ <?= number_format($account->balance, 0); ?> <!---Currency to Peso--->
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>

</table>

<?php include 'includes/footer.php'; ?>