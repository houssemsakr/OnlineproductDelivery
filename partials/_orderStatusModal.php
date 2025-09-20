<style>
/* CSS existant pour les cartes et la barre de suivi */
.card {
    position: relative;
    display: flex;
    flex-direction: column;
    min-width: 0;
    word-wrap: break-word;
    background-color: #fff;
    border: 1px solid rgba(0, 0, 0, 0.1);
    border-radius: 0.10rem;
}
.card-header {
    padding: 0.75rem 1.25rem;
    margin-bottom: 0;
    background-color: #fff;
    border-bottom: 1px solid rgba(0, 0, 0, 0.1);
}
.track {
    display: flex;
    height: 7px;
    margin: 50px 0 60px 0;
    background-color: #ddd;
    position: relative;
}
.track .step {
    flex-grow: 1;
    width: 25%;
    margin-top: -18px;
    text-align: center;
    position: relative;
}
.track .step.active:before {
    background: #FF5722;
}
.track .step.deactive:before {
    background: #030303;
}
.track .step .icon {
    display: inline-block;
    width: 40px;
    height: 40px;
    line-height: 40px;
    border-radius: 100%;
    background: #ddd;
}
.track .step.active .icon {
    background: #ee5435;
    color: #fff;
}
.track .step.deactive .icon {
    background: #030303;
    color: #fff;
}
.track .step .text {
    display: block;
    margin-top: 7px;
}
.btn-warning {
    color: #ffffff;
    background-color: #ee5435;
    border-color: #ee5435;
    border-radius: 1px;
}
.btn-warning:hover {
    background-color: #ff2b00;
    border-color: #ff2b00;
}
</style>

<?php 
$statusmodalsql = "SELECT * FROM `orders` WHERE `userId`= $userId";
$statusmodalresult = mysqli_query($conn, $statusmodalsql);

while($statusmodalrow = mysqli_fetch_assoc($statusmodalresult)){

    $orderid = $statusmodalrow['orderId'];
    $status = $statusmodalrow['orderStatus'];

    // Traduction du status en texte
    switch($status){
        case 0: $tstatus = "Order Placed."; break;
        case 1: $tstatus = "Order Confirmed."; break;
        case 2: $tstatus = "Preparing your Order."; break;
        case 3: $tstatus = "Your order is on the way!"; break;
        case 4: $tstatus = "Order Delivered."; break;
        case 5: $tstatus = "Order Denied."; break;
        default: $tstatus = "Order Cancelled."; break;
    }

    // Initialisation des variables pour la livraison
    $trackId = 'N/A';
    $deliveryBoyName = '';
    $deliveryBoyPhoneNo = '';
    $deliveryTime = 'N/A';

    if($status >= 1 && $status <= 4){
        $deliveryDetailSql = "SELECT * FROM `deliverydetails` WHERE `orderId`= $orderid";
        $deliveryDetailResult = mysqli_query($conn, $deliveryDetailSql);
        $deliveryDetailRow = mysqli_fetch_assoc($deliveryDetailResult);

        if($deliveryDetailRow){
            $trackId = $deliveryDetailRow['id'] ?? 'N/A';
            $deliveryBoyName = $deliveryDetailRow['deliveryBoyName'] ?? '';
            $deliveryBoyPhoneNo = $deliveryDetailRow['deliveryBoyPhoneNo'] ?? '';
            $deliveryTime = $deliveryDetailRow['deliveryTime'] ?? 'N/A';
        }

        if($status == 4) $deliveryTime = 'xx';
    }
?>

<!-- Modal -->
<div class="modal fade" id="orderStatus<?php echo $orderid; ?>" tabindex="-1" role="dialog" aria-labelledby="orderStatus<?php echo $orderid; ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="orderStatus<?php echo $orderid; ?>">Order Status</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="printThis">
                <div class="container p-0">
                    <article class="card">
                        <div class="card-body">
                            <h6><strong>Order ID:</strong> #<?php echo $orderid; ?></h6>
                            <article class="card">
                                <div class="card-body row">
                                    <div class="col"> <strong>Estimated Delivery time:</strong> <br><?php echo $deliveryTime; ?> minute </div>
                                    <div class="col"> <strong>Shipping By:</strong> <br> <?php echo $deliveryBoyName; ?> | <i class="fa fa-phone"></i> <?php echo $deliveryBoyPhoneNo; ?> </div>
                                    <div class="col"> <strong>Status:</strong> <br> <?php echo $tstatus; ?> </div>
                                    <div class="col"> <strong>Tracking #:</strong> <br> <?php echo $trackId; ?> </div>
                                </div>
                            </article>

                            <!-- Track steps -->
                            <div class="track">
                            <?php
                                $steps = [
                                    0 => 'Order Placed',
                                    1 => 'Order Confirmed',
                                    2 => 'Preparing your Order',
                                    3 => 'On the way',
                                    4 => 'Order Delivered'
                                ];

                                foreach($steps as $i => $text){
                                    $class = ($status >= $i) ? 'active' : 'deactive';
                                    $icon = ($class == 'active') ? 'fa-check' : (($status==5 || $status==6) ? 'fa-times' : 'fa-circle');
                                    echo "<div class='step $class'>
                                            <span class='icon'><i class='fa $icon'></i></span>
                                            <span class='text'>$text</span>
                                          </div>";
                                }

                                if($status == 5){
                                    echo "<div class='step deactive'><span class='icon'><i class='fa fa-times'></i></span><span class='text'>Order Denied</span></div>";
                                }
                                if($status == 6){
                                    echo "<div class='step deactive'><span class='icon'><i class='fa fa-times'></i></span><span class='text'>Order Cancelled</span></div>";
                                }
                            ?>
                            </div>

                            <a href="contact.php" class="btn btn-warning" data-abc="true">Help <i class="fa fa-chevron-right"></i></a>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
} // fin while
?>
