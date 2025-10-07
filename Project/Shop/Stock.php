<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

if (isset($_POST["btnsave"])) {
    $quantity = $_POST["txtqty"];
    $insQry = "INSERT INTO tbl_stock(stock_date, stock_qty, product_id) VALUES (curdate(), '" . $quantity . "', '" . $_GET["pid"] . "')";
    if ($Con->query($insQry)) {
?>
        <script>
            alert('Stock Added Successfully');
            window.location = 'Stock.php?pid=<?php echo $_GET["pid"]; ?>';
        </script>
    <?php
    }
}

if (isset($_GET["did"])) {
    $id = $_GET["did"];
    $delQry = "DELETE FROM tbl_stock WHERE stock_id='" . $id . "'";
    if ($Con->query($delQry)) {
    ?>
        <script>
            alert('Stock Entry Deleted');
            window.location = 'Stock.php?pid=<?php echo $_GET["pid"]; ?>';
        </script>
<?php
    }
}

$productId = $_GET["pid"];

$selTotalStock = "SELECT SUM(stock_qty) as total_stock FROM tbl_stock WHERE product_id='" . $productId . "'";
$resTotalStock = $Con->query($selTotalStock);
$dataTotalStock = $resTotalStock->fetch_assoc();
$totalStockAdded = $dataTotalStock['total_stock'] ? $dataTotalStock['total_stock'] : 0;

$selTotalSold = "SELECT SUM(cart_qty) as total_sold FROM tbl_cart WHERE product_id='" . $productId . "' AND cart_status > 0";
$resTotalSold = $Con->query($selTotalSold);
$dataTotalSold = $resTotalSold->fetch_assoc();
$totalStockSold = $dataTotalSold['total_sold'] ? $dataTotalSold['total_sold'] : 0;

$remainingStock = $totalStockAdded - $totalStockSold;
?>

<div class="stock-container">
    <div class="stock-management-area">
        <div class="stock-add-card">
            <h3 class="stock-card-title">Add Stock</h3>
            <form id="form1" name="form1" method="post" action="" class="stock-add-form">
                <div class="form-group">
                    <label for="txtqty">Quantity</label>
                    <input type="number" name="txtqty" id="txtqty" class="form-control" required autocomplete="off" />
                </div>
                <div class="form-actions">
                    <input type="submit" name="btnsave" id="btnsubmit" value="Add Stock" class="btn-submit" />
                </div>
            </form>
        </div>

        <div class="stock-summary-card">
            <h3 class="stock-card-title">Stock Summary</h3>
            <div class="summary-grid">
                <div class="summary-item total-added">
                    <p>Total Stock Added</p>
                    <span><?php echo $totalStockAdded; ?></span>
                </div>
                <div class="summary-item total-sold">
                    <p>Total Stock Sold</p>
                    <span><?php echo $totalStockSold; ?></span>
                </div>
                <div class="summary-item remaining">
                    <p>Remaining Stock</p>
                    <span><?php echo $remainingStock; ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="stock-history-card">
        <h3 class="stock-card-title">Stock History</h3>
        <div class="table-responsive">
            <table class="stock-history-table">
                <thead>
                    <tr>
                        <th>Sl no</th>
                        <th>Date</th>
                        <th>Quantity</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 0;
                    $selQry = "SELECT * FROM tbl_stock WHERE product_id='" . $_GET["pid"] . "' ORDER BY stock_date DESC";
                    $res = $Con->query($selQry);
                    if ($res->num_rows > 0) {
                        while ($row = $res->fetch_assoc()) {
                            $i++;
                    ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo date("d-m-Y", strtotime($row["stock_date"])); ?></td>
                        <td><?php echo $row["stock_qty"]; ?></td>
                        <td><a href="Stock.php?did=<?php echo $row["stock_id"]; ?>&pid=<?php echo $_GET["pid"]; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this stock entry?');">Delete</a></td>
                    </tr>
                    <?php
                        }
                    } else {
                    ?>
                    <tr>
                        <td colspan="4" class="no-data">No Stock History Found</td>
                    </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .stock-container {
        padding: 40px 20px;
        background-color: #f5f5f5;
    }
    .stock-management-area {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 30px;
        margin: 0 auto 30px;
        max-width: 1200px;
    }
    .stock-add-card, .stock-summary-card, .stock-history-card {
        background: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
    .stock-history-card {
        max-width: 1200px;
        margin: 0 auto;
    }
    .stock-card-title {
        text-align: center;
        font-size: 22px;
        font-weight: 700;
        color: #111;
        margin-bottom: 25px;
    }
    .stock-add-form .form-group {
        margin-bottom: 20px;
    }
    .stock-add-form .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #555;
    }
    .stock-add-form .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 16px;
    }
    .stock-add-form .form-actions {
        text-align: center;
        margin-top: 10px;
    }
    .stock-add-form .btn-submit {
        background-color: #ff6f61;
        color: #fff;
        padding: 12px 30px;
        border: none;
        border-radius: 4px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.3s;
    }
    .stock-add-form .btn-submit:hover {
        background-color: #e65a50;
    }
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        text-align: center;
    }
    .summary-item {
        padding: 20px;
        border-radius: 8px;
        color: #fff;
    }
    .summary-item p {
        margin: 0 0 10px 0;
        font-weight: 500;
        font-size: 16px;
    }
    .summary-item span {
        font-size: 32px;
        font-weight: 700;
    }
    .total-added { background-color: #007bff; }
    .total-sold { background-color: #28a745; }
    .remaining { background-color: #ffc107; color: #212529; }
    .table-responsive {
        overflow-x: auto;
    }
    .stock-history-table {
        width: 100%;
        border-collapse: collapse;
    }
    .stock-history-table th, .stock-history-table td {
        border: 1px solid #e9e9e9;
        padding: 12px 15px;
        text-align: center;
        vertical-align: middle;
    }
    .stock-history-table thead {
        background-color: #f8f9fa;
    }
    .stock-history-table th {
        font-weight: 600;
        color: #333;
    }
    .btn-delete {
        color: #fff;
        background-color: #dc3545;
        padding: 8px 15px;
        border-radius: 4px;
        text-decoration: none;
        font-weight: 500;
        transition: background-color 0.3s;
    }
    .btn-delete:hover {
        background-color: #c82333;
        color: #fff;
    }
    .no-data {
        text-align: center;
        padding: 20px;
        color: #777;
    }
</style>

<?php
include("Foot.php");
?>
