"use strict";

var cartTimer, cartTimer2;
var cartHelper = (function() {
    var errorMsgs = {};
    var emailPattern = RegExp("^[A-Za-z0-9_.-]+@[A-Za-z0-9-]+[.][A-Za-z0-9-.]+$");
    var emailPatternTest = RegExp("^[A-Za-z0-9_.+-]+@[A-Za-z0-9-]+[.][A-Za-z0-9-.]+$");
    var zipPattern = {
        "NL" : /^[0-9]{4}\s?[a-zA-Z]{2}$/,
        "DE" : /^[0-9]{5}$/,
        "FR" : /^[0-9]{5}$/,
        "LU" : /^[0-9]{4}$/,
        "BE" : /^[0-9]{4}$/,
        "CA" : /^[a-zA-Z][0-9][a-zA-Z]\s[0-9][a-zA-Z][0-9]$/,
        "OM" : /^[a-zA-Z][0-9][a-zA-Z]\s[0-9][a-zA-Z][0-9]$/,
        "US" : /^[0-9]{5}$/,
        "UG" : /^[0-9]{5}$/,
        "AT" : /^[0-9]{4}$/,
        "IE" : /^([a-zA-Z0-9 _]{1,8})?$/,
        "HK" : /^([a-zA-Z0-9 _]{1,8})?$/,
        "UK" : /^(([a-zA-Z0-9]{2})|([a-zA-Z0-9]{3})|([a-zA-Z0-9]{4}))\s?([0-9][a-zA-Z]{2})$/,
        "GB" : /^(([a-zA-Z0-9]{2})|([a-zA-Z0-9]{3})|([a-zA-Z0-9]{4}))\s?([0-9][a-zA-Z]{2})$/
    };
    var APZipPattern = {
        "US" : /^[0-9]{5}$/,
        "CA" : /^[a-zA-Z][0-9][a-zA-Z]\s$/
    };
    if (["deve", "stag", "141s", "uat.", "141u"].indexOf(location.hostname.slice(0,4)) >= 0) emailPattern = emailPatternTest;
    return {
        emailPattern: emailPattern,
        zipPattern: zipPattern,
        APZipPattern: APZipPattern,
        validateJson: function(d) {
            try {
                return ($.isPlainObject(d) ? d : {});
            } catch(e) {
                return {};
            }
        },
        validateInput: function() {
            var el = arguments[0], pattern = arguments[1] || /.*/, msgCode = arguments[2];
            el.val( $.trim(el.val()) );
            var prevValue = el.data("currval") || {};
            if (pattern.test(el.val())) {
                el.attr("aria-invalid", "false").parent().removeClass("err empty format").find(".input-err").remove();
                return (el.val() != prevValue) ? true : false;
            } else {
                var errMsg = el.siblings(".input-err");
                var gaErrTxt = errMsg.text() || "Unknown Error";
                var gaElement = ( el.attr('name') || el.attr('id') ) || ( $('label[for="' + el.attr('id') + '"]').text() || "NA" );
                var gaErrSrv = $("#jvmname").val();
                if (errMsg.length == 0) {
                     errMsg = $('<div></div>',{"class":"input-err", "role":"alert", "aria-live":"assertive", "aria-atomic":"true"}).appendTo(el.parent());
                }
                var errorMsg = (this.getErrMsgs(msgCode)) ? this.getErrMsgs(msgCode) : msgCode;
                errMsg.html(errorMsg);
                var appendClass = (el.val().length == 0) ? "err empty" :  "err format";
                el.attr("aria-invalid", "true").parent().addClass(appendClass);
                $(window).resize();
                dataLayer.push({
                    'event': 'inputError',
                    'errorMessage': gaErrTxt.trim(),
                    'errorJVM': gaErrSrv,
                    'errorElement': gaElement
                });
                return false;
            };
        },
        setErrMsgs: function(t) {
            errorMsgs = $.extend(true, errorMsgs, JSON.parse(t));
        },
        getErrMsgs: function(k) {
            return errorMsgs.errorMessages[k];
        },
        isAndroid: function() {
            return (navigator.userAgent.match(/Android/i)) ? true : false;
        },
        getAllMsgs: function() {
            return errorMsgs.errorMessages;
        }
    }
})();

var cartModel = (function() {
    var sessId = null,
        itemDataDefault = {
            "siteId": $("#currentSiteIdInput").val(),
            "locationId": "invUS",
        },
        cartData = {};
    
    return {
        setSessId: function(s) {
            sessId = s;
        },
        getCartData: function() {
            return cartData;
        },
        setCartData: function(d) {
            cartData = d;
        },
        getSessionNum: function() {
            var deferred = $.Deferred();
            var _this = this;
            if (($.cookie("SessionConfNumber") === undefined) || arguments[0]) {
                //console.log("session cookie expired");
                $.ajax({
                    type: "GET",
                    url: "/global/util/atgSessForm.jsp?" + "locale=" + $("#locale").val(),
                    dataType: "html",
                    cache: false,
                    success: function(result) {
                        var now = new Date();
                        now.setTime(now.getTime() + 1 * 1500 * 1000);
                        sessId = $(result).find("[name='_dynSessConf']").val();
                        $.cookie("SessionConfNumber", sessId, {expires: now, path: '/', secure: true});
                        //console.log("session ID", sessId);
                        deferred.resolve(sessId);
                    },
                    error: function(jqXHR, status, error) {
                        if (jqXHR.status >= "400") {
                            cartApp.errorReport(jqXHR.status, '/globalelement/minicart.jsp');
                        };
                        if ($.cookie("SessionConfNumber")) {
                            sessId = $.cookie("SessionConfNumber");
                            //console.log("get session ID from cookie", $.cookie("SessionConfNumber"));
                        };
                        deferred.reject();
                    }
                });
            } else {
                //console.log("session cookie valid");
                sessId = $.cookie("SessionConfNumber");
                deferred.resolve(sessId);
            };
            return deferred.promise();
        },
        ajaxGetData: function() {
            var deferred = $.Deferred();
            var type = arguments[0];
            var wsUrl = {
                "loadPage" : "/services/order/getOrder",
                "updateQuantity" : "/services/order/updateQuantity",
                "applyPromoCode" : "/services/order/applyCoupon"
            };
            var itemData = {"_dynSessConf": sessId, "locale": $("#locale").val()};
            if (arguments[1]) {
                var itemData = $.extend(itemData, arguments[1]);
            }
            //console.log(itemData);
            cartApp.loader();
            $.ajax({
                type: "GET",
                url: wsUrl[type],
                dataType: "json",
                data : itemData,
                cache: false,
                success: function(result) {
                    //console.log("display cart data", JSON.stringify(result));
                    var data = cartHelper.validateJson(result);
                    if (data.order) cartData = data;
                    deferred.resolve(data);
                    cartApp.unloader();
                },
                error: function(jqXHR, status, error) {
                    if (jqXHR.status == "409") {
                        deferred.resolve("409");
                    } else if (jqXHR.status >= "400") {
                        cartApp.errorReport(jqXHR.status, wsUrl[type]);
                        deferred.reject("add to cart error...");
                        cartApp.unloader();
                    } else {
                        deferred.reject("add to cart error...");
                        cartApp.unloader();
                    };
                }
            });
            return deferred.promise();
        },
        ajaxPostData: function() {
            var deferred = $.Deferred();
            var type = arguments[0];
            var itemData = arguments[1];
            var _this = this;
            var wsUrls = {
                "addItem" : "/services/order/addItem",
                "addSoftGoodItem" : "/services/order/addSoftGoodItem",
                "removeItem" : "/services/order/removeItem",
                "getShippingMethods" : "/services/profile/availableShippingMethods",
                "addNewShipAddress" : "/services/order/addAddress",
                "updateShippingMethod" : "/services/order/selectShippingMethod",
                "verifyApMerchant" : "/services/order/validateMerchant",
                "initApCheckout" : "/services/order/applePayCheckout",
                "submitApOrder" : "/services/order/applePaySubmit"
            };
            var wsUrl = wsUrls[type] + "?_dynSessConf=" + sessId + "&locale=" + $("#locale").val();
            var contentType = (arguments[2] == "json") ? "application/json; charset=utf-8" : "application/x-www-form-urlencoded; charset=UTF-8";
            //console.log(itemData);
            cartApp.loader();
            $.ajax({
                type: "POST",
                contentType: contentType,
                url: wsUrl,
                dataType: "json",
                data : itemData,
                cache: false,
                success: function(result) {     
                    //console.log("add to cart data", JSON.stringify(result));
                    var data = cartHelper.validateJson(result);
                    if (data.order) cartData = data;
                    deferred.resolve(data);
                    cartApp.unloader();
                },
                error: function(jqXHR, status, error) {
                    if (jqXHR.status == "409") {
                        deferred.resolve("409");
                    } else if (jqXHR.status >= "400") {
                        cartApp.errorReport(jqXHR.status, wsUrl);
                        deferred.reject("add to cart error...");
                        cartApp.unloader();
                    } else {
                        deferred.reject("add to cart error...");
                        cartApp.unloader();
                    };
                }
            });
            return deferred.promise();
        },
        submitData: function(a, d, t) {
            var _this = this, args = arguments;
            var deferred = $.Deferred();
            var callType = (t == "post") ? "ajaxPostData" : "ajaxGetData";
            sessId = null; // force getSessionNum
            if (sessId == null) {
                var d1 = _this.getSessionNum();
                var d2 = d1.then(function(data) {
                    return _this[callType](a, d, args[3]);
                }, function (err) {
                    cartView.throwCartError(cartHelper.getErrMsgs("serviceError"));
                });
                var d3 = d2.then(function(data) {
                    if (data == "409") {
                        //console.log("page 409 error");
                        var d3a = _this.getSessionNum(true);
                        var d3b = d3a.then(function() {
                            return _this[callType](a, d, args[3]);
                        });
                        return d3b;
                    } else {
                        return d2;
                    };
                });
                d3.done(function(data) {
                    deferred.resolve(data);
                });
            } else {
                var d1 = _this[callType](a, d, args[3]);
                var d2 = d1.then(function(data) {
                    if (data == "409") {
                        console.log("page 409 error");
                        var d2a = _this.getSessionNum(true);
                        var d2b = d2a.then(function() {
                            return _this[callType](a, d, args[3]);
                        });
                        return d2b;
                    } else {
                        return d1;
                    };
                }, function (err) {
                    cartView.throwCartError(cartHelper.getErrMsgs("serviceError"));
                });
                d2.done(function(data) {
                    deferred.resolve(data);
                });
            };
            return deferred.promise();
        },
        applyZipCode: function(z) {
            return cartData;
        },
        loadMinicart: function() {
            var orderPromo = (typeof this.getCartData().order === "undefined") ? null : this.getCartData().order.orderPromos;
            var itemData = {"locale": $("#locale").val()};
            if (!$("#mini-cart").length) {
                $("<div></div>", {"id": "mini-cart", "class": "no-display"}).appendTo("body");
            };
            if ($("#sp-checkout").length) itemData.skiplogin = "true";
            if (orderPromo) itemData.couponcode = orderPromo.promocode;
            $.ajax({
                type: "GET",
                cache: false,
                url : '/globalelement/minicart.jsp',
                data : itemData,
                dataType : 'html',
                success : function(data) {
                    $('#mini-cart').html(data);
                },
                error: function(jqXHR, status, error) {
                    if (jqXHR.status >= "400") {
                        cartApp.errorReport(jqXHR.status, '/globalelement/minicart.jsp');
                    };
                }
            });
        }
    }
})();

