var _PDP = {
    orientation : "",
    selProd : "",
    selSku : $("#skuId").text(),
    selMatNum : "",
    selName : "",
    selNameDefault : "",
    selColor : "",
    selSize : "",
    selMat : "",
    selPrice: "",
    productType: $("#productType").text(),
    JSONData : {},
    A : [],
    skuData : {},
    currProdImg : $('#current-product').attr('src'),
    add : 0,
    bName : "",
    selLocale : "",
    prev : [], // Previous selected product
    cur : [], // Current selected product
    sUrl : "",
    tNum : 0,
    tName : "",
    dTxt : "", // Default "Size" dropdown Text
    wish : "",
    addToWishList : "", //For Add to Wish list Success Message
    isMobile : (navigator.userAgent.match(/Android|webOS|BlackBerry|iPhone|iPad|iPod|Opera Mini|IEMobile/i)) ? true : false,
    isIPhone : (navigator.userAgent.match(/iPhone/i)) ? true : false,
    /*
     * Initialize PDP data & set variables
     */
    init: function() {
        var _this = this;
        var lang = $('#locale').val().toLowerCase();
        if (_this.isMobile) {
            $("body").addClass("isMobile");
        }
        _this.selLocale = "locale=" + $("#locale").val();
        
        //if ($("#pdp_shoes").length > 0) {
            _this.tNum = 6; // Location of Master List
            _this.tName = "availableSizes";  // Name of object descriptor for Master List
            //_this.dTxt = TRANS_this[1];
            _this.selProd = $("#cartProdId").val();
            _this.selName = $("#sku_name").html();
            if (!$(".salePrice").length) {
                _this.selPrice = $("#prd_price .regPrice").html();
            } else {
                _this.selPrice = '<span class="oldPrice">' + $(".oldPrice").html() + '</span>';
                _this.selPrice += '<span class="salePrice">' + $(".salePrice").html() + '</span>';
            }
            _this.state = $("#product_state").html();
            _this.selColor = $("#pdp_color").html();
            _this.cur = [_this.selProd,_this.selSku,_this.selName,_this.selColor,_this.selSize];
            _this.handleImageZoom();
            _this.handleImageDots();
            
        //};

        _this.loadProduct();
        
        /*
        var availColors = $("#available-colors");
        if ($("li",availColors).length <= 1) {
            availColors.hide();
            $("#available-colorsmob").parent("dd").hide();
        }*/
        
        _this.handleImageSlider();
        _this.removeOOSClassForComingSoonSizes();
        _this.productColorHover();
        
        $(window).resize(function() {
            _this.screenOrientation();
        }).trigger("resize");
        
        _this.handleSocial();
        
        $("img").error(function() {
            $(this).css({visibility:"hidden"});
        });
        
        if ($("#egiftcard-sku").length || $("#physicalgiftcard-sku").length) {
            var gcSel = $(".egift-form #drop2").length ?  $(".egift-form #drop2") : $(".pgift-card #drop2");
            _this.selSku = gcSel.find(".selected a").attr("data-sid");
        };
        if ($("#egiftcard-sku").length) _this.validateEGiftcard();
        
        $("#prod-social-cntr").insertBefore(".mobile-view");
        
        $("[data-reveal-id]").on("click", function() {
            $(this).addClass("last-focus");
        });
        $("#wishlist-text").on("click", function() {
            $("#add_favorite").click();
        });
        $("#add_favorite").on("click", function(e) {
            e.preventDefault();
            if (!$(this).hasClass("added") && !$(this).hasClass("fill")) {
                if (_this.addToListValid()) {
                if ($(this).hasClass("loggedin")) {
                        $(this).addClass("fill");
                        $("#wishlist-text").addClass("adding-ani");
                        _this.addItemToWishList();
                } else {
                    if (_this.addToListValid()) {
                        $("#add_favorite_list").click();
                    };
                };
                };
            } else {
                location = $(this).attr("href");
            };
        });
        
        _this.handleVideos();
        _this.loadCartScript();
        _this.updateSizeSelectUI();
        _this.handleSizeToolTipUI();
        _this.checkWishlistSku();
        _this.handleTrueFitUI();
        _this.notifyMe();
        _this.handleDatalayerEvents();
        _this.handleKlarnaMsg();
    },
    loadCartScript: function() {
        if (!$("#opcEnabled").length || ($("#opcEnabled").val() == "false")) {
            $.getScript("/static/www/new/js/cart_new.js", function() {
                //cartApp.init();
                cartApp.bindInputUI();
                cartApp.triggerInputUI();
                cartHelper.setErrMsgs($("#notifyMeErrorMsg").text());
            });
        } else {
            cartApp.triggerInputUI();
            cartHelper.setErrMsgs($("#notifyMeErrorMsg").text());
        };
    },
    /*
     * Hide available colors if only one
     */
    pageDisplay: function() {
        var availColors = $("#available-colors");
        if ($("li",availColors).length <= 1) {
            availColors.hide();
            $("#available-colorsmob").parent("dd").hide();
        }
    },
    /*
     * Checks if product is in user favorites
     */
    isFav: function() {
        var _this = this, bURL = "/browse/updateWishlist.jsp", userLoggedIn = true;
        if ((typeof dataLayer != "undefined") && (typeof dataLayer[0].user != "undefined") && !dataLayer[0].user.loggedIn) userLoggedIn = false;
        if (userLoggedIn) {
            $.ajax({
                url : bURL + "?productId="+ _this.selProd + "&skuId=" + _this.selSku + "&" + _this.selLocale,
                type : "POST",
                async : false,
                cache : false,
                dataType : "html",
                success : function(response) {
                    if (response.indexOf("true") !== -1) {
                        $("#addToWishlist").find("a").addClass("added");
                        $("#wishlist-text").addClass("added");
                    } else {
                        $("#addToWishlist").find("a").removeClass("added fill");
                        $("#wishlist-text").removeClass("added adding-ani");
                    };
                },
                error: function(w,t,f) {
                   //console.log(w + "\n" + t + "\n" + f);
                }
            });
        };
    },
    /*
     * Product dynamic content & click events
     */
    loadProduct: function() {
        var _this = this, wanelo = $("#share_wanelo"), prodChoices = $("#pdp_color, #pdp_size, #pdp_amount, #pdp_qty");
        /* Clear Values */
        //$("#cartSkuId, #giftSkuId").val("");
        $("#myDiv").text("");
        $("#pdp_qty").text("1");
        
        /* Product choices click events */
        prodChoices.on("click",function(){
            if ($(this).hasClass("active")) {
                prodChoices.removeClass('active');
            } else {
                prodChoices.removeClass('active');
                $(this).addClass("active");
            }
        });
        
        $("body").on("click", function(e){
            var trg = $(e.target).attr("id");
            if (trg != "pdp_color" && trg != "pdp_size" && trg != "pdp_qty" && trg != "pdp_amount") {
                prodChoices.removeClass("active");
            };
            $(this).find(".show-tp").removeClass("show-tp");
        });
        
        // Remove default SKU for shoes and apparel
        if ((_this.productType == "footwear-sku") || (_this.productType == "apparel-sku") || (_this.productType == "physicalgiftcard-sku")) {
            _this.selSku = "";
        }
        
        $("#cartSkuId, #giftSkuId, #wlistSkuId").val(_this.selSku);
        
        if (_this.productType == "eyewear-sku") {
            var whatFace = $("#face-shape-details a"), faceImg = $("#face_img"), faceDesc = $(".overlay-face > p");
            whatFace.on("click", function(e){
                e.preventDefault();
                var shape = $(this).attr("data-shape");
                faceDesc.hide().filter("."+shape).show().focus();
                whatFace.removeClass("current");
                faceImg.removeClass().addClass(shape);
                $(this).addClass("current");
            });
        }
        
        if ($("#prd_price .salePrice").length) {
            var priceCntr = $("#prd_price");
            var listPrice = $(".oldPrice", priceCntr).text().match(/\d+\.?\,?\d+/)[0].replace(",",".") *1;          
            var salePrice = $(".salePrice", priceCntr).text().match(/\d+\.?\,?\d+/)[0].replace(",",".") *1;
            var salePer = Math.round((listPrice - salePrice) * 100/listPrice), salePerCntr = $("#salePercentage");
            var locale = $("#locale").val().slice(0,2), emLocales = ["nl", "fr", "de"];
            if (emLocales.indexOf(locale) >= 0) {
                var saveMsg = salePer + "% " + $("#save-text").val();
            } else {
                var saveMsg = $("#save-text").val() + " " + salePer + "%";
            };
            if (salePerCntr.length) {
                salePerCntr.text(saveMsg);
            } else {
                $('<span class="saveper" id="salePercentage">').appendTo(priceCntr).text(saveMsg);
            };
        }
        
        // get SKU info on page load
        if ((typeof pdpJsonData != "undefined") && (typeof pdpJsonData.skuVariants != "undefined") && !$.isEmptyObject(pdpJsonData)) {
            for (var i = 0; i < pdpJsonData.skuVariants.length; i++) {
                var elem = pdpJsonData.skuVariants[i], nsku = elem.skuId;
                _this.skuData[nsku] = elem;
            }
        }
        
        var evt = "";
        //if ((_this.productType != "egiftcard-sku") && (_this.productType != "physicalgiftcard-sku")) {
            $("#drop").on("click", "li", function(e) {
                //e.preventDefault();
                if (!$(this).hasClass("moreless")) {
                    evt = "click";
                    var sColor = $(this).attr("data-color"), pId = $(this).attr("data-pid"),
                        colorSwatch = $("#drop").find("li");
                    if (!$(this).hasClass("selected") && !$(this).hasClass("select-ani")) {
                        colorSwatch.removeClass("selected select-ani");
                        $(this).addClass("select-ani");
                        //$("#pdp_color").text(sColor);
                        _this.selColor = sColor;
                        _this.loadSkuDetails(pId, sColor);
                        //_this.changeAlsoAvailable(pId);
                        //$("html, body").animate({ scrollTop: 0 }, "slow");
                        _this.cur[3] = _this.selColor;
                    };
                };
            });
            
            $("#drop2").on("click", "li", function(e) {
                if (!$(this).hasClass("selected") && !$(this).hasClass("select-ani")) {
                    _this.changeSize($(this), e);
                };
            }).on("mouseenter", ".oos", function() {
                $(this).addClass("show-tp");
                $(window).trigger("resize");
            }).on("mouseleave ", ".oos", function() {
                $(this).removeClass("show-tp");
            });
        //};
        
        $("#drop2").on("click", "li a", function(e) {
            e.preventDefault();
            evt = "click";
        });
        
        $("#drop3").on("click", "li a", function(e) {
            e.preventDefault();
            evt = "click";
        });
        
        var d = $("#output"), d2 = $("#output2");
        /*
        $("#drop, #drop2, #drop3").each(function() {
            var $this = $(this);
            $this.on("blur", "li", function(e) {
                var items = $(this).siblings("li");
                tm = setTimeout(function() {
                    if (items.find(":focus").length == 0) {
                        if (evt != "click") {
                            d2.text("evt: " + evt);
                            $this.siblings(".dropdown").click();
                        }
                    }
                    evt = "";
                },100);
            });
        });

        $("#available-colors li a, #available-colorsmob a").on("click", function(e) {
            e.preventDefault();
            $('#drop [data-pid = "' + $(this).attr("data-pid") + '"]').click();
        });
        */
  
        $(".prod-info-acc").on("click", "dd > a", function(e) {
            e.preventDefault();
            var currHash = location.hash;
            location.hash = $(this).attr("href");
            if (currHash == location.hash) {
                $(window).trigger("hashchange");
            }
        });
        
        $(window).on("hashchange", function() {
            var anchor = $(location.hash), trigger = anchor.prev("a");
            if (anchor.hasClass("content") && trigger.length) {
                $("html, body").animate({
                    scrollTop: trigger.offset().top
                });
            }
        });

        if (wanelo.length > 0) {
            wanelo.attr('data-url', document.URL );
            wanelo.attr('data-title', _this.selName);
            wanelo.attr('data-image', $('#current-product').attr('src') );
            wanelo.attr('data-price', _this.selPrice );
        }

        $(".call-for-order").each(function(){
            var $this = $(this);
            if ($this.find(".virtualTrigger").length == 0) {
                $this.find("a").css({"position":"fixed","left":"-9999px"}).addClass("triggerPoint");
                $this.append("<a href=\"javascript:void(0)\" class=\"virtualTrigger " + $(this).find("a").attr("class") + "\">" + $(this).find("a").text() + "</a>");
                $this.on("click", ".virtualTrigger", function(){
                    window.location = $(this).parent().find(".triggerPoint").attr("href");
                });
            }
        }).on("click",function(e){
            e.stopPropagation();
        });
        
        if ($(window).width() <= 767) {
            $("#sizing_tab > a").on("click", function(e){
                e.preventDefault();
                $(this).addClass("active").siblings().removeClass("active");
                $("#tiny_size, #youth_size").hide();
                $("#" + $(this).data("id")).show();
            });
        }
        
        _this.handleRewards();
        // Rewards tooltip for mobile
        /*
        var tooltip = $(".rw-tooltip");
        tooltip.hover(function() {
            $(this).addClass("hover");
        }, function() {
            $(this).removeClass("hover");
        });
        tooltip.on("touchstart", function() {
            var cTip = $(this);
            cTip.toggleClass("hover");
        });
        $("a",tooltip).on("touchstart", function(e) {
            e.stopPropagation();
            location.href = $(this).attr("href");
        });
        $("#tp-show").on("click", function(e) {
            e.preventDefault();
            tooltip.toggleClass("hover");
            $(".info-tooltip").focus().on("blur", function() {
                setTimeout(function() {
                    tooltip.removeClass("hover");
                },5000);
            });
        });
        */        
        
        if (_this.productType != "egiftcard-sku") {
            $("#add_to_bag").on("click", function(e) {
                e.preventDefault();
                if (_this.addToBagValidated()) _this.addToBag();
            });
        }
        this.handleCondensedColorVariants();
        if (!$("#drop2").length) this.isFav();
    },
    addToBagValidated: function() {
        var el = $("#add_to_bag");
        if (!el.hasClass("ani") && !el.hasClass("disabled")) {
            el.addClass("ani");
            return true;
        };
        if (el.hasClass("disabled")) {
            this.throwSizeError("addToBagSizeError");
            return false;
        };
    },
    /*
     * Eyewear dynamic content & click events
     */
    loadEyewear: function() {
       
    },
    /*
     * EGiftcard validations
     */
    validateEGiftcard: function() {
        var _this = this, gcForm = $("#egc-form"), formFields = gcForm.find(".required").addClass("init").val(""),
        addToBag = $("#add_to_bag");
        var validationMap = {
            'recipient_email': {'type':'validateEmail', 'empty':'emptyReciEmail', 'err':'notifyEmailError'},
            'recipient_name': {'type':'validateName', 'empty':'emptyReciName', 'err':'badName'},
            'sender_email': {'type':'validateEmail', 'empty':'emptySendEmail', 'err':'notifyEmailError'},
            'sender_name': {'type':'validateName', 'empty':'emptySendName', 'err':'badName'}
        };
        $("#recipient_message").val("");
        gcForm.on("validateAll", function(e, evData) {
            //console.log("validate all shipping info");
            formPassed = true;
            if (evData && evData.success) {
                formFields.removeClass("init").trigger("validateMe");
            };
            formFields.each(function() {
                if (!$(this).parent(".input-holder[rel^='valid']").length) {
                    formPassed = false;
                };
        });
            if (formPassed) {
                addToBag.removeClass("disabled");
            } else {
                addToBag.addClass("disabled");
            };
        });
        formFields.on("validateMe", function() {
            var fldId = $(this).attr("id");
            var errType = ($(this).val().length == 0) ? "empty" : "err";
            //console.log("map:", fldId, validationMap[fldId]["type"]);
            pdpHelper.validateFieldWithError($(this), validationMap[fldId]["type"], validationMap[fldId][errType]);
        });
        formFields.each(function() {
            //$(this).trigger("change").trigger("validateMe");
        });
        formFields.on("blur", function() {
            $(this).removeClass("init").trigger("validateMe");
            gcForm.trigger("validateAll");
        });
        addToBag.on("click", function() {
            e.preventDefault();
            gcForm.trigger("validateAll", {"success": "submitEGC"});
        });
        var maxedOut = false, shade = $(".e-message .boxshade");
        $("#recipient_message").on("keyup", function() {
            if ($(this).val().length >= 2000) {
                maxedOut = true;
                $(this).parent(".input-holder").addClass("err");
                pdpHelper.throwTargetError($(this), "gcMessageMaxed");
                return false;
            } else {
                if (maxedOut) {
                    $(this).parent(".input-holder").removeClass("err");
                    $(this).siblings(".input-err").remove();
                };
                maxedOut = false;
            };
        }).on("scroll", function() {
            //console.log(this.scrollHeight, this.clientHeight, $(this).scrollTop());
            if ((this.scrollHeight - (this.clientHeight + $(this).scrollTop())) <= 10) {
                shade.removeClass("show");
            } else {
                shade.addClass("show");
            };
        });
    },
    /*
     * PDP image zoom
     */
    handleImageZoom: function() {
        var _this = this;
        if (_this.productType != "egiftcard-sku") {
            var currProd = $("#current-product"),
            angles = $("#pdp_angle"), angleImg = angles.find("li"),
            wanelo = $("#share_wanelo"), hero = $(".hero"), mobSlider = $("#pdp-hero-slider");

            currProd.load(function() {
                currProd.stop().animate({opacity:"1"});
                if (!_this.isMobile && ($(window).width() > 767)){
                    hero.trigger("zoom.destroy");
                    hero.zoom({magnify: 0.8});
                }
            }).trigger("load");
            
            angles.on("click", ".th-img", function(e) {
                e.preventDefault();
                var s1 = $(this).attr("href");
                if (s1 != currProd.attr('src').replace(/\?(.*)/,'')) {
                    angleImg.removeClass("current");
                    $(this).parent("li").addClass("current");
                    currProd.stop().animate({opacity:"0"},function() {
                        currProd.attr("src",s1);
                        if (wanelo.length > 0){
                            wanelo.attr("data-image", s1);
                        }
                    });
                    if ($("#img-nav-dots").length || $("#mobile_hero_image .slick-dots").is(":visible")) {
                        var idx = $("#pdp_angle li:visible").index($(this).closest("li"));
                        $("#img-nav-dots li").removeClass("active").eq(idx).addClass("active");
                        mobSlider.slick("slickGoTo", idx);
                    };
                };
            });
        }
    },
    screenOrientation: function() {
        var _this = this;
        if (_this.isMobile) {
            if (window.innerHeight > window.innerWidth) {
                _this.orientation = "Portrait";
            } else {
                _this.orientation = "Landscape";
            }
        } else {
            _this.orientation = "";
        }
    },
    /*
     * Handle social icons
     */
    handleSocial: function() {
        var _this = this;
        var hT3 = encodeURIComponent(document.URL);
        var hT4 = $("#current-product").attr("src");
        var hT5 = _this.selColor+' '+_this.selName;
        hT5 = encodeURIComponent(hT5);
        var hT6 = encodeURIComponent(_this.selName);
        var hT7 = encodeURIComponent($("#pdp_details .pdp_details_text").text());
        var fbid = $("#facebookAppID").val();

        $("#share_g-plus").attr("href", "https://plus.google.com/share?url="+ hT3);
        $("#share_twitter").attr("href", "https://twitter.com/intent/tweet?text=" + hT6 + "%20%5B" + hT3 + "%5D%20" + "&via=" + $("#twitterAccount").val());
        $("#share_facebook").attr("href", "https://www.facebook.com/dialog/feed?app_id="+ fbid + "&name=" + hT6 + "&picture=" + hT4 + "&link=" + hT3 + "&description=" + hT7 + "&redirect_uri=" + hT3);
        $("#share_pinterest").attr("href", "https://pinterest.com/pin/create/button/?url=" + hT3 + "&media=" + hT4 + "&description=" + hT5);
    },
    /*
     * Adds item to wishlist, not logged in
     */
    addToListValid: function() {
        var sID = this.selSku;
        var pID = this.selProd;
        var lang = $('#locale').val().toLowerCase();
        var errorMsg = '';
        switch(lang) {
            case 'de_de':
                errorMsg = "W&auml;hle deine Gr&ouml;&szlig;e aus und f&uuml;ge der Wunschliste zu.";
                break;
            case 'nl_nl':
                errorMsg = "Selecteer een maat voor het toevoegen aan je wenslijst.";
                break;
            case 'fr_fr':
                errorMsg = "Veuillez s&eacute;lectionner une pointure avant d'ajouter ce mod&egrave;le &agrave; votre liste de souhaits.";
                break;
            case 'de_at':
                errorMsg = "W&auml;hle deine Gr&ouml;&szlig;e aus und f&uuml;ge der Wunschliste zu.";
                break;
            default:
                errorMsg = "Please select a size before adding to your wish list.";
        }
        if (sID == null || sID == '' || sID === undefined || pID == null || pID == '' || pID === undefined) {
            this.throwSizeError("wishlistSizeError");
            return false;
        } else {
            return true;
        }
    },
    /*
     * Adds item to wishlist, logged in
     */
    addItemToWishList: function() {
        var _this = this;
        _this.add = 1;
        var sID = _this.selSku;
        var pID = _this.selProd;

        $.ajax({
            url: "/browse/addItemsToWishList.jsp?skuId=" + sID + "&prodId=" + pID,
            type: "POST",
            cache: false,
            headers: {
              Accept: "text/html; charset=utf-8",
              "Content-Type": "text/html; charset=utf-8",
              "Cache-Control": "max-age=-1"
            },
            dataType: "html",
            success: function(response) {
                if (response.indexOf("success") !== -1) {
                    //$("#addToWishlistTrue").show();
                    //$("#addToWishlistFalse").css("opacity","0");
                    //$('.product-social li').find(".text-hover").hide();
                } else {
                    $("#myDiv").html(response).focus();
                }
            },
            error: function(w,t,f) {
                //console.log(w + "\n" + t + "\n" + f);
            }
        });
    },
    /*
     * Notify me functionaliy
     */
    notifyMe: function() {
        var notifyBtn = $("#btnNotifyMe"), notifyUser = notifyBtn.find(".s1"), notifyRequest = notifyBtn.find(".s2"),
            notifySubmitted = notifyBtn.find(".s3"), err = $("#pdp-size-err"), em = $("#email"), _this = this,
            comingSoonHdr = $("#msgComingSoon"), msgSubmitted = $("#requestSubmittedMessage"),
            emailCntr = em.parents(".input-holder");
            
        if ((_this.selSku == "") || (em.val() == "")) notifyBtn.addClass("disabled");
        if (em.val() != "") emailCntr.addClass("filled");
        em.on("blur", function() {
            var msg = (em.val().length == 0) ? "notifyEmailEmptyError" : "notifyEmailError";
            if (cartHelper.validateInput($(this), cartHelper.emailPattern, msg)) {
                emailCntr.attr("rel", "validated");
                if (_this.selSku != "") notifyBtn.removeClass("disabled");
            } else {
                emailCntr.attr("rel", "");
                notifyBtn.addClass("disabled");
            };
        }).on("keydown", function(e) {
            if(e.keycode == 13) {notifyBtn.click();}
        }).on("keyup", function() {
            if (pdpHelper.validateEmail($(this))) {
                emailCntr.removeClass("err").attr("rel", "validated").find(".input-err").remove();
                if (_this.selSku != "") notifyBtn.removeClass("disabled");
            } else {
                emailCntr.attr("rel", "");
                notifyBtn.addClass("disabled");
            };
        }).trigger("keyup");
        notifyBtn.click(function(e) {
            e.preventDefault();
            if (notifyUser.is(":visible")) {
                err.html('');
                notifyUser.show();
                notifyRequest.add(notifySubmitted).hide();
                var email = em.val();

                var pID = _this.selProd, sID = _this.selSku;
                if (sID == "") {
                    _this.throwSizeError("notifySizeError");
                } else {
                    em.trigger("blur");
                    if (emailCntr.attr("rel") == "validated") {
                        var displayName = $("#pdp_name h1").text();
                        $(this).removeClass("disabled");
                        notifyUser.hide();
                        notifyRequest.show();
                        $.ajax({
                            url : '/browse/signupComingSoonNotification.jsp',
                            type : 'GET',
                            data : {skuId: sID, emailId: email, prodId: pID, displayName: displayName},
                            dataType : 'json',
                            cache : false
                        }).done(function(data) {
                            if (data.status == 'success') {
                                if (em.is(":visible")) {
                                    em.val('').closest(".input-holder").removeClass("filled").attr("rel", "");
                                };
                                notifyRequest.hide();
                                notifySubmitted.show();
                                comingSoonHdr.hide();
                                msgSubmitted.show().focus();
                                setTimeout(function(){
                                    notifySubmitted.hide();
                                    notifyUser.show();
                                    comingSoonHdr.show();
                                    msgSubmitted.hide();
                                }, 6000);
                            } else {
                                notifyRequest.hide();
                                notifyUser.show();
                            };
                        });
                    };
                };
            };
        });
    },
    throwSizeError: function(m) {
        $("#pdp-size-hdr").addClass("pdp-err");
        $("#pdp-size-err").html(cartHelper.getErrMsgs(m)).show(function() {
            if (_PDP.isMobile) {
                var mOffset = ($(".pdp-options").length == 1) ? -10 : 15;
                $("html, body").stop().animate({scrollTop: $("#pdp-size-swatches").offset().top + mOffset}, 100);
            };
            });
    },
    removeOOSClassForComingSoonSizes: function() {
        var drop2 = $("#drop2"), comingProd = $("#comingSoonProduct");
        if ((drop2.length > 0) && (comingProd.length > 0) && comingProd.is(":visible")) {
            drop2.find("li").removeClass("oos");
        }
    },
    /*
     * Add slick slider for angle images
     */
    handleImageSlider: function() {
        var _this = this;
        $("#pdp-hero-slider").on("init", function(event, slick) {
            $(this).find("li").show();
            if ($("#pdp_angle .pdp-vid").length) {
                setTimeout(function() {
                    $(".slick-dots li:last").addClass("vid");
                }, 300);
            };
        }).slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: false,
            dots: true,
            fade: true,
            infinite: true,
            /*asNavFor: '#pdp_angle'*/
        }).on("beforeChange", function(event, slick, currentSlide, nextSlide){
            $("#pdp_angle li:visible").eq(nextSlide).find("a").click();
        }).slick('slickFilter','.show');
        
        /*
        $("#pdp_angle").on("init", function(event, slick) {
            $(this).css("opacity","1");
        }).on('setPosition', function(event, slick) {
            var trackWidth = $(this).find(".slick-track").width();
            var angleWidth = $(this).width();
            var vidPos = (trackWidth <= angleWidth) ? trackWidth : angleWidth;
            $(this).next(".pdp-vid-cntr").css("left",vidPos);
            var vidCntr = $(this).next(".pdp-vid-cntr");
            var newWidth = $(this).find(".slick-slide:first").width();
            vidCntr.find("li").css("width",newWidth);
        }).slick({
            slide: "li",
            slidesToShow: 6,
            slidesToScroll: 1,
            arrows: false,
            asNavFor: '#pdp-hero-slider',
            focusOnSelect: true,
            infinite: false,
            responsive: [
                {
                  breakpoint: 1025,
                  settings: {
                    slidesToShow: 5
                  }
                }
            ]
        }).slick('slickFilter','.show');
        */
    },
    /*IP-17256 Meganav issues*/
    showCart: function() {
    var _this = this, miniCartShow = $("#nav-cart-img > ul"), miniCart = $("#mini-cart");
    //Open Mini Cart Fly out
    miniCart.removeClass("no-display");
    miniCartShow.css("cssText", "opacity:1;-moz-transform:scaleY(1);-ms-transform:scaleY(1);-webkit-transform:scaleY(1);transform:scaleY(1);");
    miniCartShow.children("li").css("cssText", "-webkit-transform:scaleY(1);transform:scaleY(1);");
    setTimeout(function(){
    miniCart.addClass("no-display");
    miniCartShow.css("cssText", "");
    miniCartShow.children("li").css("cssText", "");
    }, 5000)
    },
    /*
     * Adds item to bag, displays mini-cart
     */
    addToBag: function() {
        var _this = this, countOfItems = $("#item_cart").val(),
            sID = _this.selSku, pID = _this.selProd, n = $("#pdp_qty").text().trim(),
            addToBag = $("#add_to_bag"), miniCart = $("#mini-cart");
        _this.add = 1;

        tMe = new Date();

        setTimeout(function() {
            addToBag.removeClass("ani");
        }, 2000);

        $.ajax({
            url: '/browse/addItemsToCart.jsp?skuId='+sID+'&prodId='+pID+'&t='+tMe.getTime()+'&cartqty='+n,
            type : 'POST',
            cache : false,
            headers: {
                Accept : "text/html; charset=utf-8",
                "Content-Type": "text/html; charset=utf-8",
                "Cache-Control": "max-age=-1"
            },
            dataType: 'html',
            success : function(response) {
              if (response.indexOf("success") !== -1) {
                gaQty($('#sapMID').text().trim(),n);

                $("#myDiv").html("");
                _this.add = 1;
                if (_this.isMobile) {
                    window.location.href = TOMS_BAG;
                };

                //Update Cart Quantity
                $.ajax({
                    cache: false,
                    url : '/globalelement/cartQty.jsp',
                    async : false,
                    dataType : 'html',
                    success : function(data) {
                       $('#nav-cart-num').html(data).trigger("updateBagUI");
                    }
                });

                //Update Mini Cart contents
                $.ajax({
                    cache: false,
                    url : '/globalelement/minicart.jsp',
                    async : false,
                    dataType : 'html',
                    success : function(data) {
                       miniCart.html(data);
                       _this.showCart();
                    }
                });

                //Open Mini Cart Fly out
                miniCart.removeClass("no-display");

              } else {
                $("#myDiv").html(response).focus();
              }
            },
            error: function(w,t,f) {
               //console.log(w + "\n" + t + "\n" + f);
            }
        });

    },
    /*
     * Adds egift cart to bag, displays mini-cart
     */
    addToBagEgift: function() {
        var _this = this, countOfItems = $("#item_cart").val(), addToBag = $("#add_to_bag"),
            addedToBag = $("#added_to_bag"), miniCart = $("#mini-cart");
        var dsgID = $("#card-design").val(), pID = _this.selProd, aID = _this.selSku,
            reID = $("#recipient_email").val(), rID = $("#recipient_name").val();
            seID = $("#sender_email").val(), sID = $("#sender_name").val();
            mID = $("#recipient_message").val(), dID = $("#date_pick").val();
        _this.add = 1;
        
        //validate();
        
        if ($(".error").length == 0) {
            // chkOut_validations.validateReqFormFields();
            gaQty($('#sapMID').text().trim(),1);
            addToBag.hide();
            addingToBag.show();
            tMe = new Date();

            if (_this.isMobile) {
                $('#nav_mini_cart_mobi').bind('DOMSubtreeModified', function() {
                    addMsg = $('#added_bag').val();
                    orig = addingToBag.text();
                    addingToBag.text(addMsg);
                    window.setTimeout(function() {
                        addingToBag.hide().text(orig);
                        addToBag.show();
                    }, 700);
                    _this.add = 0;
                });
            };

            //console.log(pID+' : '+sID+' : '+aID+' : '+reID+' : '+rID+' : '+seID+' : '+sID+' : '+mID+' : '+dID);
            $.ajax({
                url:'/category/egift/addItemsToCart.jsp?skuId='+aID+'&prodId='+pID+'&desgnId='+dsgID+'&amount='+aID+'&recipient_email='+reID+'&recipient_name='+rID+'&sender_email='+seID+'&sender_name='+sID+'&recipient_message='+mID+'&date_pick='+dID+'&t='+tMe.getTime(),
                type : 'POST',
                cache : false,
                headers: {
                    Accept : "text/html; charset=utf-8",
                    "Content-Type": "text/html; charset=utf-8",
                    "Cache-Control": "max-age=-1"
                },
                dataType: 'html',
                success : function(response) {
                    if (response.indexOf("success") !== -1) {
                        $('#myDiv').html(' ');
                        _this.add = 1;
                        //MINI_CART.fn.build_menu();
                        if (_this.isMobile) {
                            window.location.href = TOMS_BAG;
                        };

                        //Update Cart Quantity
                        $.ajax({
                            url : '/globalelement/cartQty.jsp',
                            async : false,
                            dataType : 'html',
                            success : function(data) {
                               $('#nav-cart-num').html(data);
                            }
                        });

                        //Update Mini Cart contents
                        $.ajax({
                            url : '/globalelement/minicart.jsp',
                            async : false,
                            dataType : 'html',
                            success : function(data) {
                                miniCart.html(data);
                                _this.showCart();
                            }
                        });

                        //Open Mini Cart Fly out
                        miniCart.removeClass('no-display');
                        addingToBag.css("opacity","0");
                        addedToBag.show().focus();

                        setTimeout(function() {
                        //    miniCart.addClass('no-display');
                            addToBag.show().css("opacity","1");
                            addingToBag.add(addedToBag).hide().css("opacity","1");
                        }, 3000);
                    } else {
                        $('#myDiv').html(response).show().focus();
                        addingToBag.hide();
                        addToBag.show();
                    }
                },
                error: function(w,t,f) {
                   //console.log(w + "\n" + t + "\n" + f);
                }
            });
            //OMNI.omni_data_pdp('add to bag','','','','','',countOfItems,'','egift','ADD_TO_BAG'); return false;
        }
        //OMNI.omni_data_pdp('add to bag error','','','','','','','','egift','#'); return false;
    },
    /*
     *  Load new sku details via ajax
     */
    loadSkuDetails: function(pId, sColor) {
        var _this = this, selectedSize = $("#drop2 .select-ani a").attr("data-size") || $("#drop2 .selected a").attr("data-size"),
             pdpPrice = $("#prd_price"), mSlider = $("#pdp-hero-slider"), pdpAngle = $("#pdp_angle");
        var skuUrl = "/browse/shoes/getProductDetails.jsp", prodComingSoon = false, pdpDetails = null;;
        
        $("#pdp-size-hdr").removeClass("pdp-err");
        $("#pdp-size-err").hide();
        
        $.post(skuUrl, {productId: pId, type: _this.productType}, function(r) {
            pdpDetails = r;
            // sort by size
            r.skuVariants.sort(function(a, b) {
                return a.displayOrder - b.displayOrder;
            });
            if ((_this.productType == "footwear-sku") || (_this.productType == "apparel-sku") ||
                ((_this.productType == "marketplace-sku") && (r.skuVariants.length > 1))) {
                if($('.tfc-fitrec-product').length > 0 && typeof calcTF === "function"){
                    calcTF("update",r);
                };
                var sizeOpt = "", sizeDrop = "", selectedData = {}, loc = $("#locale").val();
                var oosToolTip = $("#oos-tooltip").val();
                $("#pdp_color").text(r.variant);
                    for (var i = 0; i < r.skuVariants.length; i++) {
                        var elem = r.skuVariants[i], nsku = elem.skuId, inStock = elem.stockAvailability, nsize = elem.shoeSize;
                    var selectedClass = '';
                        _this.skuData[nsku] = elem;
                        if ((selectedSize == nsize) && (inStock == 1)) {
                            selectedData.skuId = nsku;
                        selectedClass = ' class="selected"';
                    };
                        //sizeOpt += '<option data-size="' + nsize + '" value="' + nsku + '">' + nsize + '</option>';
                        if ((inStock == 0) && (elem.isComingSoon != "true")) {
                        sizeDrop += '<li role="option" class="oos">';
                        sizeDrop += '<a href="#" id="' + nsku + '" data-size="' + nsize + '"><span class="off-screen">size </span>' + nsize + '</a>' + '<span class="pdp-tooltip">' + oosToolTip + '</span>';
                            sizeDrop += '</li>';
                            prodComingSoon = r.skuVariants[i].isComingSoon;
                        } else {
                        sizeDrop += '<li role="option"' + selectedClass + '><a href="#" id="' + nsku + '" data-size="' + nsize + '" ><span class="ripple"></span><span class="off-screen">size </span>' + nsize + '</a></li>';
                            prodComingSoon = r.skuVariants[i].isComingSoon;
                        };
                };
                
                // If size was selected then pre-select the size if available
                if ((selectedSize) && !$.isEmptyObject(selectedData)) {
                    var skuId = selectedData.skuId;
                    //$("#cartSkuId").val(skuId);
                    //IP-15250 code fix
                    $("#shown_in_sku").html(sColor + ", " + r.materialNumber + " (" + skuId + ")");
                    $("#sapMID").text(r.materialNumber);
                    $("#drop2").empty().html(sizeDrop);
                    //setSkuLabel(r.skuVariants[0].skuLabel);
                    //Display sku attributes
                    _this.changeSize($("#"+skuId).parent("li"));
                } else {
                    $("#cartSkuId, #wlistSkuId").val("");
                    $("#drop2").empty().html(sizeDrop);
                    $("#shown_in_sku").html(sColor + ", " + r.materialNumber);
                    $("#sapMID").text(r.materialNumber);
                    //setSkuLabel(r.skuVariants[0].skuLabel);
                };
            } else if (_this.productType == "eyewear-sku") {
                var sizeOpt = "", sizeDrop = "";
                for (var i = 0; i < r.skuVariants.length; i++) {
                    var elem = r.skuVariants[i], nsku = elem.skuId, inStock = elem.stockAvailability, nColor = elem.lensColor;
                    _this.skuData[nsku] = elem;
                    $("#cartSkuId, #wlistSkuId").val(nsku);
                    //sizeOpt += '<option value="' + nsku + '">' + nColor + '</option>';
                    //sizeDrop += '<li><a href="#" id="' + nsku + '">' + nColor + '</a></li>';
                    prodComingSoon = r.skuVariants[i].isComingSoon;
                }
                $("#pdp_color, #pdp-color-text-full").text(r.variant + " | " + nColor);
                //$("#drop2").empty().html(sizeDrop);
                $("#shown_in_sku").html(sColor + ", " + r.materialNumber);
                $("#sapMID").text(r.materialNumber);
                $("#shown_in_2").html(nColor + " (" + nsku + ")");
                //setSkuLabel(r.skuVariants[0].skuLabel);
            } else {
                var sizeOpt = "";
                for (var i = 0; i < r.skuVariants.length; i++) {
                    var elem = r.skuVariants[i], nsku = elem.skuId, inStock = elem.stockAvailability;
                    _this.skuData[nsku] = elem;
                    $("#cartSkuId, #wlistSkuId").val(nsku);
                    prodComingSoon = r.skuVariants[i].isComingSoon;
                }
                if ((_this.productType == "egiftcard-sku") || (_this.productType == "physicalgiftcard-sku")) {
                    $("#shown_in_sku").html(nsku);
                } else {
                    $("#pdp_color").text(r.variant);
                    $("#shown_in_sku").html(sColor + ", " + r.materialNumber + " (" + nsku + ")");
                    $("#sapMID").text(r.materialNumber);
                };
                //setSkuLabel(r.skuVariants[0].skuLabel);
            };
            _this.updateSizeSelectUI();
            
            // update product detail
            if ($("#eyewear-sku").length) {
                $(".pdp_details_text").each(function() {
                    $(this).contents().first().replaceWith(r.details);
                })
            } else {
                $(".pdp_details_text").html(r.details);
            }
            $(".details_list").html(r.detailsList);
            if ($("#apparel-sku").length) {
                $(".sizeSection").html(r.sizing);
            }

            var skuCount = r.skuVariants.length;
            if (skuCount == 1 || ($('#drop2 .select-ani').length == 0 && $('#drop2 .selected').length == 0)) {
                if (prodComingSoon != "true") {
                    $("#comingSoonProduct").hide();
                    $("#shoppableProduct").show();
                } else {
                    $("#comingSoonProduct").show();
                    $("#shoppableProduct").hide();
                    if ((_this.selSku != "") && ($("#email").parent(".input-holder").attr("rel") == "validated")) {
                        $("#btnNotifyMe").removeClass("disabled");
                    } else {
                        $("#btnNotifyMe").addClass("disabled");
                    };
                }
            }

            var prodId = r.productId;
            $("#sku_name").html(r.productName);
            $("#breadCrumbs > span:last-child span").last().html(r.productName);
            _this.selName = r.productName;
            $("#cartProdId, #wlistProdId").val(prodId);
            _this.selProd = prodId;
            _this.selSku = $("#cartSkuId").val();
            _this.selMatNum = r.materialNumber;
            
            // Set size
            //$("#product-size").empty().html(sizeOpt);
            
            _this.cur[0] = _this.selProd;
            _this.cur[1] = _this.selSku;
            _this.cur[2] = _this.selName;
            
            // Set images
            var curProd = $("#current-product");
            var anglesArr = ["dualViewImage","sideViewLarge","topViewImage","frontViewImage","largeAlt1Image","largeAlt2Image","largeAlt3Image","largeAlt4Image"];
            
            curProd.attr("src", r.dualViewImage);
            
            mSlider.slick("slickUnfilter");
            mSlider.find(".slick-slide").not(".pdp-vid").removeClass("show current");
            pdpAngle.find("li").removeClass("current");
            
            $("#angle_0").parents("li").addClass("current");
            
            for (var i = 0; i < anglesArr.length; i++) {
                if (r[anglesArr[i]]) {
                    var imgPath = r[anglesArr[i]];
                    $("#angle_"+ i).attr("src", imgPath).parent().attr("href", imgPath).parent("li").removeClass("no-display");
                    $("#mob_small_img_" + i).attr("src", imgPath).parent("li").addClass("show");
                } else {
                    $("#angle_"+ i).closest("li").addClass("no-display");
                };
            }
            
            // Set video
            if (r.videoThumbnailURL != "") {
                $(".pdp-vid").addClass("show").find(".th-vid").attr("data-modal-vid-id",r.videoURL).addClass("show").find("img").attr("src",r.videoThumbnailURL);
                $(document).foundation('reflow');
                _this.handleVideos();
                brightCovePlayer.addPlayer();
            };
            
            mSlider.slick("slickFilter",".show");
            
            if ((mSlider.slick("slickCurrentSlide")+1) > mSlider.find(".slick-slide").length) {
                mSlider.slick("slickGoTo", 0)
            };
            _this.handleImageDots();

            // Set price
            if (!r.hasOwnProperty("productSalePrice")) {
                var priceDisplay = '<span class="off-screen">' + $("#price-t").text() + '</span>';
                    priceDisplay += '<span class="regPrice">' + r.productPrice + '</span>';
                pdpPrice.html(priceDisplay);
                _this.selPrice = r.productPrice;
            } else {
                var priceDisplay = '<span class="off-screen">' + $("#org-price-t").text() + '</span>';
                    priceDisplay += '<span class="oldPrice">' + r.productPrice + '</span>';
                    priceDisplay += '<span class="off-screen">' + $("#sale-price-t").text() + '</span>';
                    priceDisplay += '<span class="salePrice">' + r.productSalePrice + '</span>';
                    pdpPrice.html(priceDisplay);
                    _this.selPrice = '<span class="oldPrice">' + r.productPrice + '</span>';
                    _this.selPrice += '<span class="salePrice">' + r.productSalePrice + '</span>';
            }

            //Set sku loyalty
            var rwMsg = $("#pdp-rw-msg");
            rwMsg.find(".stamps-data").html(r.skuLoyaltyStamp);
            rwMsg.find(".loyalty-member").html(r.skuLoyaltyCampaign);

            var salePercentage = $("#salePercentage");
            if ($(".salePrice", pdpPrice).length) {
                var listPrice = $(".oldPrice", pdpPrice).text().match(/\d+\.?\,?\d+/)[0].replace(",",".") *1;
                var salePrice = $(".salePrice", pdpPrice).text().match(/\d+\.?\,?\d+/)[0].replace(",",".") *1;
                var salePer = Math.round((listPrice - salePrice) * 100/listPrice);
                var locale = $("#locale").val().slice(0,2), emLocales = ["nl", "fr", "de"];
                if (emLocales.indexOf(locale) >= 0) {
                    var saveMsg = " " + salePer + "% " + $("#save-text").val();
                } else {
                    var saveMsg = " " + $("#save-text").val() + " " + salePer + "%";
                };
                if (salePercentage.length) {
                    salePercentage.text(saveMsg).css("visibility", "visible");
                } else {
                    $('<span class="saveper" id="salePercentage">').appendTo(pdpPrice).text(saveMsg).css("visibility", "visible");
                };
            } else {
                salePercentage.css("visibility", "hidden");	 
            }
            
            // Set urgency message
            var pageMsg = $.trim(r.urgencyMessageText), msgSize = $.trim(r.urgencyMessageTextSize),
                msgColor = $.trim(r.urgencyMessageTextColor), msgStyle = {};
            if ((pageMsg !== undefined) && (pageMsg != "")) {
                var msgDiv = (r.urgencyMessagePositioning == "Top") ? "#page-msg-top" : "#page-msg-bottom";
                if (msgSize != "") {
                    msgStyle["font-size"] = msgSize + "px";
                }
                if (msgColor != "") {
                    msgStyle["color"] = "#" + msgColor;
                }
                $(msgDiv).text(pageMsg).css(msgStyle);
            }
            $(window).resize();
            //clearTimeout(tm);
            //_this.loadYmal(r.ymal);
            if (!$("#drop2").length) _this.isFav();
        }, "json");
    },
    /*
     *  Reload YMAL after product switch
     */
    loadYmal: function(ymal) {
        var content = '<li><ul class="medium-block-grid-4 text-center hide-for-small-only">';
        for (var i = 0; i < ymal.length; i++) {
            var el = ymal[i], pName = el.prodDisplayName;
            if ((i > 0) && (i % 4 == 0)) {
                content += '</ul></li><li><ul class="medium-block-grid-4 text-center hide-for-small-only">';
            }
            content += '<li><a href="' + el.templateUrl + '">';
            content += '<figure>';
            content += '<img src="' + el.imageUrl + '" alt="' + pName + '" title="' + pName + '" class="prod-carousel-img" />';
            content += '<figcaption>';
            content += '<div class="tag"><span class="red-label">NEW</span></div>';
            content += '<div class="product-name"><p>' + pName + '</p></div>';
            content += '<div class="price"><span>' + el.priceValue + '</span></div>';
            content += '</figcaption>';
            content += '</figure>';
            content += '</a></li>';
        }
        content += "</ul></li>";
        $(".ymal-slider").slick("unslick").find("li").remove().end().append(content).slick();

    },
    /*
     *  Display sku attributes on size change
     */
    changeSize: function(el) {
        var ela = el.find("a"), pdpContainer = $(".product-styles");
        //console.log("size change: ", ela);
        if (!el.hasClass("oos")) {
            var _this = this, selectedSku = ela.attr("id"), shownSku = $("#shown_in_sku"), shownIn = shownSku.html();
            var sizeSwatch = $("#drop2").find("li");
            $("#cartSkuId, #wlistSkuId").val(selectedSku);
            _this.selSku = selectedSku;
            _this.cur[1] = _this.selSku;
            _this.selSize = ela.attr("data-size");
            _this.cur[4] = _this.selSize;
            
            if ($("#egiftcard-sku").length || $("#physicalgiftcard-sku").length) {
                var gcSel = $(".egift-form #drop2").length ?  $(".egift-form #drop2") : $(".pgift-card #drop2");
                _this.selSku = gcSel.find(".selected a").attr("data-sid");
                _this.selProd = ela.attr("data-pid");
                _this.selSku = ela.attr("data-sid");
                shownSku.text(_this.selSku);
                $("#prd_price .regPrice").text(ela.text());
            } else if (!$.isEmptyObject(_this.skuData)) {
                // Set sku label
                //setSkuLabel(_this.skuData[selectedSku].skuLabel);
                //is coming soon start
                var isComingSoon = _this.skuData[selectedSku].isComingSoon;
                if (isComingSoon == "true") {
                    $("#comingSoonProduct").show();
                    $("#shoppableProduct").hide();
                    if ($("#email").parent(".input-holder").attr("rel") == "validated") {
                        $("#btnNotifyMe").removeClass("disabled");
                    };
                    // TODO: redo logic if Coming Soon is SKU level
                    //this.removeOOSClassForComingSoonSizes();
                } else {
                    $("#comingSoonProduct").hide();
                    $("#shoppableProduct").show();
            };
                // Added fix for IP-15044
                if (shownSku.length && shownIn.indexOf("(") != -1) {
                    shownIn = shownIn.substring(0, shownIn.indexOf("("));
            };
                shownSku.html(shownIn+" ("+selectedSku+")");
            };
            if (!el.hasClass("selected") && !el.hasClass("select-ani")) {
                sizeSwatch.removeClass("selected select-ani show-tp");
                el.addClass("select-ani");
                _this.updateSizeSelectUI();
            };
            _this.isFav();
        } else {
            if (this.isMobile) {
            if (arguments[1]) arguments[1].stopPropagation();
                pdpContainer.find(".show-tp").not(el).removeClass("show-tp");
            el.toggleClass("show-tp");
            $(window).trigger("resize");
        };
        };
    },
    updateSizeSelectUI: function() {
        var pdpSizeHdr = $("#pdp-size-hdr"), pdpAddBagBtn = $("#add_to_bag");
        var pdpSizes = $("#pdp-size-swatches .size-swatches li");
        if (pdpSizes.length) {
            if (pdpSizes.filter(".selected, .select-ani").length > 0) {
            pdpSizeHdr.html(pdpSizeHdr.attr("data-size-text")).removeClass("pdp-err");
            $("#pdp-size-err").hide();
            pdpAddBagBtn.removeClass("disabled");
        } else {
            pdpSizeHdr.html(pdpSizeHdr.attr("data-sel-size-text"));
            pdpAddBagBtn.addClass("disabled");
        };
        };
    },
    handleSizeToolTipUI: function() {
        var toolTipContainer = $("#pdp-size-swatches"), tpWidth = 225, tpCSSLeft = -10;
        $(window).on("resize", function() {
            var tpEl = toolTipContainer.find(".show-tp"), sizeToolTip = tpEl.find(".pdp-tooltip");
            if (tpEl.length) {
                sizeToolTip.css("left", -10);
                var boundaryLeft = toolTipContainer.offset().left;
                var boundaryRight = boundaryLeft + toolTipContainer.outerWidth();
                var tpLeft = sizeToolTip.offset().left;
                var tpRight = tpLeft + tpWidth;
                var idealPosition = tpEl.offset().left;
                //console.log(boundaryLeft, boundaryRight, tpLeft, tpRight, idealPosition);
                if (tpRight < boundaryRight) {
                    if (tpLeft <= (boundaryLeft + 4)) {
                        var leftDiff = boundaryLeft + 4 - tpLeft;
                        sizeToolTip.css("left", tpCSSLeft + leftDiff);
                    };
                } else {
                    // stick to the right
                    var rightDiff = tpRight - boundaryRight;
                    //console.log("fix right", rightDiff, tpCSSLeft);
                    sizeToolTip.css("left", tpCSSLeft - rightDiff);
                };
            };
        });
    },
    handleRewards: function() {
        var pdpContainer = $(".product-styles");
        $("#pdp-rw-msg").on("click", function(e) {
            e.stopPropagation();
            pdpContainer.find(".show-tp").not($(this)).removeClass("show-tp");
            $(this).toggleClass("show-tp");
        });
    },
    handleCondensedColorVariants: function() {
        var colorCntr = $("#drop"), colorVars = colorCntr.find("li"), vMore = $("#view-more").val(), vLess = $("#view-less").val();
        var divHeight = 0, totalDivHeight = 0;
        if (colorCntr.hasClass("vmore")) {
            var delta = colorVars.length - 7;
            colorVars.eq(0).find("img").on("load", function() {
                divHeight = colorVars.eq(0).outerHeight();
                totalDivHeight = Math.ceil((colorVars.length + 1) / 4) * divHeight;
                colorCntr.height(divHeight * 2).css("opacity",1);
                colorVars.eq(7).addClass("moreless more").append("<p>+ " + delta + " " + vMore + "</p>");
                $("<li class='moreless less'><p>&ndash; " + vLess + "</p></li>").appendTo($("#drop")).height(colorVars.eq(0).height());
            }).each(function() {
                if (this.complete) $(this).load();
            });
            colorCntr.on("click", ".more", function() {
                $(this).removeClass("moreless");
                colorCntr.animate({height: totalDivHeight});
            }).on("click", ".less", function() {
                colorCntr.find(".more").addClass("moreless").end()
                    .animate({height: divHeight * 2});
            });
        };
    },
    productColorHover: function() {
        var prodColor = document.getElementById("pdp-color-text"), prodColorFull = $("#pdp-color-text-full");
        if (prodColor != null) {
            prodColorFull.html($("#pdp_color").html());
            $(prodColor).on("mouseenter", function() {
                prodColorFull.addClass("show-tp");
            }).on("mouseout", function() {
                prodColorFull.removeClass("show-tp");
            });
            $(".isMobile #pdp-color-text").on("click", function(e) {
                e.stopImmediatePropagation();
                prodColorFull.toggleClass("show-tp");
            });
            $(window).on("resize", function() {
                if (prodColor.scrollWidth > prodColor.clientWidth) {
                    $(prodColor).addClass("pointer");
                    prodColorFull.removeClass("no-display");
                } else {
                    $(prodColor).removeClass("pointer");
                    prodColorFull.addClass("no-display");
                };
            });
        };
    },
    handleTrueFitUI: function() {
        var targetTF = $(".tfc-fitrec-product");
        if (targetTF.length) {
            var targetId = targetTF.attr("id");
            var targetNode = document.getElementById(targetId);
            var observerHack = new MutationObserver(function() {
                observerHack.disconnect();
                $("#"+targetId).addClass("expand");
            });
            observerHack.observe(targetNode, {
                childList: true
            });
        };
    },
    handleImageDots: function() {
        if (!this.isMobile) {
            $("#img-nav-dots").remove();
            var imgDots = '<ul id="img-nav-dots" class="show-for-medium-up">';
            for (var i = 0; i < $("#pdp_angle > li:visible").not(".pdp-vid").length; i++) {
                var c = "";
                if (i == 0) c = ' class="active"';
                imgDots += '<li data-index="' + i + '"' + c + '></li>';
            };
            if ($("#pdp_angle .pdp-vid").length) imgDots += '<li class="vid"></li>';
            imgDots += '</ul>';
            $(imgDots).insertAfter("#hero_image");
            $(".pdp").off("click", "#img-nav-dots li").on("click", "#img-nav-dots li", function() {
                if ($(this).hasClass("vid")) {
                    $("#prodvid").trigger("click");
                } else {
                    $("#img-nav-dots .active").removeClass("active");
                    $(this).addClass("active");
                    var idx = $(this).attr("data-index");
                    $("#pdp_angle li").filter(":visible").eq(idx).find("a").click();
                };
            });
        };
    },
    checkWishlistSku: function() {
        var wlistData = $("#addToWishListProductAndSkuId");
        if (wlistData.length && (wlistData.val() != "")) {
            var wlistSku = wlistData.val().split("|")[1];
            if (wlistSku !== undefined) {
                if (!$("#drop2").length) {
                    //no SKU variants
                    if (wlistSku == $("#skuId").text()) {
                        $("#add_favorite, #wishlist-text").addClass("added");
                        if (this.isMobile) $("html, body").stop().animate({scrollTop: $("#addToWishlist").offset().top - 10}, 500);
                        $.ajax("/global/removeWishlistSku.jsp");
                    };
                } else if ($("#" + wlistSku).length) {
                    $("#" + wlistSku).parent("li").addClass("selected");
                    $("#add_favorite, #wishlist-text").addClass("added");
                    $("#add_to_bag").removeClass("disabled");
                    if (this.isMobile) $("html, body").stop().animate({scrollTop: $("#addToWishlist").offset().top - 10}, 500);
                    $.ajax("/global/removeWishlistSku.jsp");
                };
                
            };
        };
    },
    pickSize: function(sze){
        if($('#drop2 [data-size="' + sze + '"]').length == 1){
            if(!$('#drop2 [data-size="' + sze + '"]').parent("li").hasClass('oos')){
                $('#drop2 [data-size="' + sze + '"]').trigger('click');
                return true;
            }else{
                return false;
            };
        }else{
            return false;
        };
    },
    /*
     *  Update UI for Also Available In
     */
    changeAlsoAvailable: function(pId) {
        $("#available-colors").children("li").each(function () {
            var a = $(this).children("a").attr("data-pid");
            if (a == pId) {
                this.style.display = "none";
            } else {
                this.style.display = "block";
            }
        });
        $("#available-colorsmob").find("a").each(function () {
            var a = $(this).attr("data-pid");
            if (a == pId) {
                this.style.display = "none";
            } else {
                this.style.display = "inline-block";
            }
        });
    },
    /*
     *  Handle videos
     */
    handleVideos: function() {
        if (this.isIPhone) {
            var vidCntr = $("#mobile_hero_image .th-vid");
            vidCntr.removeAttr("data-reveal-id");
            var options = {"data-vid-id": vidCntr.attr("data-modal-vid-id"), "class": "flex-video vid-hack"};
            $("<div />", options).prependTo(vidCntr);
            vidCntr.on("click", function() {
                var mobVid = $(this).find(".vid-hack").data("vidjs");
                if (mobVid) {
                    mobVid.play();
                }
            });
        } else {
            $(document).on("click", "#prodvid", function(e) {
                e.preventDefault();
                $("#product-video .overlay-header").html("<h2>" + _PDP.selName + "</h2>");
            });
        }
    },
    handleDatalayerEvents: function() {
        // Custora
        dataLayer.push({
            'event': 'productView'
        });
    },
    handleKlarnaMsg: function() {
        var klarnaPlacement = $(".product-stats .klarnaContent");
        if (klarnaPlacement.length) {
            $("body").on("checkKlarnaMsgStatus", function() {
                $.ajax({
                  cache: false,
                  url : '/json-service/pdp/klarnaPDPMsg.jsp',
                  async : false,
                  dataType : 'json',
                  success : function(data) {
                    data.hasGiftItems ? klarnaPlacement.removeClass("show") : klarnaPlacement.addClass("show");
                  }
                });
            });
            setXHREventData("checkKlarnaMsgStatus");
        };
    }
}

