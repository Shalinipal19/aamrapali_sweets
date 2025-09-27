"use strict";

var base_url = $('#base-url').attr('data-url');
var key_val = $('#base-key').attr('data-key');

$(document).ready(function () {
    $('.slider-big').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
        fade: true,
        asNavFor: '.slider-small'
    });

    $('.slider-small').slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        asNavFor: '.slider-big',
        dots: false,
        arrows: true,
        focusOnSelect: true
    });
});

$(document).ready(function() {
    $('.popup-image').magnificPopup({
        type: 'image',
        gallery: {
            enabled: true
        },
        removeDelay: 300,
        minClass: 'mfp-fade'
    });
});

// Price format function
function formatInr(num) {
    return " " + parseInt(num).toLocaleString('en-IN');
}

function fetchFilteredProducts(min, max) {
    const categoryId = $('#price-filter').data('category-id');

    $.ajax({
        type: "GET",
        url: base_url + "/filter-products",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
            min_price: min,
            max_price: max,
            category_id: categoryId,
        },
        success: function(response) {
            // Update product list
            $('#product-grid').html(response.html);

            $('#demo1').text(formatInr($('#range1').val()));
            $('#demo2').text(formatInr($('#range2').val()));
        },
        error: function(xhr) {
            console.error("Error fetching products:", xhr.responseText);
        }
    });
}

function updateRangeDisplay() {
    let min = parseInt($('#range1').val());
    let max = parseInt($('#range2').val());

    if (min > max) [min, max] = [max, min];

    $('#demo1').text(formatInr(min));
    $('#demo2').text(formatInr(max));

    fetchFilteredProducts(min, max);
}

$(document).ready(function () {
    if ($('#price-filter').length > 0) {
        // updateRangeDisplay();
        let min = parseInt($('#range1').val());
        let max = parseInt($('#range2').val());

        if (min > max) [min, max] = [max, min];

        $('#demo1').text(formatInr(min));
        $('#demo2').text(formatInr(max));
        $('#range1, #range2').on('input change', updateRangeDisplay);
        
    }
});




function selectSize(sz,szId)
{
   $('.sizeList').removeClass('active');
   $('#size_'+szId).addClass('active');
   $('#selected_size_text').text(sz);
   $('#selected_size').val(szId);

   $('#qtyCartDetail').val(1);
   
    $.ajax({
         type: "POST",
         headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
         },
         url: base_url + "/check-size-in-cart", 
         data: {price_id: szId },
         dataType: "json",  
         cache:false,
            success: function(data){
                $('#mainPriceBox').html(data.priceHtml); // Updates price
                if(data.stock_status==2){
                    $('.cartBtn').html('<button type="button" name="add" class="btn btn-default product-form-cart-submit"><i class="icon anm anm-cart-l me-2"></i> <span>Out of Stock</span></button>');
                    $('.stockStatus').html('<span class="d-flex-center stockLbl outofstock text-uppercase">Out of Stock</span>');
                } else {
                    $('.cartBtn').html('<button data-bs-placement="top" title="Add to Cart" type="button" onclick="addToCart()" name="add" class="btn btn-secondary product-form-cart-submit"><i class="icon anm anm-cart-l me-2"></i> <span>Add to cart</span></button>');
                    $('.stockStatus').html('<span class="d-flex-center stockLbl instock text-uppercase">In stock</span>');
                }
            },error:function(){
               $('#alertMsg').removeClass('text-success');
               $('#alertMsg').removeClass('text-warning');
               $('#alertMsg').addClass('text-danger');
               $('#alertMsg').text('Something went wrong');
               $('#addtocart_modal').modal('show');
            }
    });// you have missed this bracket
}

function addToCart(pid='0',rid='0',qty=1,page_type='not_cart',actType='add')
{   
    if(pid=='0')
    {
         var pid=$('#product_id').val();
         var rid=$('#selected_size').val();
         var qty=$('#qtyCartDetail').val();
    }

     $.ajax({
         type: "POST",
         headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		 },
         url: base_url + "/add-to-cart", 
         data: {proid: pid,rowid: rid,quantity: qty,page_type: page_type },
         dataType: "json",  
         cache:false,
         success: 
              function(data){
                $('.cart-bigcounter').html(data.cart_count);  
                if(page_type=='View')
                {
                    $('#grand_total').text(data.grand_total);
                    $('#payable_amount').text(data.payable_amount);
                    $('#total_priceView_'+rid).text(data.total_price);
                }
                else 
                {
                    if(actType=='add')
                    {
                        document.getElementById('btnminiCart').click();
                    }
                }
                getCartDetail();
              },error:function(){
               $('#alertMsg').removeClass('text-success');
               $('#alertMsg').removeClass('text-warning');
               $('#alertMsg').addClass('text-danger');
               $('#alertMsg').text('Something went wrong');
               $('#addtocart_modal').modal('show');
            }
        });// you have missed this bracket
}