var cartView = (function() {
    var alertAutoClose = 8000, cartTemplate = {}, cartContent = $("#cart-content"),
        cartInfo = {
            "isEmpty": true,
            "isError": false,
            "checkoutLoaded": false,
            "cartInitialized": false,
            "promoDetailsLoaded": false
        };
    
    var viewFn = {
        setCartTemplate: function(d) {
            cartTemplate = d;
        },
        getCartTemplate: function() {
            return cartTemplate;
        },
        getHTML: function(id) {
            var myHtml = cartTemplate.find("[data-tmpl-id='" + id + "']").clone();
            myHtml.find("[id]").addBack("[id]").map(function() {
                $(this).attr("id", $(this).attr("id").slice(1));
            });
            return myHtml;
        },
        loadTemplate: function() {
            var deferred = $.Deferred();
            var url = "/globalelement/floating_cart_template.jsp?locale=" + $("#locale").val();
            $.ajax({
                type: "GET",
                url: url,
                dataType: 'html',
                success: function(result) {
                    $('<div></div>',{"id":"cart-template", "class":"no-display", "aria-hidden":"true"}).appendTo("body").html(result);
                    cartTemplate = $("#cart-template");
                    if($("#cart-error-msgs").text().length > 0){
                        cartHelper.setErrMsgs($("#cart-error-msgs").text());
                    };
                    $("#cart-promo-msg").insertAfter("#cart-errors");
                    if (window.ApplePaySession) {
                        applePayApi.init(".applepay-btn-cart");
                    };
                    deferred.resolve();
                }
            });
            return deferred.promise();
        },
        loadCart: function() { // arguments[json data, user action, item data, error target]
            cartApp.loader();
            $("#cart-container").show();
            this.clearCartError();
            cartInfo.isError = false;
            cartInfo.cartInitialized = true;
            var ar = arguments[0] || {};
            var d = ar["order"], t = arguments[1] || cartModel.getCartData();
            if (d) {
            	if (d.items.length > 0) {
                    var cartItemsList = this.getHTML("cart-items-wrapper");
                    var cartTotal = d.tomsOrderDetailMap.orderTotal.replace(/[^0-9]/g, '') / 100;
                    var klarnaMax = ($("#klarnaMax").val() > 0) ? $("#klarnaMax").val() : 10000;
                    cartContent.html(cartItemsList.empty().append(this.renderCartItems(d)));
                    cartContent.append(this.renderPromoCode(d));
                    cartContent.append(this.renderOrderSummary(d));
                    if ($("#klarnaWrapper").length && (cartTotal <= $("#klarnaMax").val())) {
                        if (!d.tomsOrderDetailMap.klarnaInfo.giftIteminOrder) {
                            if ($('#locale').val()== 'en_US') {
                                $('<klarna-placement class="klarnaContent show" data-id="' + $("#klarnaWrapper").data("id") + '" data-purchase_amount="' + d.tomsOrderDetailMap.klarnaInfo.orderTotalAfterSCGC + '" data-inline="' + true +'"></klarna-placement>').appendTo("#cart-amt-summary");	
                            } else {
                                $('<klarna-placement class="klarnaContent show" data-id="' + $("#klarnaWrapper").data("id") + '" data-purchase_amount="' + d.tomsOrderDetailMap.klarnaInfo.orderTotalAfterSCGC + '"></klarna-placement>').appendTo("#cart-amt-summary");
                            };
                            if ($("#klarna-js").length) {
                                window.KlarnaOnsiteService = window.KlarnaOnsiteService || []; 
                                window.KlarnaOnsiteService.push({eventName: 'refresh-placements'});
                                setTimeout(function() {$(window).resize();}, 2000);
                            } else {
                                $("<script></script>", {"src": $("#klarna-js-url").val(),"id": "klarna-js", "async": "true"}).prependTo("body");
                            };
                            $(".product-stats .klarnaContent").addClass("show");
                        } else {
                            $(".product-stats .klarnaContent").removeClass("show");
                        };
                    };
                    $(".cart-btns-cntr").find(".cart-btns").remove().end().prepend(this.renderButtons(d)).removeClass("no-display");
                    $('.impact-message').removeClass('no-display');
                    cartInfo.isEmpty = false;
                    cartApp.triggerInputUI();
                } else {
                    this.loadEmptyCart();
                    if (d.YMAL) {
                        this.loadYMAL(d.YMAL);
                    }
                    cartInfo.isEmpty = true;
                }
                if (t) {
                    if (t == "add") {
                        this.renderAlerts(ar);
                    } else if (t == "undodelete") {
                        accessApp.focusItems();
                    } else if ((t == "delete") && (arguments[2])) {
                        this.renderDeleteConfirm(arguments[2]);
                    };
                };
                //cartApp.updateCheckoutButton();
                this.updateCartQty(d);
                if (d.loginStatus != "LoggedIn") $("#save-later").removeClass("no-display");
                if (!cartInfo.promoDetailsLoaded) this.loadPromoDetails();
                cartInfo.promoDetailsLoaded = true;
            } else if (ar.formError) {
                var errorTarget = (arguments[3]) ? arguments[3] : null;
                if (errorTarget) {
                    this.throwTargetError(errorTarget, ar.formExceptions[0].localizedMessage);
                } else {
                    this.throwCartError(ar.formExceptions[0].localizedMessage, true);
                };
            } else {
                if (cartInfo.isEmpty) {
                    this.loadEmptyCart();
                };
                this.throwCartError(cartHelper.getErrMsgs("serviceError"), true);
            };
            setTimeout(cartApp.setScrollUI);
            cartApp.unloader();
        },
        loadEmptyCart: function() {
            $(".impact-message,.cart-btns-cntr").addClass("no-display");
            $(".cart-checkout-btns.float").remove();
            var eCartHtml = this.getHTML("empty-cart-content");
            cartContent.html(eCartHtml);
        },
        loadLoginPage: function(data, type) {
            var deferred = $.Deferred();
            var profileStatus = data.order.loginStatus;
            if (profileStatus == "LoggedIn") {
                location = "/checkout/secure_checkout.jsp";
                //logged in user page.
                // login.jsp does not need any checkout steps associated with.
            } else if (type == "login") {
                location = "/checkout/secure_sign_in.jsp?stage=saveBag";
                //possibly not used anymore, legacy item
            } else {
                location = "/checkout/secure_sign_in.jsp";
                //non-logged in user page
            };
            return deferred.promise();
        },
        throwTargetError: function(t,m) {
            var pattern = /(?!)/;
            cartHelper.validateInput(t, pattern, m);
        },
        throwCartError: function(m) {
            var errorHtml = this.getHTML("cart-errors");
            var cartErr = $('<p></p>',{"class": "cart-err"}).append(m);
            $("#cart-errors").html(cartErr).removeClass("no-display");
            $("#cart-container .simplebar-scroll-content").animate({scrollTop: 1}, 200);
            if (typeof arguments[1] == "undefined") cartApp.openCart();
            $(window).resize();
            cartInfo.isError = true;
        },
        clearCartError: function() {
            $("#cart-errors").empty().addClass("no-display");
            var err = $(".err"), inpt = err.removeClass("err").find("input");
            inpt.val(inpt.data("currval"));
            err.find(".input-err").remove();
            cartApp.triggerInputUI();
            $(window).trigger("resize");
        },
        loadYMAL: function(y) {
            var ymalCntr = $("#cart-ymal"), itemArray = [];
            for (var i=0; i < y.length; i++) {
                var ymalHtml = this.getHTML("ymal-item");
                ymalHtml
                    .find("a").attr("href", y[i].productUrl)
                    .find("img").attr({"src": y[i].imageUrl, "alt": y[i].name}).end()
                    .find(".cart-prod-name").html(y[i].name);
                itemArray.push(ymalHtml);
            }
            ymalCntr.empty().append(itemArray);
            cartApp.initYMAL(ymalCntr);
            $("#cart-upsell").removeClass("no-display");
        },
        renderCartItems: function(d) {
            var _this = this, cartItems = d.items, cartItemHtml = [],orderPromo = d.orderPromos;
            /* get e-giftcard data*/
            var gcData = {};
            $.each(d.shipping, function(i, v) {
                if (v.shippingMethod == "electronicShippingGroup") {
                    $.each(v.items, function(ind, val) {
                        var cId = v.items[ind].commerceId;
                        if (!gcData[cId]) gcData[cId] = [];
                        gcData[cId].push(v.specialInstructions);
                    });
                };
            });
            //console.log("gcData", gcData);
            
            for (var i=0; i < cartItems.length; i++) {
                var itm = cartItems[i], itemHtml = this.getHTML("cart-item");
                /* display image and name */
                itemHtml.addClass(itm.type).find("[data-tmpl-id='item-imgUrl']").attr({"src": itm.imgUrl.MediumImageURL, "alt": itm.productName}).end()
                    .find("a").attr("href", itm.productUrl).end()
                    .find("[data-tmpl-id='item-name'], .cart-prod-del b").html(itm.productName).end()
                    .find(".cart-qty").html(function(index, html) {
                        return html.replace(/{{prodname}}/g, itm.productName);
                    });
                var $qty = itemHtml.find('.cart-qty');
                if(itm.size !== null){
                    $qty.append('<span class="breaker">|</span><span>'+itm.size+'</span>');
                }
                /* get e-giftcard data*/
                if (itm.type === "egiftcard-sku") {
                    itm["specialInstructions"] = gcData[itm.id];
                    var attrHtmlArray = [], emPretext = cartTemplate.find(".prod-attr.recipientEmail").text(),detailsText = cartTemplate.find(".prod-attr.detailsLink").text();
                    $qty.append('<span class="breaker">|</span><span class="details">'+detailsText+'</span>');
                    $.each(itm["specialInstructions"], function(i, value) {
                        var emPretext = cartTemplate.find(".prod-attr.recipientEmail").text();
                        attrHtmlArray.push('<p class="ellipsis" title="'+ value.recipientEmail +'">' + emPretext + '<br />' + value.recipientEmail + '</p>');
                        if (value.giftCardMessage) {
                            var msgPretext = cartTemplate.find(".prod-attr.giftCardMessage").text();
                            attrHtmlArray.push('<p>' + msgPretext + '<br />' + value.giftCardMessage + '</p>');
                        }
                        if (i < (itm["specialInstructions"].length-1)) attrHtmlArray.push('<hr />');
                    });
                    if (i < (itm["specialInstructions"].length-1)) attrHtmlArray.push('<hr />');
                    var $d = $('<div class="details-block"></div>').append(attrHtmlArray.join(""));
                    $qty.closest('.row').append($d);
                    //console.log("giftcard item", itm);
                }
                itemHtml.data("item", itm);
                
                /* display price */
                var priceHtml = itemHtml.find("[data-tmpl-id='item-price']");
                if (itm.salePrice && itm.netPrice) {
                    var priceDisplay = '<s>' + itm.listPrice + '</s> <span class="sr-only">' + priceHtml.attr("data-salep") +
                    '</span> <s>' + itm.salePrice + '</s> <span class="sr-only">' + priceHtml.attr("data-promop") +
                    '</span> <span class="sale">' + itm.netPrice + '</span>';
                } else if (itm.salePrice) {
                    var priceDisplay = '<s>' + itm.listPrice + '</s> <span class="sr-only">' + priceHtml.attr("data-salep") +
                    '</span> <span class="sale">' + itm.salePrice + '</span>';
                } else if (itm.netPrice) {
                    var priceDisplay = '<s>' + itm.listPrice + '</s> <span class="sr-only">' + priceHtml.attr("data-salep") +
                    '</span> <span class="sale">' + itm.netPrice + '</span>';
                } else {
                    var priceDisplay = itm.listPrice;
                };
                priceHtml.html(priceDisplay);
                
                /* display promotion message */
                if (itm.itemPromos) {
                    itemHtml.find(".pcode-item-msg").removeClass("no-display").find(".item-pcode").html("<span>" + itm.itemPromos.promocode + "</span> " + itm.itemPromos.promoDescription);
                } else if (itm.promoMessage) {
                    itemHtml.find(".pcode-item-msg").removeClass("no-display").find(".item-pcode").html("<span></span>" + itm.promoMessage);
                }
                
                /* display quantity */
                itemHtml.find(".qty-current").html(itm.quantity);
                cartItemHtml.unshift(itemHtml);
            }
            return cartItemHtml;
        },
        renderPromoCode: function(d) {
            if (d.showPromoBool) {
                var pcodeHtml = this.getHTML("cart-pcode-cntr"), pcodeData = d.orderPromos;
                if (!pcodeData) {  /* get item level promo-det-closer */
                    $.each(d.items, function(i, v) {
                        if (v.itemPromos) {
                            pcodeData = v.itemPromos;
                            return false;
                        }
                    });
                }
                if (pcodeData && pcodeData.promocode) {
                    var promoHeader = pcodeHtml.find(".cell-header");
                    pcodeHtml.find("#cart-pcode-panel").append(this.getHTML("cart-pcode").prepend("<span>" + pcodeData.promocode + "</span> " + pcodeData.promoDescription)).show();
                    promoHeader.addClass("open");
                    accessApp.expand(promoHeader);
                } else {
                    pcodeHtml.find("#cart-pcode-panel").append(this.getHTML("cart-pcode-form"));
                }
                return pcodeHtml;
            }
        },
        renderOrderSummary: function(d) {
            var sumHtml = this.getHTML("cart-amt-summary"), locale = $("#locale").val(), dMap = d.tomsOrderDetailMap;
            if (dMap.showZipForEstimatedTax) {
                if (d.zipcode) {
                    sumHtml.find("#cart-zip").val(d.zipcode).data("currval", d.zipcode);
                };
                sumHtml.find("#cart-zip-cntr").removeClass("no-display");
            } else {
                sumHtml.find("#cart-zip-cntr").addClass("no-display");
            };
            sumHtml.find("#cart-subt").html(dMap.subTotal).end()
                .find("#cart-shp").html((d.freeShippingText) ? '<span class="bld">'+d.freeShippingText+'</span>' : d.shippingTotal).end()
                .find("#cart-tot").html(dMap.orderTotal);
            if ((d.isTaxInclusive == "false") && (locale != "en_CA")) {
                d.taxTotal = (dMap.taxTotal == "$0.00") ? "&mdash;" : dMap.taxTotal;
                sumHtml.find("#cart-tax").html(d.taxTotal).parents("li").removeClass("no-display");
            };
            var discAmt = dMap.discountTotal.replace(/\D+/g, '');
            if (discAmt != "000") {
                sumHtml.find("#cart-sum-disc").removeClass("no-display").find("#cart-discount span").html(dMap.discountTotal);
            };
            if (d.orderPromos && d.orderPromos.promocode) {
                sumHtml.find("#cart-sum-pcode").removeClass("no-display").find("#cart-sum-pcode-c").html("<span>" + d.orderPromos.promocode + "</span>" + d.orderPromos.promoDescription);
            };
            if (dMap.storeCreditsTotalApplied) {
                sumHtml.find("#cart-storecred").removeClass("no-display").find("#cart-storecred-amt").html("-" + dMap.storeCreditsTotalApplied);
            };
            if (dMap.giftCertificatesTotalApplied) {
                sumHtml.find("#cart-gc").removeClass("no-display").find("#cart-gc-amt").html("-" + dMap.giftCertificatesTotalApplied);
            };
            if (dMap.showPassport && dMap.loyaltyStamp && (dMap.loyaltyStamp != "0")) {
                sumHtml = sumHtml.add(this.getHTML("cart-points").find("#loy-points").html(dMap.loyaltyStamp).end());
            };
            return sumHtml;
        },
        renderButtons: function(d) {
            var buttonsHtml = this.getHTML("cart-btns");
            var floatButtons = $(".cart-checkout-btns.float");
            if (d.tomsOrderDetailMap.showPaypal) {
                buttonsHtml.find(".paypal-btn").removeClass("no-display").end().find(".cart-sbs-btns").addClass("sbs1");
                if (floatButtons.length) floatButtons.find(".paypal-btn").removeClass("no-display").end().find(".cart-sbs-btns").addClass("sbs1");
            } else {
                buttonsHtml.find(".paypal-btn").addClass("no-display").end().find(".cart-sbs-btns").removeClass("sbs1");
                if (floatButtons.length) floatButtons.find(".paypal-btn").addClass("no-display").end().find(".cart-sbs-btns").removeClass("sbs1");
            };
            if (d.tomsOrderDetailMap.showApplePay) {
                buttonsHtml.find(".applepay-btn").removeClass("no-display");
                if (floatButtons.length) floatButtons.find(".applepay-btn").removeClass("no-display");
            } else {
                buttonsHtml.find(".applepay-btn").addClass("no-display");
                if (floatButtons.length) floatButtons.find(".applepay-btn").addClass("no-display");
            };
            return buttonsHtml;
        },
        renderAlerts: function(d) {
            if (d.currentItemAddedMessage) {
                clearTimeout(cartTimer);
                clearTimeout(cartTimer2);
                var alertMsg = this.getHTML("cart-g-msg").prepend(d.currentItemAddedMessage);
                $("#cart-alert-msg").finish().html(alertMsg).show();
                cartTimer = setTimeout(function() {
                    $("#cart-alert-msg").slideUp(300, function() {
                        $(this).find(".msg").remove();
                        $(window).resize();
                    });
                }, alertAutoClose);
            }
        },
        sessionTimeout: function(d) {
            var alertMsg = this.getHTML("cart-g-alert-msg").prepend(cartHelper.getErrMsgs("sessionTimeout"));
            $("#cart-alert-msg").html(alertMsg).show();
            history.replaceState({}, "", "/");
        },
        renderDeleteConfirm: function(d) {
            //console.log("delet confirm data", d);
            var delHtml = this.getHTML("cart-del-confirm");
            if (d.type == "egiftcard-sku") {
                delHtml.find(".undo-cart-del").hide();
            };
            delHtml.data("item", d).find(".prodname").html(d.productName).end()
            .insertBefore("#cart-content").fadeIn(800, function() {$(this).focus();});
        },
        loadPromoDetails: function() {
            $("#cart-promo-details").appendTo("#cart-container");
            var promoContent = $("#cart-promo-details-main");
            var url = $("#cart-promo-msg a").attr("href") || null;
            if (url && (url != "")) {
                promoContent.load(url + " .RichTextContent", function() {
                    $(this).find("h1, h2, .toms-bday, .hide-for-popup").remove().end().find("a").attr("target","_blank");
                });
            };
        },
        updateCartQty: function(d) {
            $("#cart-count-num, #nav-cart-num").text(d.cartQuantity).trigger("updateBagUI");
        }
    };
    
    return {
        setCartTemplate: viewFn.setCartTemplate.bind(viewFn),
        cartTemplate: cartTemplate,
        cartInfo: cartInfo,
        loadTemplate: viewFn.loadTemplate.bind(viewFn),
        loadCart: viewFn.loadCart.bind(viewFn),
        loadLoginPage: viewFn.loadLoginPage.bind(viewFn),
        throwCartError: viewFn.throwCartError.bind(viewFn),
        clearCartError: viewFn.clearCartError.bind(viewFn),
        sessionTimeout: viewFn.sessionTimeout.bind(viewFn)
    };
})();