var pdpHelper = (function() {
    var locale = $("#locale").val().slice(-2);
    var validPatterns = {
        "emailPattern" : RegExp("^[A-Za-z0-9_.-]+@[A-Za-z0-9-]+[.][A-Za-z0-9-.]+$"),
        "namePattern" : RegExp("^([a-zA-Z0-9\\-_.\\'\\s\u00C0\u00C8\u00CC\u00D2\u00D9\u00E0\u00E8\u00EC\u00F2\u00F9\u00C1\u00C9\u00CD\u00D3\u00DA\u00E1\u00E9\u00ED\u00F3\u00FA\u00C2\u00CA\u00CE\u00D4\u00DB\u00E2\u00EA\u00EE\u00F4\u00FB\u00C4\u00CB\u00CF\u00D6\u00DC\u00E4\u00EB\u00EF\u00F6\u00FC\u00FF\u00C7\u00E7\u00C3\u00D1\u00D5\u00E3\u00F1\u00F5\u0178\u00FD\u00DD\u00DF]+)$")
    };
    return {
        validateFieldWithError: function(el, type) {
            var mapping = type ? type : "requiredCheck";
            //console.log("mapping", mapping);
            if (this[mapping](el)) {
                console.log("valid!");
                var elPar = el.parents(".input-holder");
                if (el.is("input")) {
                    elPar.removeClass("err").attr("rel", "validated");
                } else {
                    elPar.removeClass("err").attr("rel", "valid");
                };
                elPar.find(".input-err").remove();
            } else {
                el.parents(".input-holder").attr("rel", "");
                if (arguments[2] && !el.hasClass("init")) {
                    // error message available
                    this.throwTargetError(el, arguments[2]);
                };
            };
        },
        validateName: function(el) {
            return (validPatterns.namePattern.test(el.val())) ? true : false;
        },
        validateEmail: function(el) {
            return (validPatterns.emailPattern.test(el.val())) ? true : false;
        },
        requiredCheck: function(el) {
            return ($.trim(el.val()).length > 0) ? true : false;
        },
        throwTargetError: function(t,m) {
            //console.log("throw error");
            var pattern = /(?!)/;
            cartHelper.validateInput(t, pattern, m);
        }
    }
})();

