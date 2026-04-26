<h1>Engagement Rings Listing</h1>

<!-- FILTER SUB CATEGORY -->
<div style="margin-bottom:15px;">
    <label><b>Filter by Category:</b></label>
    <select id="filter_sub_category" class="form-control" style="width:250px; display:inline-block;">
        <option value="">-- All --</option>
        <option value="Halo">Halo</option>
        <option value="Solitaire">Solitaire</option>
        <option value="Accented">Accented</option>
        <option value="Sculptural">Sculptural</option>
        <option value="Three Stone">Three Stone</option>
        <option value="Vintage">Vintage</option>
    </select>
</div>

<table id="results" style="display:none;"></table>

<script type="text/javascript">
document.addEventListener("DOMContentLoaded", function () {

    $("#results").flexigrid({
        url: '<?= SITE_URL ?>jcart_fashion_jewelry/getEngagementRingsListing/<?= $action ?>/<?= $view_type ?>/<?= $filter_id_no ?>/<?= $category_id ?>/<?= $item_sub_category ?>',
        dataType: 'json',
        colModel: [
            {display: 'ID', name: 'id', width: 50, sortable: true, align: 'center'},
            {display: 'Image', name: 'image', width: 180, sortable: false, align: 'center'},
            {display: 'Name', name: 'name', width: 220, sortable: true, align: 'left'},
            {display: 'Category', name: 'sub_category', width: 120, sortable: true, align: 'left'},
            {display: 'Price', name: 'price', width: 125, sortable: true, align: 'center'},
            {display: 'Retail Price', name: 'retail_price', width: 90, sortable: true, align: 'center'},
            {display: 'Metal', name: 'metal', width: 175, sortable: true, align: 'center'},
            {display: 'Carat', name: 'diamond_weight', width: 165, sortable: true, align: 'center'},
            {display: 'Item #', name: 'item_number', width: 100, sortable: true, align: 'center'}
        ],
        sortname: 'id',
        sortorder: 'DESC',
        usepager: true,
        rp: 50,
        width: 1100,
        height: 600,
        params: [
            {name: 'filter_sub_category', value: ""}
        ]
    });

    document.getElementById("filter_sub_category").addEventListener("change", function () {
        var selected = this.value;

        $("#results").flexOptions({
            params: [
                {name: 'filter_sub_category', value: selected}
            ]
        }).flexReload();
    });

});
</script>