var base_url=$('#base-url').attr('data-url');
var key_val=$('#base-key').attr('data-key');

function selectProData(value, field) {
    let inputField = document.getElementById(field); 

    if (value === "add_new") {
        inputField.style.display = "block"; 
        inputField.value = ""; 
        inputField.focus(); 
    } else if (value) {
        inputField.value = value; 
    }
}

function selectProData(vl,typ)
{
    if(vl=='add_new')
    {
        $('#select_'+typ).hide();
        $('#'+typ).val("");
        $('#'+typ).show();
        $('#'+typ+'_cancelBtn').show();
    }
    else
    {
        $('#'+typ).val(vl);
        $('#select_'+typ).show();
        $('#'+typ).hide();
        $('#'+typ+'_cancelBtn').hide();
    }
}

function cancelProData(typ)
{
    $('#select_'+typ).val("");
    $('#select_'+typ).show();
    $('#'+typ).hide();
    $('#'+typ+'_cancelBtn').hide();
}

function deleteData(md,rid)
{   
 if (confirm('Are you sure you want to delete this?')) {
     $.ajax({
         type: "POST",
         headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		    },
         url: "delete-data", 
         data: {rowid: rid , mode : md },
         dataType: "text",  
         cache:false,
         success: 
              function(data){
                $('#tr_' + rid).remove();  //as a debugging message.
                $('#msgDivAjax').html('<div class="alert alert-success">Deleted Successfully</div>');
              },error:function(){
              	$('#msgDivAjax').html('<div class="alert alert-danger">Something went wrong</div>');
              }
      });// you have missed this bracket
   }
}

function changeStatus(md,act,rid)
{   
 if (confirm('Are you sure you want to ' + act + ' this?')) {
   
     $.ajax({
		     	 headers: {
				        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				 },
		         type: "POST",
		         url: "change-status", 
		         data: {rowid: rid , mode : md , action : act},
		         dataType: "text",  
		         cache:false,
		         success: function(data){

						switch(md)
						{
                            case "product_best_seller":
                                $('#bst_' + rid).html(data);  //as a debugging message.
                            break;

                            case "stock":
                                $('#stk_' + rid).html(data);  //as a debugging message.
                            break;

                            case "gifting":
                                $('#gt_' + rid).html(data);  //as a debugging message.
                            break;

                            case "product_newly_launched":
                                $('#nlst_' + rid).html(data);  //as a debugging message.
                            break;

							default:
							   $('#st_' + rid).html(data);  //as a debugging message.
							break;
						}
						
		                switch(act)
		                {
		                  case "activate":
                             if(md=='product_best_seller')
                             {
                                var act_txt="Marked as Best Seller";
                             }
                             else if(md=='stock')
                             {
                                var act_txt="Out of Stock";
                             }
                             else if(md=='gifting')
                             {
                                var act_txt="Mark as Gifting";
                             }
                             else if(md=='product_newly_launched')
                             {
                                var act_txt="Marked as Newly Launched";
                             }
                             else
                             {
                                var act_txt="Activated";
                             }
		                  break;
						  
		                  case "deactivate":
                             if(md=='product_best_seller')
                             {
                                var act_txt="Removed from Best Seller";
                             }
                             else if(md=='stock')
                             {
                                var act_txt="Out of Stock";
                             }
                             else if(md=='gifting')
                             {
                                var act_txt="Remove From Gifting";
                             }
                             else if(md=='product_newly_launched')
                             {
                                var act_txt="Removed from Newly Launched";
                             }
                             else
                             {
                                var act_txt="Deactivated";
                             }
		                  break;
		                }
						
		               $('#msgDivAjax').html('<div class="alert alert-success">'+ act_txt +' Successfully</div>');
		          },
		          error:function(){
                     $('#msgDivAjax').html('<div class="alert alert-danger">Something went wrong</div>');
		          }
          });// you have missed this bracket
   }
}

$('#category').on('change', function () {
      var category_id = $(this).val();
      if (category_id) {
          $.ajax({
              url: '/admin/get-subcategories/' + category_id,
              type: 'GET',
              dataType: 'json',
              success: function (data) {
                  $('#sub_category').empty();
                  $('#sub_category').append('<option value="">Select Sub Category</option>');
                  $.each(data, function (key, value) {
                      $('#sub_category').append('<option value="' + value.id + '">' + value.subcategory_name + '</option>');
                  });
              }
          });
      } else {
          $('#sub_category').empty();
          $('#sub_category').append('<option value="">Select Sub Category</option>');
      }
  });




function updateOrderStatus(rid,cur_sts)
    {
        $('#order_row_id').val(rid);

        switch(cur_sts)
        {
            case 1:
            var valOne=2;
            var valTwo=3;
            var valThree=4;
            var valFour=5;
            $("#order_status option[value=" + valOne +"]").show();
            $("#order_status option[value=" + valTwo +"]").show();
            $("#order_status option[value=" + valThree + "]").show();
            $("#order_status option[value=" + valFour + "]").show();
            break;

            case 2:
            var valOne=2;
            var valTwo=3;
            var valThree=4;
            var valFour=5;
            $("#order_status option[value=" + valOne +"]").hide();
            $("#order_status option[value=" + valTwo +"]").show();
            $("#order_status option[value=" + valThree + "]").show();
            $("#order_status option[value=" + valFour + "]").show();
            break;

            case 3:
            var valOne=2;
            var valTwo=3;
            var valThree=4;
            var valFour=5;
            $("#order_status option[value=" + valOne +"]").hide();
            $("#order_status option[value=" + valTwo +"]").hide();
            $("#order_status option[value=" + valThree + "]").show();
            $("#order_status option[value=" + valFour + "]").show();
            break;

            case 4:
            var valOne=2;
            var valTwo=3;
            var valThree=4;
            var valFour=5;
            $("#order_status option[value=" + valOne +"]").hide();
            $("#order_status option[value=" + valTwo +"]").hide();
            $("#order_status option[value=" + valThree + "]").hide();
            $("#order_status option[value=" + valFour + "]").show();
            break;
        }
    }

function selectOrderStatus(vl)
    {
      if(vl==5)
      {
        $('#deliveredOnDiv').show();
        $('#delivered_on').prop('required',true);
      }
      else
      {
        $('#deliveredOnDiv').hide();
        $('#delivered_on').prop('required',false);
      }
    }

function userLimitCount(vl)
{
    switch(vl)
    {
        case "1":
            $('#user_limit').prop("required",true);
            $('#user_limit').prop("readonly",false);
            $('#user_limit').prop("style","background: #fff;float: right;width: 78%;");
        break;
                
        default:
            $('#user_limit').prop("required",false);
            $('#user_limit').prop("readonly",true);
            $('#user_limit').prop("style","background: #eee;float: right;width: 78%;");
        break;
    }

    
}





