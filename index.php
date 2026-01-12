<?php
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "bussiness557"; 
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) die("DB Connection Failed: " . $conn->connect_error);
$conn->set_charset("utf8mb4");

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8"); }

$msg = "";
$editing = false;
$editRow = [
  "id" => "",
  "prodct_name" => "",
  "category" => "",
  "date" => "",
  "purchase_price" => "",
  "selling_price" => "",
  "quantity" => ""
];

if (isset($_GET["delete"])) {
  $id = (int)$_GET["delete"];
  $stmt = $conn->prepare("DELETE FROM product WHERE id=?");
  $stmt->bind_param("i", $id);
  if ($stmt->execute()) $msg = "✅ Product deleted successfully.";
  else $msg = "❌ Delete failed.";
  $stmt->close();
  header("Location: index.php?msg=" . urlencode($msg));
  exit;
}

if (isset($_GET["edit"])) {
  $editing = true;
  $id = (int)$_GET["edit"];
  $stmt = $conn->prepare("SELECT * FROM product WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $res = $stmt->get_result();
  if ($row = $res->fetch_assoc()) {
    $editRow = $row;
  } else {
    $editing = false;
    $msg = "❌ Product not found.";
  }
  $stmt->close();
}

if (isset($_POST["save"])) {
  $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;

  $prodct_name   = trim($_POST["prodct_name"] ?? "");
  $category      = trim($_POST["category"] ?? "");
  $date          = trim($_POST["date"] ?? "");
  $purchase_price= trim($_POST["purchase_price"] ?? "");
  $selling_price = trim($_POST["selling_price"] ?? "");
  $quantity      = trim($_POST["quantity"] ?? "");

  

 
  $errors = [];
  if ($prodct_name === "") $errors[] = "Product name is required.";
  if ($category === "") $errors[] = "Category is required.";
  if ($date === "") $errors[] = "Date is required.";
  if ($purchase_price === "" || !is_numeric($purchase_price)) $errors[] = "Purchase price must be numeric.";
  if ($selling_price === "" || !is_numeric($selling_price)) $errors[] = "Selling price must be numeric.";
  if ($quantity === "" || !is_numeric($quantity)) $errors[] = "Quantity must be numeric.";

  if (count($errors) > 0) {
    $msg = "❌ " . implode(" ", $errors);
  } else {
    $purchase_price = (float)$purchase_price;
    $selling_price  = (float)$selling_price;
    $quantity       = (int)$quantity;

    if ($id > 0) {
      $stmt = $conn->prepare("UPDATE product SET prodct_name=?, category=?, date=?, purchase_price=?, selling_price=?, quantity=? WHERE id=?");
      $stmt->bind_param("sssddii", $prodct_name, $category, $date, $purchase_price, $selling_price, $quantity, $id);
      if ($stmt->execute()) $msg = "✅ Product updated successfully.";
      else $msg = "❌ Update failed: " . $conn->error;
      $stmt->close();
      header("Location: index.php?msg=" . urlencode($msg));
      exit;
    } else {
      $stmt = $conn->prepare("INSERT INTO product (prodct_name, category, date, purchase_price, selling_price, quantity) VALUES (?,?,?,?,?,?)");
      $stmt->bind_param("sssddi", $prodct_name, $category, $date, $purchase_price, $selling_price, $quantity);
      if ($stmt->execute()) $msg = "✅ Product added successfully.";
      else $msg = "❌ Insert failed: " . $conn->error;
      $stmt->close();
      header("Location: index.php?msg=" . urlencode($msg));
      exit;
    }
  }
}

if (isset($_GET["msg"])) $msg = $_GET["msg"];

$products = [];
$res = $conn->query("SELECT * FROM product ORDER BY id DESC");
if ($res) {
  while ($row = $res->fetch_assoc()) $products[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Product CRUD (Single Page)</title>
  <style>
    body{font-family:Arial,Helvetica,sans-serif;background:#f5f7fb;margin:0;padding:24px;}
    .wrap{max-width:1100px;margin:0 auto;}
    .card{background:#fff;border-radius:14px;padding:18px 18px;box-shadow:0 10px 25px rgba(0,0,0,.08);margin-bottom:18px;}
    h1{margin:0 0 12px 0;font-size:22px;}
    .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;}
    label{font-size:12px;color:#444;display:block;margin-bottom:6px;}
    input{width:100%;padding:10px 10px;border:1px solid #d9dce3;border-radius:10px;outline:none;}
    input:focus{border-color:#6b7cff;box-shadow:0 0 0 3px rgba(107,124,255,.15);}
    .actions{display:flex;gap:10px;margin-top:12px;}
    button,.btn{border:none;border-radius:10px;padding:10px 14px;cursor:pointer;font-weight:600;}
    button.primary{background:#2f6fed;color:#fff;}
    .btn.gray{background:#eef1f7;color:#333;text-decoration:none;display:inline-block;}
    .btn.red{background:#ffebee;color:#b71c1c;text-decoration:none;}
    .btn.blue{background:#e8f0ff;color:#1a4fbf;text-decoration:none;}
    .msg{padding:10px 12px;border-radius:10px;background:#eef7ee;color:#1b5e20;margin-bottom:12px;font-weight:600;}
    .msg.bad{background:#ffefef;color:#8a1f1f;}
    table{width:100%;border-collapse:collapse;background:#fff;border-radius:14px;overflow:hidden;}
    th,td{padding:12px 10px;border-bottom:1px solid #eef1f7;text-align:left;font-size:14px;}
    th{background:#f3f5fb;font-size:13px;color:#333;}
    .pill{padding:5px 10px;border-radius:999px;font-size:12px;font-weight:700;display:inline-block;}
    .ok{background:#e7f7ea;color:#1b5e20;}
    .no{background:#ffebee;color:#b71c1c;}
    .topbar{display:flex;align-items:center;justify-content:space-between;gap:12px;}
    @media(max-width:900px){.grid{grid-template-columns:1fr;}}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <div class="topbar">
        <h1>Product CRUD (Single Page)</h1>
        <a class="btn gray" href="index.php">Reset Form</a>
      </div>

      <?php if($msg): ?>
        <div class="msg <?php echo (str_starts_with($msg,'❌')?'bad':''); ?>">
          <?php echo h($msg); ?>
        </div>
      <?php endif; ?>

      <form method="POST">
        <input type="hidden" name="id" value="<?php echo h($editRow["id"]); ?>">

        <div class="grid">
          <div>
            <label>Product Name</label>
            <input type="text" name="prodct_name" value="<?php echo h($editRow["prodct_name"]); ?>" required>
          </div>
          <div>
            <label>Category</label>
            <input list="categories" name="category" value="<?php echo h($editRow["category"]); ?>" required>
            <datalist id="categories">
              <option value="Electronics">
              <option value="Clothing">
              <option value="Books">
              <option value="Home & Kitchen">
              <option value="Sports">
              <option value="Toys">
          </div>
          <div>
            <label>Date</label>
            <input type="date" name="date" value="<?php echo h($editRow["date"]); ?>" required>
          </div>

          <div>
            <label>Purchase Price</label>
            <input type="number" step="0.01" name="purchase_price" value="<?php echo h($editRow["purchase_price"]); ?>" required>
          </div>
          <div>
            <label>Selling Price</label>
            <input type="number" step="0.01" name="selling_price" value="<?php echo h($editRow["selling_price"]); ?>" required>
          </div>
          <div>
            <label>Quantity</label>
            <input type="number" step="1" min="0" name="quantity" value="<?php echo h($editRow["quantity"]); ?>" required>
          </div>
        </div>

        <div class="actions">
          <button class="primary" type="submit" name="save">
            <?php echo ($editing ? "Update Product" : "Add Product"); ?>
          </button>
          <?php if($editing): ?>
            <a class="btn gray" href="index.php">Cancel Edit</a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <div class="card">
      <h1>Products List</h1>

      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Category</th>
            <th>Date</th>
            <th>Purchase</th>
            <th>Selling</th>
            <th>Qty</th>
            <th>Status </th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if(count($products) === 0): ?>
            <tr><td colspan="9">No products found.</td></tr>
          <?php else: ?>
            <?php foreach($products as $p): ?>
              <?php
                $qty = (int)$p["quantity"];
                $status = ($qty > 0) ? "Available" : "Unavailable";
              ?>
              <tr>
                <td><?php echo h($p["id"]); ?></td>
                <td><?php echo h($p["prodct_name"]); ?></td>
                <td><?php echo h($p["category"]); ?></td>
                <td><?php echo h($p["date"]); ?></td>
                <td><?php echo h($p["purchase_price"]); ?></td>
                <td><?php echo h($p["selling_price"]); ?></td>
                <td><?php echo h($p["quantity"]); ?></td>
                <td>
                  <span class="pill <?php echo ($qty > 0 ? 'ok':'no'); ?>">
                    <?php echo h($status); ?>
                  </span>
                </td>
                <td>
                  <a class="btn blue" href="index.php?edit=<?php echo (int)$p["id"]; ?>">Edit</a>
                  <a class="btn red" href="index.php?delete=<?php echo (int)$p["id"]; ?>"
                     onclick="return confirm('Delete this product?');">Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
