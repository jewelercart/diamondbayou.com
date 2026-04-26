    /// filter box id array list
    var id_box = ["set_metals_box", "set_metal_carat", "set_material", "set_band_width", "set_ring_type"]; //
    
    function setFilterDropBox(drop_box_id) {
        $("#" + drop_box_id + " .outer_drop_box").toggle();
             
        if( $("#" + drop_box_id + " .outer_drop_box").css('display') === 'block' ) {
           $("#" + drop_box_id + " .set_drop_box").addClass("hide_bottom_border");
           $("#" + drop_box_id + " .set_drop_box span").html("&#8743;");
        } else {
             $("#" + drop_box_id + " .set_drop_box").removeClass("hide_bottom_border");
             $("#" + drop_box_id + " .set_drop_box span").html("&#8744;");
        }
        
        for( var i = 0; i < id_box.length; i++ ) {
            if( drop_box_id !== id_box[i] ) {
                $("#" + id_box[i] + " .set_drop_box").removeClass("hide_bottom_border");
                $("#" + id_box[i] + " .set_drop_box span").html("&#8744;");
                $("#" + id_box[i] + " .outer_drop_box").hide();
            }            
        }
    }