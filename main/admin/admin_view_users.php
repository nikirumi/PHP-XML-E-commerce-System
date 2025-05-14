<?php

    include ("../conn.php");
    session_start();

    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: admin_login.php');
        exit();
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1">
        <tr>
            <th>ID/Username</th>
            <th>Name</th>
            <th>Email</th>
            <th>Address</th>
            <th></th>
            <!-- <th>Active Status</th> -->
        </tr>

        <?php
                $xml = new DOMDocument();
                $xml->load('../../data/xml/users.xml');
                $users = $xml->getElementsByTagName('user');
        ?>

        <?php foreach ($users as $user) { ?>
            <?php
                $mdl = $user->getElementsByTagName("mname")[0]->nodeValue;
                $mdlI = substr($mdl,0, 1);
            ?>
                <tr> 
                    <td> <?php echo $user->getAttribute("id"); ?> </td>
                    <td> <?php echo $user->getElementsByTagName("fname")[0]->nodeValue ." ". $mdlI , "." , " ". $user->getElementsByTagName("lname")[0]->nodeValue; ?> </td>
                    <td> <?php echo $user->getElementsByTagName("email")[0]->nodeValue; ?> </td>
                    <td> <?php echo $user->getElementsByTagName("address")[0]->nodeValue; ?> </td>
                
                    <td>
                        <form action="delete_users.php" method="POST" style="display:inline" onclick="return confirm('Are you sure you want to remove this User?')"> 
                            <input type="hidden" name="id" value="<?php echo $user->getAttribute("id"); ?>">
                            <input type="submit" name="delete" value="Delete">
                        </form>
                    </td>

                </tr>
            <?php } ?>

    </table>
    
</body>
</html>
