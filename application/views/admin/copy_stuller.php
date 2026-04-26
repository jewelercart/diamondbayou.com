<head>
    <style>
        .paging {
            margin: 10px 0 20px 0;
        }
        
        .paging a {
            display: inline-block;
            padding: 5px 10px;
            border: 1px solid #999;
            margin-right: 5px;
            text-decoration: none;
            color: #333;
            border-radius: 4px;
        }
        
        .paging a.active {
            background: #337ab7;
            color: #fff;
            font-weight: bold;
        }
        
        .paging span {
            padding: 5px 10px;
            color: #777;
        }
        
        .filter-row {
            display: flex;
            gap: 5px;
            margin-bottom: 20px;
        }
        .filter-row .filter-col {
            flex: 0.5;
        }
        .filter-row select {
            width: 50%;
            padding: 3px;
        }
    </style>
</head>

<div class="inner">
<script>
function submit_stuller_form() {

        var dataString = $('#addEditForm').serialize();

        $.ajax({
         type: "POST",
         url: base_url+'admin/managed_stuller_page/<?php echo $page_option; ?>',
         data: dataString,
         success: function(response) {
                $("#view_stuller_form").html('<div class="success_msg"> ' + response + ' </div>');
        },
                    error: function(){alert('Error ');}
     });
}

function update_stuller_form(stuller_id) {

    var formData = $('#addEditForm').serialize();

    $.ajax({
        type: "POST",
        url: base_url + "admin/update_stuller_price/" + stuller_id,
        data: formData,
        success: function(response) {
            $("#view_stuller_form").html(
                '<div class="success_msg">' + response + '</div>'
            );
        },
        error: function() {
            $("#view_stuller_form").html(
                'update failed'
            );
        }
    });
}

function view_options_block(blockID) {
    $("#"+blockID).show();
}


document.addEventListener("DOMContentLoaded", function() {

    function fetchJSON(url, params, callback) {
        const query = new URLSearchParams(params).toString();
        fetch(url + "?" + query)
            .then(res => res.json())
            .then(callback)
            .catch(err => console.error("Fetch error:", err));
    }

    function updateSelect(id, list, selectedValue) {
        const el = document.getElementById(id);
        if (!el) return;

        el.innerHTML = "";

        const optAll = document.createElement("option");
        optAll.value = "";
        optAll.textContent = "All";
        el.appendChild(optAll);

        list.forEach(function(item){
            const opt = document.createElement("option");
            opt.value = item;
            opt.textContent = item;
            if (item === selectedValue) opt.selected = true;
            el.appendChild(opt);
        });
    }

    function reloadDependentFilters() {
        const category = document.getElementById("catFilter").value;
        const mc1 = document.getElementById("mc1Filter").value;
        const mc2 = document.getElementById("mc2Filter").value;

        fetchJSON("<?= base_url('admin/get_stuller_filter_options'); ?>",
            { category: category, mc1: mc1, mc2: mc2 },
            function (data) {
                updateSelect("mc1Filter", data.mc1, mc1);
                updateSelect("mc2Filter", data.mc2, mc2);
                updateSelect("mc3Filter", data.mc3, "");
            }
        );
    }

    function autoSubmit() {
        document.getElementById("addEditForm").submit();
    }

    // --- SAFE EVENT BINDING ---
    const cat   = document.getElementById("catFilter");
    const mc1   = document.getElementById("mc1Filter");
    const mc2   = document.getElementById("mc2Filter");
    const mc3   = document.getElementById("mc3Filter");

    if (cat) {
        cat.addEventListener("change", function(){
            mc1.value = "";
            mc2.value = "";
            mc3.value = "";
            reloadDependentFilters();
            autoSubmit();
        });
    }

    if (mc1) {
        mc1.addEventListener("change", function(){
            mc2.value = "";
            mc3.value = "";
            reloadDependentFilters();
            autoSubmit();
        });
    }

    if (mc2) {
        mc2.addEventListener("change", function(){
            mc3.value = "";
            reloadDependentFilters();
            autoSubmit();
        });
    }

    if (mc3) {
        mc3.addEventListener("change", function(){
            autoSubmit();
        });
    }

});

</script>
<!--\\\\\\\ inner start \\\\\\-->
<div class="contentpanel">
    <!-- main menu start -->
        <div><?php echo admin_main_menu_list(); //// admin_mainmenu helper ?></div>
        <!-- main menu end -->
