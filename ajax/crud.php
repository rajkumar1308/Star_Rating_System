<?php

include("../db/connection.php");

$action = $_POST['action'];
// ================= FETCH =================

if($action == "fetch"){

    $query = " SELECT b.*, AVG(r.rating) as avg_rating  FROM businesses b LEFT JOIN ratings r ON b.id = r.business_id GROUP BY b.id ";
    $result = mysqli_query($conn,$query);
    while($row = mysqli_fetch_assoc($result)){
        ?>

        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['address'] ?></td>
            <td><?= $row['phone'] ?></td>
            <td><?= $row['email'] ?></td>
            <td>
                <div class="avg-rating"
                     data-score="<?= round($row['avg_rating'],1) ?>">
                </div>
            </td>
            <td>
            <button
                class="btn btn-success rateBtn"
                data-id="<?= $row['id'] ?>"
            >
                Rate
            </button>

            <button
                class="btn btn-primary editBtn"
                data-id="<?= $row['id'] ?>"
                data-name="<?= $row['name'] ?>"
                data-address="<?= $row['address'] ?>"
                data-phone="<?= $row['phone'] ?>"
                data-email="<?= $row['email'] ?>"
            >
                Edit
            </button>

            <button
                class="btn btn-danger deleteBtn"
                data-id="<?= $row['id'] ?>"
            >
                Delete
            </button>
            </td>
        </tr>
        <?php
    }
}


// ================= ADD =================

if($action == "add"){

    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $query = "
    INSERT INTO businesses(name,address,phone,email)
    VALUES('$name','$address','$phone','$email')
    ";

    mysqli_query($conn,$query);

    echo "Inserted";
}



// ================= UPDATE =================

if($action == "update"){

    $id = $_POST['id'];

    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $query = "
    UPDATE businesses
    SET
    name='$name',
    address='$address',
    phone='$phone',
    email='$email'
    WHERE id='$id'
    ";

    mysqli_query($conn,$query);

    echo "Updated";
}

if($action == "delete"){
    $id = $_POST['id'];
    mysqli_query($conn,
    "DELETE FROM businesses WHERE id='$id'");
    echo "Deleted";
}

if($action == "save_rating"){
    $business_id = $_POST['business_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $rating = $_POST['rating'];

    // CHECK EXISTING USER
    $checkQuery = "
    SELECT * FROM ratings
    WHERE business_id='$business_id'
    AND (
        email='$email'
        OR phone='$phone'
    )
    ";
    $checkResult = mysqli_query($conn,$checkQuery);

    // UPDATE EXISTING

    if(mysqli_num_rows($checkResult) > 0){
        $existing = mysqli_fetch_assoc($checkResult);
        $rating_id = $existing['id'];
        $updateQuery = "
        UPDATE ratings
        SET
        name='$name',
        email='$email',
        phone='$phone',
        rating='$rating'
        WHERE id='$rating_id'
        ";
        mysqli_query($conn,$updateQuery);
        echo "Rating Updated";

    }
    // INSERT NEW
    else{
        $insertQuery = "
        INSERT INTO ratings(
            business_id, name, email, phone, rating) VALUES('$business_id', '$name', '$email', '$phone', '$rating' )";
        mysqli_query($conn,$insertQuery);
        echo "Rating Added";
    }
}

?>