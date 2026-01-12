<?php

include "connection.php";

include "crud.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Customer Management</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/main.css">
</head>

<body>


<?php include "header.php" ?>
    <div class="container">

        <div class="text-center">
            <h2> Customer Management</h2>
        </div>

        <hr>

        <h4> Customer Form </h4>
        <div><?php if(isset($info)) echo $info; ?></div>
        <form id="form_customer" method="POST" action="">

            <div class="mb-3">
                <label>Name</label>
                <input type="text" class="form-control" id="name" name="name" required value="<?php if (isset($row['name'])) echo $row['name']; ?>">
            </div>

            <div class="mb-3">
                <label>Gender</label>
                <select class="form-control" id="gender" name="gender">
                    <option value="M" <?php if(isset($row['gender']) && $row['gender'] == "M") echo "selected"; ?> > Male </option>
                    <option value="F" <?php if(isset($row['gender']) && $row['gender'] == "F") echo "selected"; ?> > Female </option>
                </select>
            </div>

            <div class="mb-3">
                <label>Phone</label>
                <input type="text" class="form-control" id="phone" name="phone" required value="<?php if (isset($row['phone'])) echo $row['phone']; ?>">
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" class="form-control" id="email" name="email" required value="<?php if (isset($row['email'])) echo $row['email']; ?>">
            </div>

            <div class="mb-3">
                <label>Address</label>
                <input type="text" class="form-control" id="address" name="address" value="<?php if (isset($row['address'])) echo $row['address']; ?>">
            </div>

            <input type="submit" class="btn btn-success float-right btn-lg" id="submit" name="submit" value="Submit">
            <input type="reset" class="btn btn-info btn-lg" id="submit" name="submit" value="Clear">

        </form>

    </div>

    <br>
    <hr>

    <div class="container">

        <h4>Customer Table</h4>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if(isset($data)) echo $data; ?>
            </tbody>
        </table>
    </div>

    <br>

    <script src="js/jquery-3.4.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>