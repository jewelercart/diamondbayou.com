<!DOCTYPE html>

<html lang="en">



<head>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>



    <?php include('include/head.php');?>

</head>



<body>

    <!-- header section -->

    <?php include('include/header.php');?>

    <!-- header section -->

<div class="container py-4">
  <div class="row g-4" id="diamond-container">  

</div>
</div>


<script>
$.ajax({
    url: "<?= site_url('diamonds/getCollectionListings/'.$cate_id.'/'.$sub_cate_id) ?>",
    type: "POST",
    dataType: "json",
    success: function(res) {

        let html = '';

        res.rows.forEach(function(row) {

            html += '<div class="col-md-6 col-lg-3 infinite-diamond-card"><div class="diamond-card position-relative p-0 border-0 px-3" style="text-align:center;">';
            html += row.cell[3]; // image
            html += '<h6>' + row.cell[1] + '</h6>'; // title
            html += '<p>' + row.cell[2] + '</p>'; // category
            html += '<div>' + row.cell[4] + '</div>'; // description + input
            html += '<strong>' + row.cell[5] + '</strong>'; // price
            html += '</div></div>';

        });

        $('#diamond-container').html(html);
    }
});</script>
    <?php include('include/footer.php');?>