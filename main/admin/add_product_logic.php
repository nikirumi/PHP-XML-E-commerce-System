<?php

 if (isset($_POST["add"]))
    {

        $xml = new domdocument("1.0");
        $xml->load("../../data/xml/products.xml");
        $root = $xml->getElementsByTagName("products")[0];
        $products = $xml->getElementsByTagName("product");
        
        $id = 0;
        foreach($products as $product)
        {
            $id = (int) $product->getElementsByTagName("id")[0]->nodeValue;
        }
        $id++;

        if (isset($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = "../../assets/images/";
            $tmpName = $_FILES['img']['tmp_name'];
            $originalName = basename($_FILES['img']['name']);
            $targetFile = $uploadDir . $originalName;

            // Optionally, you can rename the file to avoid conflicts:
            // $ext = pathinfo($originalName, PATHINFO_EXTENSION);
            // $newFileName = "product_" . time() . "." . $ext;
            // $targetFile = $uploadDir . $newFileName;

            if (move_uploaded_file($tmpName, $targetFile)) {
                $imgPath = "../../assets/images/" . $originalName; // Save relative path for XML
            } else {
                die("❌ Failed to upload image.");
            }
        } else {
            die("❌ Image upload error.");
        }

        $name = $_POST["name"];     
         $price = number_format((float)$_POST["price"], 2, '.', ''); 
        $description = $_POST["description"];     
        $quantity = $_POST["quantity"];     
        $tags = $_POST["tags"];   
        $category = $_POST["category"];     

        $newProduct = $xml->createElement("product");
        $newProduct->setAttribute("category", $category);
        $root->appendChild($newProduct);

        $newProduct->appendChild($xml->createElement("id", $id));
        $newProduct->appendChild($xml->createElement("img", $imgPath));
        $newProduct->appendChild($xml->createElement("name", $name));
        $newProduct->appendChild($xml->createElement("description", $description));
        $newProduct->appendChild($xml->createElement("price", $price));
        $newProduct->appendChild($xml->createElement("quantity", $quantity));
        $newProduct->appendChild($xml->createElement("tags", $tags));


    $xml->save("../../data/xml/products.xml");
    echo "<script>alert('Product added successfully!'); window.location.href='manage_products.php';</script>";
    }




?>