function addProductCart(pid,typ='NA')
{
  switch(typ)
  {
    case "NA":
       var qty=$('#qtyCartDetail').val();
       var fQty=qty;
    break;

    case "plus":
       var qty=$('#qtyCartDetail').val();
       var fQty=parseInt(qty) + parseInt(1);
    break;

    case "minus":
       var qty=$('#qtyCartDetail').val();
       var fQty=parseInt(qty) - parseInt(1);
    break;
  }
  addToCart(pid,fQty,'Detail');
}

function getCartDetail()
{
     $.ajax({
         type: "POST",
         headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
           },
         url: base_url + "/cart-detail", 
         data: {mode: 'cartDetail' },
         dataType: "html",  
         cache:false,
         success: 
              function(data){
                $('#minicart-drawer').html(data); 
                
              },error:function(){
               $('#alertMsg').removeClass('text-success');
               $('#alertMsg').removeClass('text-warning');
               $('#alertMsg').addClass('text-danger');
               $('#alertMsg').text('Something went wrong');
            //    $('#minicart-drawer').text('show');
               
              }
     });
}
$(document).on('click', '#btnminiCart', function(e) {
    e.preventDefault();
    getCartDetail();
});

function updateQty(cartId, proId, prcId, page_type, act) {
    var qty = $('#qtyCart' + page_type + '_' + cartId).val();
    var fQty;

    switch (act) {
        case "minus":
            fQty = (qty == 1) ? 1 : parseInt(qty) - 1;
            break;
        case "plus":
            fQty = parseInt(qty) + 1;
            break;
    }

    $('#qtyCart' + page_type + '_' + cartId).val(fQty);

    if (page_type === 'Side') {
        $('#qtyCartDetail').val(fQty);
    } else if (page_type === 'Detail') {
        $('#qtyCartSide_' + cartId).val(fQty);
    }

    addToCart(proId, prcId, fQty, page_type, 'update');
}

function removeCart(page_type,cartId) {
    
    $.ajax({
        type: "POST",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: base_url + "/remove-cart",
        data: { cart_id: cartId,page_type: page_type },
        dataType: "json",
        cache: false,
        success: 
            function(data){
                $('#crt_row'+page_type+'_'+cartId).remove();
                $('.cart-count').html(data.cart_count);  //as a debugging message.
                if(page_type=='Cart')
                {
                    var ship_charge=data.shipping_charge;
                    if(ship_charge!=0)
                    {
                          var shipHtml='<i class="icon anm anm-dollar-sign-r"></i> '+ship_charge;
                    }
                    else
                    {
                         var shipHtml='<b style="color:green">FREE</b>';
                    }
                    $('#shipping_charge').html(shipHtml);
                    $('#grand_total').text(data.grand_total);
                    $('#payable_amount').text(data.payable_amount);
                    $('#total_price').text(data.total_price);
                }
                getCartDetail();
              },error:function(){
               $('#alertMsg').removeClass('text-success');
               $('#alertMsg').removeClass('text-warning');
               $('#alertMsg').addClass('text-danger');
               $('#alertMsg').text('Something went wrong');
               $('#addtocart_modal').modal('show');
              }
          });// you have missed this bracket
}

function checkoutLoginForm()
{
    var disStyle=document.getElementById('checkout-login-fieldset').style.display;

    if(disStyle=='none')
    {
        document.getElementById('checkout-login-fieldset').style.display="flex";
    }
    else
    {
         document.getElementById('checkout-login-fieldset').style.display="none";
    }
}

function checkCreateAccount()
{
   var chk=document.getElementById('create_account').checked;
   if(chk==true)
   {
      $('#ship_password').prop('required',true);
      $('#gen_pass').show();
   }
   else
   {
      $('#ship_password').prop('required',false);
      $('#gen_pass').hide();
   }
}


function selectAddress(aid)
{
    $('#shippaddress').val(aid);
}

function addNewAddress() {
    $('#ship_name').val('');
    $('#ship_contact').val('');
    $('#ship_state').val('');
    $('#ship_city').val('');
    $('#ship_pincode').val('');
    $('#ship_address').val('');
    $('#ship_landmark').val('');
    $('#ship_email').val('');

    if ($("#add_row_id").length != 0) {
        $('#add_row_id').remove();
    }

    $('#add_act_type').val('add_address'); 

    $('#address_book').hide();
    $('#savedAddressList').hide();
    $('#checkout-form').show();
}

function cancelAddAddress()
{
  $('#checkout-form').hide();
  $('#address_book').show();
  $('#savedAddressList').show();
  $('#add_act_type').val('add_address'); 
}

