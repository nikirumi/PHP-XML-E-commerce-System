<?php
    $xml = new domdocument("1.0");
    $xml->load('../../data/xml/users.xml');
    $root = $xml->getElementsByTagName("users")[0];
    $users = $xml->getElementsByTagName('user');

    if (isset($_POST["delete"]))
    {
        $id = $_POST["id"];     
        echo $id;
        foreach($users as $user)
        {
            $searchID = $user->getAttribute("id"); 

            if($searchID == $id)
            {
                $root->removeChild($user);
                $xml->save("../../data/xml/users.xml");
                echo "Record saved!! <a href='admin_view_users.php'>Back</a>  <br>";
            }
        }
    }

?>