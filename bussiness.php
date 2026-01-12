<?php
// 1. Database Connection
$conn = new mysqli("localhost", "root", "", "stdb557");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$update_mode = false;
$id = ""; $full_name = $pob = $dob = $gender = $addr = $tel = $em = "";

// 2. CREATE / UPDATE Logic
if (isset($_POST['save'])) {
    $id_val    = $_POST['id'];
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $pob       = mysqli_real_escape_string($conn, $_POST['pob']);
    $dob       = $_POST['dob'];
    $gender    = $_POST['gender'];
    $addr      = mysqli_real_escape_string($conn, $_POST['address']);
    $tel       = mysqli_real_escape_string($conn, $_POST['tel']);
    $em        = mysqli_real_escape_string($conn, $_POST['email']);
    $reg       = $_POST['reg_date'];

    if (!empty($id_val)) {
        $sql = "UPDATE students SET full_name='$full_name', pob='$pob', dob='$dob', gender='$gender', address='$addr', tel='$tel', email='$em', reg_date='$reg' WHERE id=$id_val";
        $status = "updated";
    } else {
        $sql = "INSERT INTO students (full_name, pob, dob, gender, address, tel, email, reg_date) VALUES ('$full_name', '$pob', '$dob', '$gender', '$addr', '$tel', '$em', '$reg')";
        $status = "registered";
    }

    if ($conn->query($sql) === TRUE) {
        header("location: bussiness.php?msg=$status#studentTable");
        exit();
    }
}

// 3. DELETE Logic
if (isset($_GET['delete'])) {
    $id_del = $_GET['delete'];
    $conn->query("DELETE FROM students WHERE id=$id_del");
    header("location: bussiness.php?msg=deleted#studentTable");
    exit();
}

// 4. FETCH for EDIT Logic
if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $update_mode = true;
    $result = $conn->query("SELECT * FROM students WHERE id=$id_edit");
    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        $id = $row['id']; $full_name = $row['full_name']; $pob = $row['pob'];
        $dob = $row['dob']; $gender = $row['gender']; $addr = $row['address'];
        $tel = $row['tel']; $em = $row['email'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Management CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; padding: 20px 0; scroll-behavior: smooth; }
        .huge-card { border: none; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); background: #fff; padding: 3rem; }
        .gender-group { background: #f8f9fa; padding: 7px 15px; border-radius: 8px; border: 1px solid #dee2e6; height: 48px; display: flex; align-items: center; gap: 20px; }
        .form-label { font-weight: 700; color: #344767; }
        /* Style for the alert row inside table */
        .alert-row td { padding: 0 !important; border: none !important; }
        .table-alert { border-radius: 0; margin: 0; border-left: none; border-right: none; }
    </style>
</head>
<body>

<div class="container-fluid px-5">
    <div class="card huge-card mb-5">
        <h3 class="mb-4"><?php echo $update_mode ? "Update Student" : "Student Registration"; ?></h3>
        <form action="bussiness.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <div class="row mb-4">
                <div class="col-md-4">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control form-control-lg" value="<?php echo $full_name; ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Place of Birth</label>
                    <input type="text" name="pob" class="form-control form-control-lg" value="<?php echo $pob; ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="dob" class="form-control form-control-lg" value="<?php echo $dob; ?>" required>
                </div>
            </div>
            <div class="row mb-4">
                <div class="col-md-4">
                    <label class="form-label">Gender</label>
                    <div class="gender-group">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="gender" value="Male" <?php if($gender=="Male" || $gender=="") echo "checked"; ?> required>
                            <label class="form-check-label">Male</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="gender" value="Female" <?php if($gender=="Female") echo "checked"; ?> required>
                            <label class="form-check-label">Female</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" class="form-control form-control-lg" value="<?php echo $addr; ?>" required>
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-md-4">
                    <label class="form-label">Telephone</label>
                    <input type="tel" name="tel" class="form-control form-control-lg mb-3" value="<?php echo $tel; ?>" required>
                    <div class="d-flex gap-2">
                        <button type="submit" name="save" class="btn btn-primary btn-lg  shadow"><?php echo $update_mode ? 'Update ' : 'Register'; ?></button>
                        <a href="bussiness.php" class="btn btn-secondary btn-lg">Reset</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control form-control-lg" value="<?php echo $em; ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Registration Date</label>
                    <input type="date" name="reg_date" class="form-control form-control-lg" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
            </div>
        </form>
    </div>

    <div id="studentTable" class="bg-white p-4 rounded shadow-sm border">
        <h3 class="mb-4">Registered Students List</h3>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>POB</th>
                        <th>DOB</th>
                        <th>Gender</th>
                        <th>Address</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Reg. Date</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(isset($_GET['msg'])): ?>
                        <tr class="alert-row" id="auto-alert-row">
                            <td colspan="10">
                                <?php 
                                    $type = ($_GET['msg'] == 'deleted') ? 'danger' : 'success';
                                    $icon = ($_GET['msg'] == 'deleted') ? 'bi-trash-fill' : 'bi-check-circle-fill';
                                ?>
                                <div class="alert alert-<?php echo $type; ?> table-alert py-2 text-center" role="alert">
                                    <i class="bi <?php echo $icon; ?> me-2"></i> 
                                    Student data has been <strong><?php echo $_GET['msg']; ?></strong> successfully!
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php
                    $res = $conn->query("SELECT * FROM students ORDER BY id DESC");
                    if ($res && $res->num_rows > 0):
                        while ($row = $res->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td class="fw-bold"><?php echo htmlspecialchars($row['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['pob']); ?></td>
                            <td><?php echo $row['dob']; ?></td>
                            <td><?php echo $row['gender']; ?></td>
                            <td><?php echo htmlspecialchars($row['address']); ?></td>
                            <td><?php echo htmlspecialchars($row['tel']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo $row['reg_date']; ?></td>
                            <td class="text-center" style="min-width: 120px;">
                                <a href="bussiness.php?edit=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning px-3 me-1">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <a href="bussiness.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger text-white px-3" onclick="return confirm('Delete this student?')">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="10" class="text-center py-4 text-muted">No student records found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Automatically hide the alert row after 3 seconds
    setTimeout(function() {
        let alertRow = document.getElementById('auto-alert-row');
        if(alertRow) {
            alertRow.style.display = 'none';
        }
    }, 3000);
</script>
</body>
</html>