function editAddress(aid)
{
    $.ajax({
        type: "POST",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: base_url + "/user/edit-address",
        data:{rId:aid},
        success: function(response){
            var data = jQuery.parseJSON(response);
            var dt = data.shippingAddress[0];
              
            var rid=dt.id;
            var name=dt.name;
            var city=dt.city;
            var contact=dt.contact;
            var country=dt.country;
            var state=dt.state;
            var pincode=dt.pincode;
            var address=dt.address;
            var email    = dt.email;    
            var landmark = dt.landmark;

            $('#ship_name').val(name);
            $('#ship_city').val(city);
            $('#ship_contact').val(contact);
            $('#ship_country').val(country);
            $('#ship_state').val(state);
            $('#ship_pincode').val(pincode);
            $('#ship_address').text(address);
            $('#ship_landmark').val(landmark); 
            $('#ship_email').val(email).prop('readonly', true) .css('background-color', '#f0f0f0'); 

            $('#shipping_address_form').append('<input type="hidden" id="add_row_id" value="'+ rid +'" name="row_id">');
            $('#add_act_type').val('edit_address');    
            $('#address_book').hide();
            $('#checkout-form').show();
        }
    });

}

function deleteAddress(aid)
{
        if(confirm('Are you sure, you want to delete it?'))
        {
            $.ajax({
                type: "POST",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: base_url + "/user/delete-address",
                data:{rId:aid},
                success: function(response){
                        if(response=="1")
                        {
                            $('#add_' + aid).remove();
                            $('#alertMsg').removeClass('text-danger');
                            $('#alertMsg').removeClass('text-warning');
                            $('#alertMsg').addClass('text-success');
                            $('#alertMsg').text('Address Removed Successfully');
                            $('#addtocart_modal').modal('show');
                        }
                        else
                        {
                           $('#alertMsg').removeClass('text-success');
                           $('#alertMsg').removeClass('text-warning');
                           $('#alertMsg').addClass('text-danger');
                           $('#alertMsg').text('Something went wrong');
                           $('#addtocart_modal').modal('show');
                        }
                        $('#add_act_type').val('add_address'); 
                        
                    }
                });
        }
}

$(document).ready(function () {
    $(".toggle-arrow").on("click", function (e) {
        e.preventDefault();
        $(this).siblings(".menu-dropdown").slideToggle();

        $(this).find("i").toggleClass("rotated");
    });
});

$('#searchBox').on('keyup', function() {
    let query = $(this).val();

    if(query.length > 1) {
        $.ajax({
            url: base_url + "/search-suggestions",
            type: 'GET',
            data: { q: query },
            success: function(data) {
                let html = '';
                data.forEach(function(item) {
                    html += '<div class="suggest-item" data-url="'+item.detail_url+'">';
                    html += '<strong>' + item.name + '</strong>';
                    html += '</div>';
                });
                $('#suggestions').html(html).show();
            }
        });
    } else {
        $('#suggestions').hide();
    }
});

// click on suggestion
$(document).on('click', '.suggest-item', function() {
    let url = $(this).data('url');
    if(url){
        window.location.href = url; 
    }
});

$(document).on('click', '.pagination a', function(e) {
    e.preventDefault();

    let pageUrl = $(this).attr('href');

    pageUrl = pageUrl.replace("/collections/", "/filter-products?collection=");

    console.log("Fixed Ajax URL:", pageUrl);

    let min = $('#range1').val();
    let max = $('#range2').val();
    let categoryId = $('#price-filter').data('category-id');

    $.ajax({
        url: pageUrl,
        type: "GET",
        data: {
            min_price: min,
            max_price: max,
            category_id: categoryId
        },
        success: function(response) {
            console.log("Ajax success ", response);
            $('#product-container').html(response.html);
            $('.product-count-text').html('<i class="feather-package"></i> ' + response.productCount + ' PRODUCTS');
            $('#demo1').text(response.minPrice);
            $('#demo2').text(response.maxPrice);
        },
        error: function(xhr) {
            console.error("Ajax Error", xhr.responseText);
        }
    });
});





// Validate Phone Number
function validatePhoneNumber(input) {
    let phoneError = document.getElementById("phoneError");
    let phoneRegex = /^[0-9]*$/; 
    if (!phoneRegex.test(input.value)) {
        phoneError.style.display = "block";
        phoneError.textContent = "Only numbers are allowed!";
        input.value = input.value.replace(/\D/g, ''); 
    } else if (input.value.length !== 10) {
        phoneError.style.display = "block";
        phoneError.textContent = "Please enter a valid 10-digit number.";
    } else {
        phoneError.style.display = "none";
    }
}





