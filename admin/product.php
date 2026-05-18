<?php 
include '../connection.php';
include 'header.php'; 



if(isset($_POST['submit'])){
    echo "Form submitted!";
}
if(isset($_POST['submit'])){

    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $unit = $_POST['unit'];
    $category = $_POST['category'];
    $stocks = $_POST['stocks'];
    $description = $_POST['description'];

    // Image Upload
    $image = $_FILES['product_image']['name'];
    $tmp   = $_FILES['product_image']['tmp_name'];

    $folder = "uploads/";

    if(!is_dir($folder)){
        mkdir($folder, 0777, true);
    }

    $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png'];

    if(!in_array($ext, $allowed)){
        die("Only JPG, JPEG, PNG allowed");
    }

    $new_name = time() . "." . $ext;

    if(move_uploaded_file($tmp, $folder.$new_name)){

            $login_id = $_SESSION['logged_id'];
        $query = "INSERT INTO products 
        (user_id, product_name, price, quantity, unit, category, stocks, description, image)
        VALUES 
        ('$login_id','$name','$price','$quantity','$unit','$category','$stocks','$description','$new_name')";

        if(mysqli_query($connection, $query)){
            echo "<script>alert('Product Added Successfully'); window.location='index.php';</script>";
        }else{
            echo "Database Error";
        }

    }else{
        echo "Image Upload Failed";
    }
}
?>
<?php
$query = "SELECT * FROM products";
$result = mysqli_query($connection, $query);
$products = [];
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        $products[] = $row;
    }
}

?>


<div class="container py-5">
    <div class="d-flex flex-column flex-md-row align-items-start justify-content-between mb-4 gap-3">
        <div>
            <h1 class="h2 mb-1">Product Manager</h1>
            <p class="text-muted mb-0">Manage your products with add, edit and delete functionality.</p>
        </div>
        <button id="addProductBtn" type="button" class="btn btn-primary" data-bs-toggle="modal"
            data-bs-target="#productModal">Add Product</button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Price</th>
                            <th scope="col">Category</th>
                            <th scope="col">Qty</th>
                            <th scope="col">Unit</th>
                            <th scope="col">Stocks</th>
                            <th scope="col">Description</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="productTableBody">
                        <?php foreach($products as $product): ?>
                        <tr>
                            <td><?php echo $product['product_name']; ?></td>
                            <td>₹<?php echo number_format($product['price'], 2); ?></td>
                            <td><?php echo $product['category']; ?></td>
                            <td><?php echo $product['quantity']; ?></td>
                            <td><?php echo $product['unit']; ?></td>
                            <td><?php echo $product['stocks']; ?></td>
                            <td><?php echo $product['description']; ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">Edit</button>
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div id="emptyMessage" class="text-center py-5">
                <p class="text-muted">No products added yet. Click "Add Product" to get started.</p>
            </div>
        </div>
    </div>
</div>

<!-- Product Modal -->
<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModalLabel">Add Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="productForm" action="product.php" method="POST" enctype="multipart/form-data">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="productName" class="form-label">Product Name</label>
                            <input type="text"  name="product_name" class="form-control" id="productName" placeholder="Enter product name"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label for="productPrice" name="price" class="form-label">Price</label>
                            <input type="number" name="price" step="0.01" class="form-control" id="productPrice" placeholder="0.00"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Quantity</label>
                            <input type="number" name="quantity" class="form-control" placeholder="Enter quantity">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Unit</label>
                            <select name="unit" class="form-select">
                                <option value="">Select Unit</option>
                                <option value="kg">Kilogram (kg)</option>
                                <option value="g">Gram (g)</option>
                                <option value="ltr">Liter (ltr)</option>
                                <option value="ml">Milliliter (ml)</option>
                                <option value="pcs">Pieces (pcs)</option>
                                <option value="dozen">Dozen</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Select Category</label>
                            <select name="category" class="form-select">
                                <option value="fruits"> Fruits</option>
                                <option value="vegetables"> Vegetables</option>
                                <option value="grains"> Grains</option>
                                <option value="pulses"> Pulses</option>
                                <option value="dairy"> Dairy</option>

                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="productStocks" class="form-label">Stocks</label>
                            <input type="number" name="stocks" class="form-control" id="productStocks" placeholder="0" required>
                        </div>
                        <div class="col-md-6">
                            <label for="productDescription" class="form-label">Description</label>
                            <textarea class="form-control"  name="description" id="productDescription" rows="3"
                                placeholder="Enter product description"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label>Product Image</label>
                            <input type="file" name="product_image" accept=".jpg,.svg , .jpeg, .png"
                                class="form-control" required>
                        </div>

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button id="saveProductBtn" type="submit" name="submit" class="btn btn-primary">Save
                            Product</button>
                    </div>
                </form>
            </div>
            <div class="modal-footer">

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
</script>


</body>

</html>