var cartApp = (function() {
    var cartSlider = $("#cart-slider"), initAction = "",
        cartContainer = $("#cart-container"),
        scrollUIButtonHeight = 0,
        isMobile = navigator.userAgent.match(/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i),
        spinner = $("#cart-container .loader");
    
    var appFn = {
        init: function() {
            var _this = this;
            if (arguments[0]) {
                initAction = arguments[0];
            };
            if (initAction == "loadTemplate") {
                if (TOMS.UTIL.getParam("showcart") == "true") {
                    _this.getDataAndTemplate();
                } else if (TOMS.UTIL.getParam("sessionTimeout") == "true") {
                    _this.getDataAndTemplate("sessionTimeout");
                } else {
                    cartView.loadTemplate();
                };
            };
            this.setEvents(arguments[1]);
            if (isMobile) {
                $("body").addClass("mobile");
            } else {
                $("body").addClass("desktop");
            };
            this.passwordToggle();
        },
        getDataAndTemplate: function() {
            var _this = this, arg = arguments;
            _this.openCart("now");
            $.when(cartView.loadTemplate(), cartModel.getSessionNum(), cartModel.submitData("loadPage", null, "get"))
            .then(function(d1, d2, d3) {
                cartModel.loadMinicart();
                cartView.loadCart(d3);
                if (arg[0] == "sessionTimeout") cartView.sessionTimeout(d3);
                _this.checkForGlobalErrors();
            })
            .fail(function(err) {
                cartView.loadCart();
                _this.checkForGlobalErrors();
            });
        },
        getDataAndLoadCart: function() {
            var _this = this, arg = arguments;
            _this.openCart();
            $.when(cartModel.submitData("loadPage", null, "get"))
            .then(function(data) {
                cartModel.loadMinicart();
                cartView.loadCart(data);
                _this.checkForGlobalErrors();
            })
            .fail(function(err) {
                cartView.loadCart();
                _this.checkForGlobalErrors();
            });
        },
        setEvents: function() {
            var _this = this;
            if (!arguments[0]) {
                $("#cart-view").addClass("no-display");
                $("#mini-cart").addClass("hideme");
                $("#nav-cart-img").on("click touchstart", function(e) {
                    e.preventDefault();
                    if (cartView.cartInfo.cartInitialized) {
                        _this.openCart();
                    } else {
                        $.when(cartModel.getSessionNum())
                        .then(function(d) {
                            _this.getDataAndLoadCart();
                        })
                        .fail(function(err) {
                            _this.getDataAndLoadCart();
                        });
                    };
                    _this.loadCartDataLayer();
                });
                $("#nav-cart-img").find(".site-all-sp").attr("href", "javascript:void(0)");
                $("#cart-num").attr("href","javascript:void(0)").on("click touchstart", function(e) {
                    e.preventDefault();
                });
            };
            
            $("#cart-closer").on("click", function(e) {
                e.preventDefault();
                _this.closeCart();
            });
            
            if ($("#egiftcard-sku").length) {
                $("#add_to_bag").attr("onclick", "javascript:void(0)");
            };
            
            /* delegate events */
            cartContainer
                .on("click", "#modal-mask", function() {
                    _this.closeCart();
                })
                .on("click", "#cart-promo-msg a", function(e) {
                    e.preventDefault();
                    $("#cart-promo-details, #promo-det-closer").addClass("open");
                    cartContainer.addClass("doubleopen");
                    accessApp.show($("#cart-promo-details"), $("#cart-promo-details"));
                })
                .on("click", "#promo-det-closer, #promo-details-closer", function(e) {
                    e.preventDefault();
                    $(this).add("#cart-promo-details").removeClass("open");
                    cartContainer.removeClass("doubleopen");
                    accessApp.hide($("#cart-promo-details"), $("#cart-container"));
                })
                .on("click", ".cart-prod-del", function(e) {
                    e.preventDefault();
                    var iData = $(this).parents("li").data("item");
                    _this.deleteItem(iData);
                    _this.reporting('delete', iData);
                })
                .on("click",'.details',function(e){
                    var $t = $(this);
                    $t.closest('.row').toggleClass('details-open').find('.details-block').slideToggle(400,function(){
                        $(window).trigger('resize');
                    });
                })
                .on("click", ".cart-del-confirm .close-me", function(e) {
                    e.preventDefault();
                    $(this).parent(".cart-del-confirm").slideUp(300, function() {
                        $(this).remove();
                        $(window).resize();
                        accessApp.focusItems();
                    });
                })
                .on("click", ".undo-cart-del", function(e) {
                    e.preventDefault();
                    var elP = $(this).parent(".cart-del-confirm");
                    _this.undoDelete(elP.data("item"));
                    _this.reporting('restore', elP.data("item"));
                    elP.slideUp(300, function() { $(this).find(".close-me").trigger("click") });
                })
                .on("click", ".cont-shopping", function(e) {
                    e.preventDefault();
                    _this.closeCart();
                })
                .on("click", ".checkout-btn", function(e) {
                    e.preventDefault();
                    _this.initiateLoginPage("checkout");
                })
                .on("click", "#save-later", function(e) {
                    e.preventDefault();
                    _this.initiateLoginPage("login");
                })
                .on("click", "#cart-pcode-cntr .cell-header", function() {
                    $("#cart-pcode-panel").find(".input-err").remove().end()
                    .find(".input-holder").removeClass("err filled");
                    $("#pcode-input").val("");
                })
                .on("click", ".paypal-btn", function() {
                    _this.loader();
                    setTimeout(submitFloatingCartPaypalForm, 100);
                })
                .on("click", ".cart-checkout-btns .btn-black", function() {
                    var evt = "";
                    if ($(this).hasClass("co-guest-btn")) {
                        evt = "guestCheckout";
                    } else if ($(this).hasClass("co-guest-login-btn")) {
                        evt = "guestLoginCheckout";
                    } else if ($(this).hasClass("co-soft-login-btn")) {
                        evt = "softLoggedInCheckout";
                    } else if ($(this).hasClass("co-loggedin-btn")) {
                        evt = "hardLoggedInCheckout";
                    };
                    _this.reporting(evt, $(this).text());
                });
            if(isMobile){
                cartContainer.on('click','.cart-prod-name',function (e) {
                    var title = $(this);
                    var $p = title.closest('li');
                    if(title.outerWidth()<title[0].scrollWidth){
                        $p.parent().find('.title-hover').remove();
                        $p.append('<div class="title-hover">'+title.html()+'</div>');
                    }
                }).on('click','#cart-content',function(e){
                    if(!$(e.target).hasClass('cart-prod-name'))
                        $(this).find('.title-hover').remove();
                });
            } else {
                cartContainer.on('mouseenter','.cart-prod-name',function () {
                    var title = $(this);
                    var $p = title.closest('li');
                    if(title.outerWidth()<title[0].scrollWidth){
                        $p.append('<div class="title-hover">'+title.html()+'</div>');
                    }
                }).on('mouseleave','#cart-content > ul > li,.title-hover',function () {
                    var c = $(this);
                    if(!c.hasClass('title-hover')){
                        c = c.find('.title-hover')
                    }
                    if(c.length !== 0){
                        c.remove();
                    }
                });
            }
                $("body").on("click", "[data-expand]", function(e) {
                    e.preventDefault();
                    $(this).toggleClass("open");
                    var eTarget = $("#" + $(this).attr("data-expand"));
                    if ($(this).hasClass("open")) {
                        eTarget.slideDown(300, function() {$(window).resize();});
                    } else {
                        eTarget.slideUp(300, function() {$(window).resize();});
                    }
                    return false;
                });
                
            $("#add_to_bag").off("click").on("click", function(e) {
                e.preventDefault();
                e.stopImmediatePropagation();
                if ($("#egiftcard-sku").length) {
                    $("#egc-form").trigger("validateAll", {"success": "submitEGC"});
                    if (!$(this).hasClass("disabled")) {
                        $(this).addClass("ani");
                        var data = {"productId": _PDP.selProd, "catalogRefIds": _PDP.selSku, "quantity": "1", "skuType": "egiftcard-sku",
                            "softGoodDesign": "Original",
                            "softGoodRecipientEmailAddress": $("#recipient_email").val(),
                            "softGoodRecipientName": $("#recipient_name").val(),
                            "softGoodSenderEmail": $("#sender_email").val(),
                            "softGoodSenderName": $("#sender_name").val(),
                            "softGoodMessageData": $("#recipient_message").val().trim().replace(/[\r\n]+/g," ")};
                        _this.addItem(data, "softgood");
                    };
                } else {
                    //console.log("ADD TO BAG");
                    if (_PDP.addToBagValidated()) {
                        //console.log("validated");
                        var data = {"productId": _PDP.selProd, "catalogRefIds": _PDP.selSku, "quantity": $("#pdp_qty").text() || "1", "skuType": $("#productType").text()};
                        _this.addItem(data);
                    };
                    /*
                    if (_PDP.selSku == "") {
                        $("#myDiv").empty().append(cartHelper.getErrMsgs("noSkuSelected"));
                    } else {
                        var data = {"productId": _PDP.selProd, "catalogRefIds": _PDP.selSku, "quantity": $("#pdp_qty").text() || "1", "skuType": $("#productType").text()};
                        _this.addItem(data);
                        $("#myDiv").empty();
                    };
                    */
                };
                _this.loadCartDataLayer();
            });
            $(document).ajaxError(function() {
                _this.unloader();
            });
            this.bindQtyChange();
            this.bindPromoCode();
            this.bindInputUI();
            this.bindZipCode();
        },
        openCart: function() {
            var bodyPadding = window.innerWidth-$(document).width();
            $("body").css("padding-right", bodyPadding + "px").addClass("fixed");
            cartContainer.show();
            if (arguments[0]) {
                cartContainer.addClass("now");
                var tm = setTimeout(function() {
                    cartContainer.removeClass("now");
                    clearTimeout(tm);
                }, 500);
                history.replaceState({}, "", "/");
            };
            cartContainer.finish().add("#cart-closer").addClass("open");
            if (!$("#modal-mask").length) {
                $('<div id="modal-mask" />').appendTo(cartContainer);
                setTimeout(function() {
                    $("#modal-mask").addClass("on");
                });
            };
            clearTimeout(cartTimer2);
            accessApp.show(cartContainer, cartContainer);
            this.handleScroll();
            this.unloader();
        },
        closeCart: function() {
            cartContainer.add("#cart-closer, #cart-promo-details").removeClass("open doubleopen");
            $("body").css("padding-right", "0").removeClass("fixed");
            $("#modal-mask").remove();
            clearTimeout(cartTimer);
            $("#cart-alert-msg").finish();
            accessApp.hide(cartContainer.add("#cart-promo-details"), $("#site-main-content"));
            $(window).scrollTop(0);
            cartTimer2 = setTimeout(function() {
                $("#cart-alert-msg .msg").remove();
                $("#cart-slider .cart-del-confirm .close-me").trigger("click");
                cartView.clearCartError();
            },500);
            $("#add_to_bag").removeClass("ani");
            this.unloader();
        },
        setScrollUI: function() {
            var buttonContainer = $(".cart-btns-cntr"), barEl, barScroll;
            var btns = buttonContainer.find(".cart-checkout-btns");
            var doScroll = (btns.length > 0)  && !cartView.cartInfo.isEmpty;
            if (navigator.platform == "MacIntel") buttonContainer.addClass("mac");
            try {
                var el = new SimpleBar(document.getElementById("cart-slider"));
                barEl = el.getContentElement();
                barScroll = el.getScrollElement();
            } catch(e) {
                barEl = document.getElementById("cart-items");
                barScroll = barEl;
            };

            var floatButtons = $(".cart-checkout-btns.float").hide();
            if (doScroll) {
                if (floatButtons.length == 0) {
                    floatButtons = btns.clone().addClass("float").attr("aria-hidden", "true");
                    if (isMobile) {
                        floatButtons.insertAfter(cartSlider);
                    } else {
                        floatButtons.appendTo($(barEl));
                    };
                    //floatButtons.find(".checkout-btn").append("&nbsp;<span></span>");
                }
                //this.updateCheckoutButton();
            };

            var btnHeight = doScroll ? btns[0].offsetHeight : 0;
            var xPad = (navigator.appVersion.indexOf("Mac")!=-1) ? 30 : 25;
            scrollUIButtonHeight = buttonContainer.height() - btnHeight + xPad;
            
            cartContainer.one("scrollTrigger", function() {
                var scrollThreashold;
                $(window).on("resize", function() {
                    var contentHeight = barEl.offsetHeight, scrollHeight = barScroll.offsetHeight;
                    scrollThreashold = contentHeight - scrollHeight - scrollUIButtonHeight;
                    //console.log("scrollThreashold", contentHeight, scrollHeight, scrollUIButtonHeight, scrollThreashold);
                    $(barScroll).trigger("scroll");
                }).trigger("resize");

                $(barScroll).on("scroll", function() {
                    if (doScroll) {
                        if ($(this).scrollTop() >= scrollThreashold) {
                            floatButtons.hide();
                        } else {
                        	floatButtons.show();
                        };
                        // prevent sticking in iPhone
                        if ($(this).scrollTop() == 0) {
                            $(this).scrollTop(1);
                        }
                    };
                });

            });
            cartContainer.trigger("scrollTrigger");
            var t = setTimeout(function() {
                $(window).resize();
                clearTimeout(t);
            },600);
        },
        updateCheckoutButton: function() {
            var checkoutButtonText = cartContainer.find(".cart-checkout-btns.float .checkout-btn span");
			checkoutButtonText.html("(" + cartModel.getCartData().order.tomsOrderDetailMap.orderTotal + ")");
        },
        handleScroll: function() {
            cartSlider.find(".simplebar-scroll-content").scrollTop(1);
        },
        addItem: function(d) {
            var _this = this, action = "addItem";
            if (arguments[1] && (arguments[1] == "softgood")) action = "addSoftGoodItem";
            setTimeout(_this.openCart.bind(_this), 1500);
            $.when(cartModel.submitData(action, d, "post")).then(function(data) {
                cartView.loadCart(data, "add");
                var obj  = Object.assign({},d,data);
                $('body').trigger('CART.ADD_ITEM',obj);
                cartModel.loadMinicart();
            }, function (err) {
                cartView.throwCartError(cartHelper.getErrMsgs("serviceError"));
            });
        },
        deleteItem: function(d) {
            var ajaxData = {"removalCommerceIds": d.id};
            $.when(cartModel.submitData("removeItem", ajaxData, "post")).then(function(data) {
                cartModel.loadMinicart();
                var $b = $('body');
                $b.trigger('CART.REMOVE_ITEM',d.productMID);
                if(data.order.cartQuantity === 0){
                    $b.trigger('CART.CLEAR_CART');
                }
                cartView.loadCart(data, "delete", d);
            }, function (err) {
                cartView.throwCartError(cartHelper.getErrMsgs("serviceError"));
            });
            this.handleScroll();
        },
        undoDelete: function(d) {
            var action = "addItem";
            if (d.type == "egiftcard-sku") {
                action = "addSoftGoodItem";
                var ajaxData = {"catalogRefIds": d.skuId,"skuType": d.type,"quantity": "1",
                    "productId": d.productId,
                    "softGoodDesign": "Original",
                    "softGoodRecipientEmailAddress": d.recipientEmail,
                    "softGoodRecipientName": d.recipientName,
                    "softGoodSenderEmail": d.senderEmail,
                    "softGoodSenderName": d.senderName,
                    "softGoodMessageData": d.giftCardMessage};
            } else {
                var ajaxData = {"catalogRefIds": d.skuId,"skuType": d.type,"quantity": d.quantity,"productId": d.productId};
            };
            $.when(cartModel.submitData(action, ajaxData, "post")).then(function(data) {
                cartModel.loadMinicart();
                cartView.loadCart(data, "undodelete");
            }, function (err) {
                cartView.throwCartError(cartHelper.getErrMsgs("serviceError"));
            });
        },
        bindQtyChange: function() {
            var _this = this;
            cartContainer
            .on("click", ".qty-minus", function(e) {
                e.preventDefault();
                var myParent = $(this).parents("li");
                var myData = {}, zero = false;
                $("#cart-items li").each(function() {
                    var qty = $(this).data("item").quantity;
                    if ($(this).is(myParent)) {
                        qty--;
                        if (qty == "0") zero = true;
                    }
                    myData[$(this).data("item").id] = qty;
                });
                
                var iData = $(this).parents("li").data("item");
                $.when(cartModel.submitData("updateQuantity", myData, "get")).then(function(data) {
                    cartModel.loadMinicart();
                    var $b = $('body'),d = myParent.data("item");
                    $b.trigger('CART.REMOVE_ITEM',d.productMID);
                    if (zero) {
                        cartView.loadCart(data, "delete", d);
                    } else {
                        cartView.loadCart(data);
                    }
                    if(data.order.cartQuantity===0){
                        $b.trigger('CART.CLEAR_CART');
                    }
                    _this.reporting('remove', iData);
                    accessApp.focusItems();
                }, function (err) {
                    cartView.throwCartError(cartHelper.getErrMsgs("serviceError"));
                });
            })
            .on("click", ".qty-plus", function(e) {
                e.preventDefault();
                var iData = $(this).parents("li").data("item");
                var ajaxData = {"catalogRefIds": iData.skuId,"skuType": iData.type,"quantity": 1,"productId": iData.productId};
                
                $.when(cartModel.submitData("addItem", ajaxData, "post")).then(function(data) {
                    cartModel.loadMinicart();
                    cartView.loadCart(data);
                    var obj  = Object.assign({},ajaxData,data);
                    $('body').trigger('CART.ADD_ITEM',obj);
                    _this.reporting('add', iData);
                    accessApp.focusItems();
                }, function (err) {
                    cartView.throwCartError(cartHelper.getErrMsgs("serviceError"));
                    _this.reporting('itemError', 'Error adding item to cart: ' + iData.productId);
                });
            })
        },
        bindPromoCode: function() {
            var _this = this;
            cartContainer.on("click", "#cart-pcode .close-me", function(e) {
                e.preventDefault();
                _this.removePromoCode($(this).find("#pcode-input").val());
            })
            .on("submit", "#cart-pcode-form", function(e) {
                e.preventDefault();
                var pattern = /^(?!\s*$).+/, el = $(this).find("#pcode-input");
                if (cartHelper.validateInput(el, pattern, "promoCodeError")) {
                    $.when(cartModel.submitData("applyPromoCode", {"couponClaimCode": el.val(), "commerceId": cartModel.getCartData().order.items[0].id}, "get")).then(function(data) {
                        if (data.order) cartModel.loadMinicart();
                        cartView.loadCart(data, null, null, $("#pcode-input"));
                        if (data.formError) {
                            $("body").trigger("CART.PROMO_CODE_INVALID");
                            _this.reporting('promoError', 'ADD ERROR: ' + el.val());
                        };
                        _this.reporting('promoAdd', el.val());
                    }, function (err) {
                        cartView.throwCartError(cartHelper.getErrMsgs("serviceError"));
                        _this.reporting('promoError', 'ADD ERROR: ' + el.val());
                    });
                }
            });
            if (cartHelper.isAndroid()) {
                cartContainer.on("focus", "#pcode-input", function() {
                    $(".cart-checkout-btns.float").addClass("mobile-hide");
                }).on("blur", "#pcode-input", function() {
                    $(".cart-checkout-btns.float").removeClass("mobile-hide");
                });
            };
        },
        removePromoCode: function() {
            var _this = this;
            var removal = $("#pcode-input").val();
            if(arguments[0]){
                removal = arguments[0];
            };
            $.when(cartModel.submitData("applyPromoCode", null, "get")).then(function(data) {
                if (data.order) cartModel.loadMinicart();
                cartView.loadCart(data);
                _this.reporting('promoRemove', removal);
            }, function (err) {
                cartView.throwCartError(cartHelper.getErrMsgs("serviceError"));
                _this.reporting('promoError', 'REMOVE ERROR: ' + removal);
            });
        },
        bindInputUI: function() {
            var inputTarget = ".input-holder input:not([type=checkbox]):not([type=hidden]), .input-holder textarea";
            $("body").on("focus", inputTarget, function() {
                $(this).parent().addClass("filled");
            })
            .on("applyInputUI", inputTarget, function() {
                if ($(this).val().length > 0) {
                    $(this).parent(".input-holder").addClass("filled");
                } else {
                    $(this).parent(".input-holder").removeClass("filled");
                }
            })
            .on("blur change", inputTarget, function() {
               $(this).trigger("applyInputUI");
            })
            .on("click", ".input-holder label:not('.pwd-toggle')", function() {
                $(this).next("input").trigger("focus");
            });
        },
        triggerInputUI: function() {
            $("body").find(".input-holder input:not([type=checkbox]):not([type=hidden]), .input-holder textarea").trigger("applyInputUI");
        },
        bindZipCode: function() {
            var pattern = /^([0-9]{5}(-[0-9]{4})?)?$/;
            cartContainer.on("change", "#cart-zip", function(e) {
                e.preventDefault();
                if (cartHelper.validateInput($(this), pattern, "zipCodeError")) {
                    $.when(cartModel.applyZipCode($(this).val())).then(function(data) {
                        cartView.loadCart(data);
                    }, function (err) {
                        cartView.throwCartError(cartHelper.getErrMsgs("serviceError"));
                    });
                }
            });
        },
        initYMAL: function(e) {
            e.slick({
                infinite: true,
                slidesToShow: 2,
                slidesToScroll: 1,
                arrows: false
            });
        },
        initiateLoginPage: function(type) {
            //$("#atg_cart").submit();
            this.loader();
        },
        passwordToggle: function() {
            $("body").on("change", "input.pwd-toggle", function(e) {
                var targetLabel = $("label[for=" + $(this).attr("id") + "]");
                var pwdField = $(this).parent(".input-holder").find(".pwd-target");
                if ($(this).is(":checked")) {
                    targetLabel.find(".word").text(targetLabel.attr("data-unchecked"));
                    pwdField.attr("type", "text").focus();
                } else {
                    targetLabel.find(".word").text(targetLabel.attr("data-checked"));
                    pwdField.attr("type", "password").focus();
                };
            }).trigger("change");
        },
        loader: function() {
            spinner.stop(true, true).show();
        },
        unloader: function() {
            spinner.fadeOut(300);
        },
        errorReport: function(stat, reqUrl) {
            var gaInfo = "js_cookie_size: " + document.cookie.length;
            var gaErrSrv = $("#jvmname").val();
            if(typeof(stat) != "undefined"){
                gaInfo += ' |status: '+ stat;
            };
            if(typeof(reqUrl) != "undefined"){
                gaInfo += ' |XHRUrl: '+ reqUrl;
            };
            dataLayer.push({
                'event': 'Error',
                'errorLabel': "XHR Error",
                'errorJVM': gaErrSrv,
                'errorInfo': gaInfo
            });
        },
        checkForGlobalErrors: function() {
            if ($("#global-cart-errors").length && ($("#global-cart-errors").children().length > 0)) {
                cartView.throwCartError($("#global-cart-errors").html());
            }
        },
        reporting: function(evnt,elemnt){
            switch (evnt) {
                case "add":
                    var itm = elemnt;
                    dataLayer.push({
                        'event': 'addToCart',
                        'ecommerce': {
                            'currencyCode': itm.currencyCode,
                            'add': {
                                'products': [{
                                    'name': itm.productName,
                                    'id': itm.productMID,
                                    'price': (parseInt(itm.listPrice.replace(/\D/g, ''))/100),
                                    'variant': ((itm.color||itm.lensColor) || "NA"),
                                    'productType': itm.type,
                                    'quantity': 1
                                }]
                            }
                        }
                    });
                    break;
                case "restore":
                    var itm = elemnt;
                    dataLayer.push({
                        'event': 'addToCart',
                        'ecommerce': {
                            'currencyCode': itm.currencyCode,
                            'add': {
                                'products': [{
                                    'name': itm.productName,
                                    'id': itm.productMID,
                                    'price': (parseInt(itm.listPrice.replace(/\D/g, ''))/100),
                                    'variant': ((itm.color||itm.lensColor) || "NA"),
                                    'productType': itm.type,
                                    'quantity': itm.quantity
                                }]
                            }
                        }
                    });
                    break;
                case "remove":
                    var itm = elemnt;
                    dataLayer.push({
                        'event': 'removeFromCart',
                        'ecommerce': {
                            'currencyCode': itm.currencyCode,
                            'remove': {
                                'products': [{
                                    'name': itm.productName,
                                    'id': itm.productMID,
                                    'price': (parseInt(itm.listPrice.replace(/\D/g, ''))/100),
                                    'variant': ((itm.color||itm.lensColor) || "NA"),
                                    'quantity': 1
                                }]
                            }
                        }
                    });
                    break;
                case "delete":
                    var itm = elemnt;
                    dataLayer.push({
                        'event': 'removeFromCart',
                        'ecommerce': {
                            'currencyCode': itm.currencyCode,
                            'remove': {
                                'products': [{
                                    'name': itm.productName,
                                    'id': itm.productMID,
                                    'price': (parseInt(itm.listPrice.replace(/\D/g, ''))/100),
                                    'variant': ((itm.color||itm.lensColor) || "NA"),
                                    'quantity': itm.quantity
                                }]
                            }
                        }
                    });
                    break;
                case "promoAdd":
                    if( window.ga && typeof(ga.getAll) != "undefined" ){
                        var gaNum = ga.getAll()[0].get('name');
                        ga(gaNum + '.send', 'event', 'Floating Cart', 'CouponAdd', elemnt);
                    };
                    break;
                case "promoRemove":
                    if( window.ga && typeof(ga.getAll) != "undefined" ){
                        var gaNum = ga.getAll()[0].get('name');
                        ga(gaNum + '.send', 'event', 'Floating Cart', 'CouponRemove', elemnt);
                    };
                    break;
                case "promoError":
                    if( window.ga && typeof(ga.getAll) != "undefined" ){
                        var gaNum = ga.getAll()[0].get('name');
                        ga(gaNum + '.send', 'event', 'Floating Cart', 'CouponError', elemnt);
                    };
                    break;
                case "itemError":
                    if( window.ga && typeof(ga.getAll) != "undefined" ){
                        var gaNum = ga.getAll()[0].get('name');
                        ga(gaNum + '.send', 'event', 'Floating Cart', 'ItemError', elemnt);
                    };
                    break;
                case "guestCheckout":
                    if( window.ga && typeof(ga.getAll) != "undefined" ){
                        var gaNum = ga.getAll()[0].get('name');
                        ga(gaNum + '.send', 'event', 'Floating Cart', 'Move To Checkout', 'Checkout as a Guest');
                    };
                    break;
                case "guestLoginCheckout":
                    if( window.ga && typeof(ga.getAll) != "undefined" ){
                        var gaNum = ga.getAll()[0].get('name');
                        ga(gaNum + '.send', 'event', 'Floating Cart', 'Move To Checkout', 'Guest Login to Checkout');
                    };
                    break;
                case "softLoggedInCheckout":
                    if( window.ga && typeof(ga.getAll) != "undefined" ){
                        var gaNum = ga.getAll()[0].get('name');
                        ga(gaNum + '.send', 'event', 'Floating Cart', 'Move To Checkout', 'Soft Logged In Checkout');
                    };
                    break;
                case "hardLoggedInCheckout":
                    if( window.ga && typeof(ga.getAll) != "undefined" ){
                        var gaNum = ga.getAll()[0].get('name');
                        ga(gaNum + '.send', 'event', 'Floating Cart', 'Move To Checkout', 'Hard Logged In Checkout');
                    };
                    break;
            }

        },
        loadCartDataLayer: function(){
            $.ajax({
                type: "GET",
                url: "/global/gtm/dataLayerJSON.jsp?dataLayerEvent=checkout-step&pageTypeGA=Shopping%20Bag",
                dataType: 'json',
                cache: false,
                success: function(result) {
                    dataLayer.push(result);
                },
                error: function(result) {
                    if( window.ga && typeof(ga.getAll) != "undefined" ){
                        var gaNum = ga.getAll()[0].get('name');
                        ga(gaNum + '.send', 'event', 'Floating Cart', 'DataLayer Error', 'Unable to load Step 1 Checkout Event');
                    };
                }
            });
        }
    }
    
    return {
        init: appFn.init.bind(appFn),
        openCart: appFn.openCart.bind(appFn),
        setScrollUI: appFn.setScrollUI.bind(appFn),
        triggerInputUI: appFn.triggerInputUI.bind(appFn),
        updateCheckoutButton: appFn.updateCheckoutButton,
        initYMAL: appFn.initYMAL.bind(appFn),
        bindInputUI: appFn.bindInputUI.bind(appFn),
        passwordToggle: appFn.passwordToggle.bind(appFn),
        loader: appFn.loader.bind(appFn),
        unloader: appFn.unloader.bind(appFn),
        errorReport: appFn.errorReport.bind(appFn)
    }
})();