<div class="blue_man content_area">
<div class="blue_admin_box1">
<div class="addcountry_box">
  <div class="heading">
    <h1 class="hbb">Copy Stuller</h1>
    <br/>
  </div>
  <!-- Message Part -->
  <div style="width:100%;">
    <?php if(isset($submit_option) && !empty($submit_option)){ ?>
    <div class="success_msg"> <?php echo $submit_option; ?> </div>
    <?php } ?>
  </div>
  <div style="clear:both"></div>
  <div id="view_stuller_form"></div>
  <!-- End -->
  <div class="search_box">
    <form name="addEditForm" id="addEditForm" action="" method="get">   
<!--        <div class="submit_btn"><input type="submit" name="btn_submit" value="Submit <?php echo $stuller_title; ?>" /></div><br>-->
        <div class="col-md-10">
            <div class="filter-row">
        
                <!-- CATEGORY -->
                <div class="filter-col">
                    <label><b>Category</b></label><br>
                    <select name="category" id="catFilter">
                        <option value="">All</option>
                        <?php foreach($category_list as $c){ ?>
                            <option value="<?= $c ?>" <?= ($filter['category']==$c?'selected':'') ?>>
                                <?= $c ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
        
                <!-- MC1 -->
                <div class="filter-col">
                    <label><b>Merchandising Category 1</b></label>
                    <select name="mc1" id="mc1Filter">
                        <option value="">All</option>
                        <?php foreach($mc1_list as $m1){ ?>
                            <option value="<?= $m1 ?>" <?= ($filter['mc1']==$m1?'selected':'') ?>>
                                <?= $m1 ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
        
                <!-- MC2 -->
                <div class="filter-col">
                    <label><b>Merchandising Category 2</b></label>
                    <select name="mc2" id="mc2Filter">
                        <option value="">All</option>
                        <?php foreach($mc2_list as $m2){ ?>
                            <option value="<?= $m2 ?>" <?= ($filter['mc2']==$m2?'selected':'') ?>>
                                <?= $m2 ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
        
                <!-- MC3 -->
                <div class="filter-col">
                    <label><b>Merchandising Category 3</b></label>
                    <select name="mc3" id="mc3Filter">
                        <option value="">All</option>
                        <?php foreach($mc3_list as $m3){ ?>
                            <option value="<?= $m3 ?>" <?= ($filter['mc3']==$m3?'selected':'') ?>>
                                <?= $m3 ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
        
            </div>
        </div>
        <br>
        <div class="">
            <table class="form_table stuller_table_view">
                <?php echo $stuller_rows; ?>
            </table>
            
            <?php 
                $cur = $pagination['current'];
                $tot = $pagination['total'];
                
                // jumlah angka yg ditampilkan di kiri & kanan halaman aktif
                $range = 2;
                
                // tombol <
                $prev = ($cur > 1) ? $cur - 1 : 1;
                echo '<div class="paging">';
                echo '<a href="?page='.$prev.'">&laquo;</a>';
                
                // selalu tampilkan halaman 1
                if ($cur > ($range + 2)) {
                    echo '<a href="?page=1">1</a>';
                    echo '<span>…</span>';
                }
                
                // angka di sekitar halaman aktif
                for ($i = max(1, $cur-$range); $i <= min($tot, $cur+$range); $i++) {
                    if ($i == $cur) {
                        echo '<a class="active" href="?page='.$i.'">'.$i.'</a>';
                    } else {
                        echo '<a href="?page='.$i.'">'.$i.'</a>';
                    }
                }
                
                // tampilkan halaman terakhir
                if ($cur < ($tot - ($range + 1))) {
                    echo '<span>…</span>';
                    echo '<a href="?page='.$tot.'">'.$tot.'</a>';
                }
                
                // tombol >
                $next = ($cur < $tot) ? $cur + 1 : $tot;
                echo '<a href="?page='.$next.'">&raquo;</a>';
                
                echo '</div>';
                ?>
        </div>
    </form>
 </div>
  <!--\\\\\\\ inner end\\\\\\--> 
</div>
<!--\\\\\\\ wrapper end\\\\\\--> 
<!-- Modal -->
<?php echo popupsOtherBlockData(); ?>