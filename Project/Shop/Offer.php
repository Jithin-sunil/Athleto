<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

// Ensure product id is provided
$productId = isset($_GET['pid']) ? $_GET['pid'] : '';


// Handle delete
if (isset($_GET['did'])) {
	$delId = $_GET['did'];
	$delQry = "DELETE FROM tbl_offer WHERE offer_id='" . $delId . "'";
	$Con->query($delQry);
	?>
	<script>
		alert("Offer Deleted");
		window.location = "Offer.php?pid=<?php echo $productId ?>";
	</script>
	<?php
	exit();
}

// Handle submit
if (isset($_POST['btn_submit'])) {
	$fromDate = $_POST['txt_from'];
	$toDate = $_POST['txt_to'];
	$percentage = $_POST['txt_percentage'];

	// Basic validation
	$valid = true;
	if ($fromDate === '' || $toDate === '' || $percentage === '') {
		$valid = false;
	}
	if ($valid) {
		$insQry = "INSERT INTO tbl_offer(product_id, offer_fromdate, offer_todate, offer_percentage) VALUES ('" . $productId . "','" . $fromDate . "','" . $toDate . "','" . $percentage . "')";
		if ($Con->query($insQry)) {
			?>
			<script>
				alert("Offer Added");
				window.location = "Offer.php?pid=<?php echo $productId ?>";
			</script>
			<?php
			exit();
		}
	}
}
?>

<div class="offer-container">
    <div class="offer-card">
        <h3 class="offer-title">Manage Product Offer</h3>
        <form action="" method="post" name="form1" id="form1" class="offer-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="txt_from">From Date</label>
                    <input type="date" name="txt_from" id="txt_from" class="form-control" required />
                </div>
                <div class="form-group">
                    <label for="txt_to">To Date</label>
                    <input type="date" name="txt_to" id="txt_to" class="form-control" required />
                </div>
            </div>
            <div class="form-group">
                <label for="txt_percentage">Offer Percentage (%)</label>
                <input type="number" name="txt_percentage" id="txt_percentage" class="form-control" min="1" max="99" step="1" required />
            </div>
            <div class="form-actions">
                <input type="submit" name="btn_submit" id="btn_submit" value="Add Offer" class="btn-submit" />
            </div>
        </form>
    </div>

    <div class="offer-list-card">
        <h3 class="offer-list-title">Existing Offers</h3>
        <table class="offer-table">
            <thead>
                <tr>
                    <th>SI.NO</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Percentage</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selOffersQry = "SELECT * FROM tbl_offer WHERE product_id='" . $productId . "' ORDER BY offer_fromdate DESC";
                $sel = $Con->query($selOffersQry);
                if ($sel->num_rows > 0) {
                    while ($data = $sel->fetch_assoc()) {
                        $i++;
                ?>
                <tr>
                    <td><?php echo $i ?></td>
                    <td><?php echo date("d-m-Y", strtotime($data['offer_fromdate'])) ?></td>
                    <td><?php echo date("d-m-Y", strtotime($data['offer_todate'])) ?></td>
                    <td><?php echo $data['offer_percentage'] ?>%</td>
                    <td><a href="Offer.php?pid=<?php echo $productId ?>&did=<?php echo $data['offer_id'] ?>" class="btn-delete" onclick="return confirm('Delete this offer?');">Delete</a></td>
                </tr>
                <?php
                    }
                } else {
                ?>
                <tr>
                    <td colspan="5" class="no-data">No offers found for this product.</td>
                </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<style>
    .offer-container {
        padding: 40px 20px;
        background-color: #f5f5f5;
    }
    .offer-card, .offer-list-card {
        background: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        margin: 0 auto 30px;
        max-width: 800px;
    }
    .offer-title, .offer-list-title {
        text-align: center;
        font-size: 22px;
        font-weight: 700;
        color: #111;
        margin-bottom: 25px;
    }
    .offer-form .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    .offer-form .form-group {
        margin-bottom: 20px;
    }
    .offer-form .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #555;
    }
    .offer-form .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 16px;
    }
    .offer-form .form-actions {
        text-align: center;
        margin-top: 10px;
    }
    .offer-form .btn-submit {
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
    .offer-form .btn-submit:hover {
        background-color: #e65a50;
    }
    .offer-table {
        width: 100%;
        border-collapse: collapse;
    }
    .offer-table th, .offer-table td {
        border: 1px solid #e9e9e9;
        padding: 12px 15px;
        text-align: center;
        vertical-align: middle;
    }
    .offer-table thead {
        background-color: #f8f9fa;
    }
    .offer-table th {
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