$(function() {
    _PDP.init();
    
    $(document).foundation('reveal', 'reflow');
    $(document).on('opened.fndtn.reveal', '[data-reveal]', function () {
        var $this = $(".overlay-content", this);
        if ($("object", this).length) {
            $this = $("object", this);
        } else if ($("table", this).length) {
            $this = $("table", this);
        }
        $this.attr("tabindex","-1").focus().click();
    });
    $(document).on('closed.fndtn.reveal', '[data-reveal]', function () {
        $(".last-focus").focus().removeClass(".last-focus");
    });
    
});

if (typeof TOMS_BAG == 'undefined' || TOMS_BAG == '') {
    TOMS_BAG = "/shopping-bag";
};

function setSkuLabel(w) {
    var o = w.split('-');
    for (var i = 0; i < o.length; i++) {
        var idx = i;
        if (i == 0) {
            idx = '';
        }
        if (o[i] != undefined && o[i] != '') {
            $('#product_state' + idx).html(o[i]).parent(".label-wrap").css("display","inline-block");
        } else {
            $('#product_state' + idx).empty().parent(".label-wrap").css("display","none");
        }
    }
}

function imgErr(image) {
    image.onerror = "";
    $(this).addClass('in-error');
    image.src = "data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7";
    return true;
}

$('.rw-tooltip').hover(function() {
    var elementID = $(this).attr('aria-describedby');
    $(this).find('#'+elementID).attr('aria-hidden','false');
}, function() {    
    var elementID = $(this).attr('aria-describedby');    
    $(this).find('#'+elementID).attr('aria-hidden','true');
});