var accessApp = (function() {
    return {
        init: function() {
            var _this = this;
            $("body").on("click", "[aria-expanded]", function() {
                if ($(this).attr("aria-expanded") == "false") {
                    _this.expand($(this));
                } else {
                    _this.collapse($(this));
                };
            });
        },
        show: function(el) {
            el.attr("aria-hidden", "false");
            if (arguments[1]) arguments[1].focus();
        },
        hide: function(el) {
            el.attr("aria-hidden", "true");
            if (arguments[1]) arguments[1].focus();
        },
        expand: function(el) {
            el.attr("aria-expanded", "true");
            this.show(el.next(".exp-panel"));
        },
        collapse: function(el) {
            el.attr("aria-expanded", "false");
            this.hide(el.next(".exp-panel"));
        },
        focusCart: function() {
            $("#cart-container").focus();
        },
        focusItems: function() {
            $("#cart-items").focus();
        }
    }
})();

var applePayApi = (function() {
    var merchantIdentifier = '', availableShipMthds = {}, shipMthdsID = {},
        apayButton = "", cartOrder, currency = ($("#locale").val() == "en_CA") ? "CAD" : "USD";
    var paymentRequest = {
        currencyCode: currency,
        requiredShippingContactFields : ["email", "name", "postalAddress", "phone"],
        requiredBillingContactFields : ["email", "name", "postalAddress", "phone"],
        merchantCapabilities: ['supports3DS']
    };
    var appFn = {
        init: function() {
            var _this = this, args = arguments;
            apayButton = args[0];
            if (typeof appPayData != "undefined") {
                merchantIdentifier = appPayData.apMerchantId;
                _this.initButton(args[1]);
                $.extend(true, paymentRequest, appPayData.request);
                $("body").on("click", apayButton, function(e) {
                    e.preventDefault();
                    _this.startSession(args[1]);
                    cartView.clearCartError();
                });
            };
        },
        initButton: function() {
            //var promise = ApplePaySession.canMakePaymentsWithActiveCard(merchantIdentifier);
            var _this = this, pType = arguments[0] || "";
            //promise.then(function (canMakePayments) {
                if (ApplePaySession.canMakePayments) {
                    if (pType == "checkout") {
                        $("#apple-pay-cntr").removeClass("no-display").addClass("enabled");
                        $("#co-applepay-ready").on("click", function() {
                            if (!availableShipMthds.shippingMethodList) {
                                //console.log("ship methods not set. calling getShippingMethods");
                                $.when(cartModel.submitData("getShippingMethods", {}, "post")).then(function(shMthods) {
                                    availableShipMthds = shMthods;
                                    cartOrder = cartModel.getCartData().order;
                                    paymentRequest.shippingMethods = _this.getSelectedShippingMthd(availableShipMthds);
                                });
                            };
                        });
                    } else {
                        $(apayButton).removeClass("no-display");
                    };
                };
            //});
        },
        startSession: function() {
            //console.log("start AP session");
            var _this = this, isCheckout = (arguments[0] == "checkout") ? true : false;
            cartOrder = cartModel.getCartData().order;
            if (isCheckout) {
                cartOrder = opcoModel.getCheckoutData().order;
                paymentRequest.shippingContact = _this.getShippingContact();
                paymentRequest.shippingMethods = _this.getSelectedShippingMthd(availableShipMthds);
            };
            paymentRequest.lineItems = this.getLineItems(cartOrder);
            paymentRequest.total = this.getOrderTotal(cartOrder);
            var APSession = new ApplePaySession(3, paymentRequest);
            APSession.begin();
            APSession.onvalidatemerchant = function(event) {
                var valURL = event.validationURL;
                $.when(cartModel.submitData("verifyApMerchant", {apiURL: valURL}, "post")).then(function(data) {
                    APSession.completeMerchantValidation(data.respJsonObj);
                });
            };
            APSession.onshippingcontactselected = function(event) {
                var apShipAddy = event.shippingContact, hasError = false, errs = [];
                var update = {
                    newTotal: paymentRequest.total,
                    newLineItems: paymentRequest.lineItems,
                };
                //console.log("shipping address", apShipAddy);
                if (appPayData.allowedCountries.indexOf(apShipAddy.countryCode.toUpperCase()) < 0) {
                    var err = _this.displayAPError("shippingContactInvalid", "country", cartHelper.getErrMsgs("applePayCountryErr"));
                    errs.push(err);
                    hasError = true;
                } else if (!cartHelper.APZipPattern[apShipAddy.countryCode.toUpperCase()].test(apShipAddy.postalCode)) {
                    var err = _this.displayAPError("shippingContactInvalid", "postalCode", cartHelper.getErrMsgs("applePayZipErr"));
                    errs.push(err);
                    hasError = true;
                };
                if (hasError) {
                    update.errors = errs;
                    APSession.completeShippingContactSelection(update);
                } else {
                    var params = _this.formatShippingAddy(apShipAddy);
                    if (cartOrder.orderPromos) params.couponCode = cartOrder.orderPromos.promocode;
                    //console.log("addy params", params);
                    // Initialize order and get shipping methods
                    $.when(cartModel.submitData("initApCheckout", params, "post")).then(function(data) {
                        if (data.formError) {
                            var errObj = _this.mapAPErrors(data.formExceptions[0]);
                            var update2 = {
                                newTotal: paymentRequest.total,
                                newLineItems: paymentRequest.lineItems,
                                errors: [errObj.apErr]
                            };
                            if (errObj.apErr.code == "unknown") {
                                if (isCheckout) {
                                    opcoApp.handleFormErrors({"formError": true, "errorMessage": errObj.message}, "#co-global-err");
                                } else {
                                    cartView.throwCartError(errObj.message);
                                };
                                APSession.abort();
                            } else {
                                APSession.completeShippingContactSelection(update2);
                            };
                        } else {
                            $.when(cartModel.submitData("getShippingMethods", {}, "post")).then(function(shMthods) {
                                cartOrder = data.order;
                                paymentRequest.total = _this.getOrderTotal(cartOrder);
                                paymentRequest.lineItems = _this.getLineItems(cartOrder);
                                paymentRequest.shippingMethods = _this.getAPShippingMthds(shMthods);
                                var update2 = {
                                    newTotal: paymentRequest.total,
                                    newLineItems: paymentRequest.lineItems,
                                    newShippingMethods: paymentRequest.shippingMethods
                                };
                                APSession.completeShippingContactSelection(update2);
                                cartModel.setCartData(data);
                            });
                        };
                    });
                };
            };
            APSession.onshippingmethodselected = function(event) {
                var shipId = shipMthdsID[event.shippingMethod.identifier];
                var estimatedDeliveryDate = shipMthdsID[event.shippingMethod.detail];
                $.when(cartModel.submitData("updateShippingMethod", {"selectedShipper": shipId, "estimatedDeliveryDate" : estimatedDeliveryDate}, "post")).then(function(data) {
                    cartOrder = data.order;
                    paymentRequest.total = _this.getOrderTotal(cartOrder);
                    paymentRequest.lineItems = _this.getLineItems(cartOrder);
                    var update = {
                        newTotal: paymentRequest.total,
                        newLineItems: paymentRequest.lineItems
                    };
                    APSession.completeShippingMethodSelection(update);
                });
            };
            APSession.onpaymentauthorized = function (event) {
                var params = {applePayData: event.payment};
                // call service to submit order
                $.when(cartModel.submitData("submitApOrder", JSON.stringify(params), "post", "json")).then(function(result) {
                    if (result.formError) {
                        var errObj = _this.mapAPErrors(result.formExceptions[0]);
                        var authorizationResult = {
                            status: ApplePaySession.STATUS_FAILURE,
                            errors: (errObj.apErr.code == "unknown") ? [] : [errObj.apErr]
                        };
                        if (errObj.apErr.code == "unknown") {
                            if (isCheckout) {
                                opcoApp.handleFormErrors({"formError": true, "errorMessage": errObj.message}, "#co-global-err");
                            } else {
                                cartView.throwCartError(errObj.message);
                            };
                        };
                        APSession.completePayment(authorizationResult);
                    } else {
                        var authorizationResult = {
                            status: ApplePaySession.STATUS_SUCCESS
                        };
                        APSession.completePayment(authorizationResult);
                        window.location.href='/checkout/confirm/order_confirmation.jsp';
                    };
                });
            };
            APSession.oncancel = function(event) {
                cartApp.unloader();
                if (isCheckout) location.reload();
            };
        },
        setCartOrder: function(d) {
            cartOrder = d;
        },
        storeShippingMthds: function(d) {
            availableShipMthds = d;
        },
        getAPShippingMthds: function(d) {
            var _this = this, apShipMthds = [], shMthds = d.shippingMethodList || d.availableMethods ||[];
            $.each(shMthds, function(i, v) {
                var shipDetail = v.delivDate.replace("Estimated", "Est.");
                shipDetail += (v.freeShip == "true") ? ' Free' : " " + v.price;
                var shpMthd = {
                    "label": v.shipper,
                    "detail": shipDetail,
                    "amount": (v.freeShip == "true") ? 0 : _this.makeNum(v.price),
                    "identifier": v.method.replace(/\s/g, "")
                }
                apShipMthds.push(shpMthd);
                shipMthdsID[shpMthd.identifier] = v.method;
            });
            return apShipMthds;
        },
        getSelectedShippingMthd: function(d) {
            var _this = this, apShipMthds = [], shipInfo = cartOrder.shipping, shipMthd,
                shMthds = d.shippingMethodList || [];
            $.each(shipInfo, function(i, v) {
                if ((v.shippingMethod != "electronicShippingGroup") && (v.shippingMethod != null)) {
                    shipMthd = v.shippingMethod;
                    return false;
                };
            });            
            $.each(shMthds, function(i, v) {
                if (v.method == shipMthd) {
                    var shipDetail = v.delivDate.replace("Estimated", "Est.");
                    shipDetail += (v.freeShip == "true") ? ' Free' : " " + v.price;
                    var shpMthd = {    
                        "label": v.shipper,
                        "detail": shipDetail,
                        "amount": (v.freeShip == "true") ? 0 : _this.makeNum(v.price),
                        "identifier": v.method.replace(/\s/g, "")
                    }
                    apShipMthds.push(shpMthd);
                    shipMthdsID[shpMthd.identifier] = v.method;
                };
            });
            return apShipMthds;
        },
        getShippingContact: function() {
            var shippingContact = {};
            if (cartOrder != null) {
                var shipInfoArr = cartOrder.shipping, shipInfo;
                $.each(shipInfoArr, function(i, v) {
                    if (v.shippingMethod != "electronicShippingGroup") {
                        shipInfo = v.address;
                        return false;
                    };
                });
                shippingContact = {
                    "givenName" : shipInfo.firstName,
                    "familyName" : shipInfo.lastName,
                    "addressLines" : [shipInfo.address1],
                    "locality" : shipInfo.city,
                    "postalCode" : shipInfo.postalCode,
                    "administrativeArea" : shipInfo.state,
                    "phoneNumber" : shipInfo.phoneNumber,
                    "countryCode" : shipInfo.country,
                    "country" : shipInfo.countryName,
                    "emailAddress" : $("#co-cust-email").val() || $("#userEmail").val()
                };
                if (shipInfo.address2) shippingContact.addressLines.push(shipInfo.address2);
            };
            return shippingContact;
        },
        getOrderTotal: function(ord) {
            return {label: 'TOMS', amount: this.makeNum(ord.tomsOrderDetailMap.orderTotal)};
        },
        getLineItems: function(ord) {
            var orderDts = ord.tomsOrderDetailMap, lineItems = [];
            lineItems.push(this.apLineItem("Merchandise", this.makeNum(orderDts.subTotal)));
            if (orderDts.discountTotal.replace(/\D+/g, '') != "000") lineItems.push(this.apLineItem("Discount", "-"+this.makeNum(orderDts.discountTotal)));
            lineItems.push(this.apLineItem("Shipping", this.makeNum(ord.shippingTotal)));
            lineItems.push(this.apLineItem("Estimated Tax", this.makeNum(orderDts.taxTotal)));
            if (orderDts.storeCreditsTotalApplied) {
                lineItems.push(this.apLineItem("Store Credit", "-"+this.makeNum(orderDts.storeCreditsTotalApplied)));
            };
            if (orderDts.giftCertificatesTotalApplied) {
                lineItems.push(this.apLineItem("Gift Card", "-"+this.makeNum(orderDts.giftCertificatesTotalApplied)));
            };
            return lineItems;
        },
        apLineItem: function(labl, amt) {
            var apItem = {
                "label" : labl,
                "amount": amt,
                "type": "final"
            };
            return apItem;
        },
        makeNum: function(a) {
            return a.replace(/[^0-9.]/g, '');
        },
        formatShippingAddy: function(a) {
            var addy = {
            "country": a.countryCode.toUpperCase() || "",
            "firstName": a.givenName || "",
            "lastName": a.familyName || "",
            "address1": a.addressLines && a.addressLines[0] || "",
            "address2": a.addressLines && a.addressLines[1] || "",
            "city": a.locality || "",
            "state": a.administrativeArea.toUpperCase() || "",
            "postalCode": a.postalCode || "",
            "phoneNumber": a.phoneNumber || "",
            "email": a.emailAddress || ""
            };
            if (addy.country == "CA" && (addy.postalCode.length == 4)) addy.postalCode = addy.postalCode + "0A0";
            return addy;
        },
        mapAPErrors: function(excp) {
            var errMap = {
                "generalApplePayError": {"p1":"unknown", "p2":null, "p3":cartHelper.getErrMsgs("serviceError")},
                "shippingContactInvalid": {"p1":"shippingContactInvalid", "p2":"addressLines", "p3":cartHelper.getErrMsgs("appleGenErr")},
                "billingDetailsInvalid": {"p1":"unknown", "p2":null, "p3":cartHelper.getErrMsgs("serviceError")},
                "applePayAuthFailure": {"p1":"unknown", "p2":null, "p3":excp.localizedMessage},
                "postalCodeInvalid": {"p1":"shippingContactInvalid", "p2":"postalCode", "p3":cartHelper.getErrMsgs("applePayZipErr")},
                "countryInvalid": {"p1":"shippingContactInvalid", "p2":"country", "p3":cartHelper.getErrMsgs("applePayCountryErr")},
                "invalidShippingCountry": {"p1":"shippingContactInvalid", "p2":"country", "p3":cartHelper.getErrMsgs("applePayCountryErr")},
                "stateInvalid": {"p1":"shippingContactInvalid", "p2":"administrativeArea", "p3":cartHelper.getErrMsgs("applePayStateErr")},
                "addressInvalid": {"p1":"shippingContactInvalid", "p2":"addressLines", "p3":cartHelper.getErrMsgs("applePayAddyTooLong")},
                "restrictedPOBoxStateError": {"p1":"shippingContactInvalid", "p2":"addressLines", "p3":cartHelper.getErrMsgs("applePayPOBoxErr")},
                "expressCheckoutPOBoxError": {"p1":"shippingContactInvalid", "p2":"addressLines", "p3":cartHelper.getErrMsgs("applePayPOBoxErr")},
                "emailInvalid": {"p1":"shippingContactInvalid", "p2":"emailAddress", "p3":cartHelper.getErrMsgs("applePayEmailErr")},
                "phoneInvalid": {"p1":"shippingContactInvalid", "p2":"phoneNumber", "p3":cartHelper.getErrMsgs("applePayPhoneErr")},
                "poBoxError": {"p1":"unknown", "p2":null, "p3":cartHelper.getErrMsgs("poboxOrderErr")},
                "footwearProductQtyNotAvailable": {"p1":"unknown", "p2":null, "p3":excp.localizedMessage},
                "eyewearProductQtyNotAvailable": {"p1":"unknown", "p2":null, "p3":excp.localizedMessage},
                "checkoutErrorNoOptionProd": {"p1":"unknown", "p2":null, "p3":excp.localizedMessage},
                "checkoutErrorOneOptionProd": {"p1":"unknown", "p2":null, "p3":excp.localizedMessage},
                "checkoutErrorOneOptionSizeProd": {"p1":"unknown", "p2":null, "p3":excp.localizedMessage},
                "checkoutErrorTwoOptionProd": {"p1":"unknown", "p2":null, "p3":excp.localizedMessage},
                "otherProductQtyNotAvailable": {"p1":"unknown", "p2":null, "p3":excp.localizedMessage},
                "billingFirstNameInvalid": {"p1":"billingContactInvalid", "p2":"name", "p3":excp.localizedMessage},
                "billingLastNameInvalid": {"p1":"billingContactInvalid", "p2":"name", "p3":excp.localizedMessage},
                "billingAddressInvalid": {"p1":"billingContactInvalid", "p2":"addressLines", "p3":excp.localizedMessage},
                "billingCityInvalid": {"p1":"billingContactInvalid", "p2":"locality", "p3":excp.localizedMessage},
                "billingStateInvalid": {"p1":"billingContactInvalid", "p2":"administrativeArea", "p3":excp.localizedMessage},
                "billingPostalCodeInvalid": {"p1":"billingContactInvalid", "p2":"postalCode", "p3":excp.localizedMessage},
                "billingCountryInvalid": {"p1":"billingContactInvalid", "p2":"country", "p3":excp.localizedMessage},
                "shippingFirstNameInvalid": {"p1":"shippingContactInvalid", "p2":"name", "p3":excp.localizedMessage},
                "shippingLastNameInvalid": {"p1":"shippingContactInvalid", "p2":"name", "p3":excp.localizedMessage},
                "shippingAddressInvalid": {"p1":"shippingContactInvalid", "p2":"addressLines", "p3":excp.localizedMessage},
                "shippingCityInvalid": {"p1":"shippingContactInvalid", "p2":"locality", "p3":excp.localizedMessage},
                "shippingStateInvalid": {"p1":"shippingContactInvalid", "p2":"administrativeArea", "p3":excp.localizedMessage},
                "shippingCountryInvalid": {"p1":"shippingContactInvalid", "p2":"country", "p3":excp.localizedMessage},
                "shippingPostalCodeInvalid": {"p1":"shippingContactInvalid", "p2":"postalCode", "p3":excp.localizedMessage}
            }
            var code = (errMap[excp.errorCode]) ? excp.errorCode : "generalApplePayError";
            //console.log("error", code, errMap[code].p1, errMap[code].p3);
            return {apErr: this.displayAPError(errMap[code].p1, errMap[code].p2, errMap[code].p3), message: errMap[code].p3};
        },
        displayAPError: function(code, fld, msg) {
        var err = (code == "unknown") ? new ApplePayError(code) : new ApplePayError(code, fld, msg);
            return err;
        }
    };
    return {
        init: appFn.init.bind(appFn),
        storeShippingMthds: appFn.storeShippingMthds.bind(appFn)
    };
})();
