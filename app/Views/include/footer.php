<div id="pageMessages2" style="display:none;">

    <div class="alert animated flipInX alert-danger alert-dismissible"><h4><i class="fa ffa fa-exclamation-circle"></i>Oups !</h4><strong>Le panier est vide!</strong><span class="close" data-dismiss="alert"><i class="fa fa-times-circle"></i></span></div>

</div>

<div id="successMessages" style="display:none;">
    <div class="alert animated flipInX alert-success alert-dismissible" id="successMessageText">
    </div>
</div>
<div id="errorMessages" style="display:none;">
    <div class="alert animated flipInX alert-danger alert-dismissible" id="errorMessageText">
    </div>
</div>

<div class="show_chat"></div>
<!-- why this modal -->
<div class="modal fade modal1" id="whythismodal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" style="">
  	<div class="modal-dialog modal-dialog-centered">
  	    <!-- max-width: 600px;-->
    	<div class="modal-content">
      		<div class="modal-header">
      			<h5 class="modal-title text-center w-100" id="exampleModalLabel">Pourquoi la vérification du compte est requise</h5>
            		<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
          	<div class="modal-body p-4">
            	<div class="row gx-0 h-100">
                  	<div class="col-lg-12 col-12">
                        <div class="post-body">
            				<div class="d-flex mb-2 post-comment_bx">
	                            <div class="w-100">
	                              <div class="comment-text">
	                                <p class="mb-2">
	                                	1. Pour rendre votre identité visible sur ce site Web.
	                                </p>
	                                <p class="mb-2">
	                                	2. Vous ne pouvez rien publier sur le site Web
	                                </p>
	                                <p class="mb-0">
	                                	3. Vous ne pouvez être ami avec personne.
	                                </p>
	                              </div>
	                            </div>
	                        </div>
                    	</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="reportModal" class="modal fade modal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
        <div class="modal-header align-items-center">
            <h5 class="modal-title" id="modalBasicLabel">Rapport</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="card card1">
            <div class="card-body">
                <form action="<?php echo base_url(); ?>" method="post" id="form1" class="form form1">
                    <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                    <input type="hidden" id="postId" name="postId">
                    <div class="row mb-3">
                        <div class="col-md-3 col-12">
                            <label for="reason" class="form-label fs-14 mb-md-0">Raison</label>
                        </div>
                        <div class="col-md-9 col-12">
                            <textarea id="reason" class="form-control" name="reason" id="reason" style="height: 150px;" value="" required></textarea>
                            <spna id="reason-error" style="display:none"></spna>
                        </div>
                    </div>

                    <div class="text-center mt-3">
                        <input class="btn btn1 mt-2" type="button" name="submit_report" id="submit_report" value="Sauvegarder" >
                        <button class="btn btn1 btn-light mx-1 mt-2" data-bs-dismiss="modal" aria-label="Close">Annuler</button>
                    </div>
                </form>
            </div>
        </div>
      </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"> </script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $('#country').select2({
        placeholder: "Sélectionner",
        allowClear: true,
        width: '100%'
    });
</script>
<script src="https://cdn.plyr.io/3.7.8/plyr.js"></script>
<script>
  const player = new Plyr('#player1');
</script>

<script type="text/javascript">

    setTimeout(function() {
        $('#pageMessages').fadeOut('fast');
    }, 30000);
    setTimeout(function() {
        $('#pageMessages1').fadeOut('fast');
    }, 30000);

    Fancybox.bind('[data-fancybox="photos"]', {
    }); 
    
    $(document).mousemove(function(event){
      resetInteractionTimeout();
    });
    $(document).mousedown(function(event){
      resetInteractionTimeout();
    });
    $(document).keypress(function(event){
      resetInteractionTimeout();
    });
    
    function resetInteractionTimeout()
    {
        $.ajax({
            url: "<?php echo base_url(); ?>/update-login-time",
            type: "get",
            data: {keyword:'keyword'},
            cache: false,
            success: function(result)
            {
                // console.log(result);
                if(result=='loggedout')
                {
                  window.location.href= "<?php echo base_url(); ?>/logout"; 
                }
            }

        });
    }

    $(function(){
    
        $.ajax({
        type: 'get',
        url: "<?php echo base_url(); ?>/get-conference-button-detail",
        data: {
            "test": "test"
        },
        success: function(data) {
            if(data=='hide')
            {
                $('#upcoming_conference').hide();
            }
            else
            {
                $('#upcoming_conference').show();
            }
        }
    });
    
        $.ajax({
        type: 'get',
        url: "<?php echo base_url(); ?>/get-verify-status",
        data: {
            "test": "test"
        },
        success: function(data) {
            if(data=='hide')
            {
                $('#verify-reminder').hide();
            }
            else
            {
                $('#verify-reminder').show();
            }
        }
    });

        $('#notifi_content').hide();

        $('.alert-dismissible').click(function(){

        $('#pageMessages').fadeOut();

    });

        $('.open_chat').click(function(e) {
        var id = $(this).attr('id');
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        var c = $('.chat-body');
        c.scrollTop(c.prop("scrollHeight"));
        $.ajax({
              url: "<?php echo base_url(); ?>/chat-message",
              type: 'post',
              data: {id:id,[csrfName]:csrfHash},
              cache: false,
              success: function(result){
                var divLen = $('.wrapper').length;
                if(divLen == 3)
                {
                    $('.show_chat').find('div:first').remove();
                    $('.show_chat').append(result);
                    $('#add_chat').append(result);
                    $('#live_chat'+id).css('marginRight', '0px');
                }
                if($('#live_chat'+id).is(':visible'))
                {
                    $('#new_chat'+id).addClass(''+divLen);
                    $('#new_chat_ids'+id).addClass(''+divLen);
                }
                else if($('#live_chat'+id).is(':hidden'))
                {
                    $('#live_chat'+id).show();
                }
                else
                {
                    $('.show_chat').append(result);
                    $('#add_chat').append(result);
                    if(divLen == 0)
                    {
                        $('#new_chat'+id).addClass(''+divLen);
                        $('#new_chat_ids'+id).addClass(''+divLen);
                    }
                    else
                    { 
                        var mar = divLen*310;
                        $('#new_chat'+id).addClass(''+divLen);
                        $('#new_chat_ids'+id).addClass(''+divLen);
                        $('#live_chat'+id).css('marginRight', mar+'px');
                    }
                }
                var c = $('.chat-body');
                c.scrollTop(c.prop("scrollHeight"));
            },
        });
    });
        var arrow = $('.chat-head img');
        var textarea = $('.chat-text textarea');
        arrow.on('click', function(){
            var src = arrow.attr('src');
            $('.chat-body').slideToggle('fast');
        });
    });
    
    function send_verification_link()
    {
        $.ajax({
            type: 'get',
            url: "<?php echo base_url(); ?>/send-verify-mail",
            data: {
                "test": "test"
            },
            success: function(data) {
                if(data=='verified' || data=='sent')
                {
                    var result = "Un lien de vérification est envoyé à votre compte de messagerie. Vérifiez s'il vous plaît";
                    toastr.options.positionClass='toast-bottom-right';
                    toastr.success("", result);
                }
                else
                {
                    toastr.options.positionClass='toast-bottom-right';
                    toastr.error("", data);
                }
            }
        });
    }
        
    function why_this()
    {
        $('#whythismodal').modal('show');
    }
    
</script>



<script>

    $('.bar-toggle').click(function(){

        $('.sidebar').toggleClass('show');

    });



    $('.msg-toggle').click(function(){

        $('.message-box').toggleClass('show');

    });



    $('.chat-toggle').click(function(){

        $('.chat-lists').toggleClass('show');

    });

    $('#show_data').hide();

    function searchBytext(keyword) {
        if(keyword!="")
        {
            $.ajax({
                url: "<?php echo base_url(); ?>/global-search",
                type: "get",
                data: {keyword:keyword},
                cache: false,
                success: function(result)
                {
                    $('#show_data').show();
                    $('#show_data').html(result);
                    $('#searchIcon').addClass('d-none');
                    $('#closeIcon').removeClass('d-none');
                }

            });
        }
        else
        {
            $('#show_data').html('');
            $('#show_data').hide();
            $('#searchIcon').removeClass('d-none');
            $('#closeIcon').addClass('d-none');
        }
    }
    
    $('#closeIcon').on('click',function(){
        $('#srch_frnd').val('');
        $('#show_data').hide();
    });

    function read_notification(id)
    {
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
            url: "<?php echo base_url(); ?>/message-read",
            type: 'post',
            data: {id:id,[csrfName]:csrfHash},
            cache: false,
            success: function(response){
                if(response == 1)
                {
                    window.location.href= "<?php echo base_url(); ?>/home";
                }
            },
        });
    }

    function read_notification1(id)
    {

        //alert(id);

        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name

        var csrfHash = $('.txt_csrfname').val();



        $.ajax({

              url: "<?php echo base_url(); ?>/message-read",

              type: 'post',

              data: {id:id,[csrfName]:csrfHash},

              cache: false,

              success: function(response){

                //alert(response);

                if(response == 1)

                {

                    window.location.href= "<?php echo base_url(); ?>/home";

                }

              },

        });

    }

    function read_notification2(id)
    {

       

        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name

        var csrfHash = $('.txt_csrfname').val();



        $.ajax({

              url: "<?php echo base_url(); ?>/request-read",

              type: 'post',

              data: {id:id,[csrfName]:csrfHash},

              cache: false,

              success: function(response){

                

                if(response != 0)

                {

                    window.location.href= "<?php echo base_url(); ?>/"+response;

                }

              },

        });

    }

    function read_all_notification(id)
    {

        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name

        var csrfHash = $('.txt_csrfname').val();



        $.ajax({

              url: "<?php echo base_url(); ?>/read-all",

              type: 'post',

              data: {id:id,[csrfName]:csrfHash},

              cache: false,

              success: function(response){

                //alert(response);

                $('.live_msg').hide();

              },

        });

    }

    function close_dash(id)
    {

        $('#chat_body'+id).slideToggle();

    }

    function close_div(id)
    {

        var divMargin = $('#live_chat'+id).css('marginRight');

        //alert(divMargin);

        var divLen = $('.wrapper').length;

        

        if($('#live_chat'+id).is(':hidden'))

        {

            $('#live_chat'+id).show();

        }

        else

        {

            $('#remove_div'+id).remove();

        }

    }

    $('#new_chat').hide();

    function submit_text(ele) {
        if(event.key === 'Enter') 
        {
            var chat_txt = ele.value;
            var id = event.target.className;
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({
                url: "<?php echo base_url(); ?>/add-chat",
                type: 'post',
                data: {id:id,chat_txt:chat_txt,[csrfName]:csrfHash},
                cache: false,
                success: function(response){
                    var res = JSON.parse(response);
                    $('#new_chat').show();
                    $('#new_chat'+res.id).append(res.html);
                    $('#chats'+id).remove();
                    $('.chatslist').prepend(res.chat_data);
                    $('.'+id).val('');
                    var c = $('.card-body');
                    c.scrollTop(c.prop("scrollHeight"));
                },
            });
        }
    }

<?php
if(isset($page_url) && ($page_url=='chats')){
?>
setInterval(function() {
var divLen = $('.chat-box').length;
var i;
for(i=0; i<=divLen; i++)
{
    var new_chat_id = $('.new_chat_id').val();
    var new_chat_ids = $('.new_chat_id.'+i).val();
    var arr = [];
    arr.push(new_chat_ids);
    var csrfName = $('.txt_csrfname').attr('name');
    var csrfHash = $('.txt_csrfname').val();
    $.ajax({
          url: "<?php echo base_url(); ?>/show-chat",
          type: 'post',
          data: {id:new_chat_ids,[csrfName]:csrfHash},
          cache: false,
          success: function(response){
            if(response != '')
            {
                var res = JSON.parse(response);
                $('.add_chat').hide();
                $('#new_chat'+res.id).html(res.html);
                var c = $('.card-body');
                c.scrollTop(c.prop("scrollHeight"));
            }
          },
    });
}
}, 2000);
<?php } ?> 

function loadIt()
{

    $('#chat_msgs').show();

    var rece_id = "<?php echo $detail['user_id']?>";

}

setInterval(loadIt, 2000);

    $(document).ready(function() {
        $('#user_notifi').click(function(){
            var id = "<?php echo $detail['user_id']?>";
            var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({
                  url: "<?php echo base_url(); ?>/show-notification",
                  type: 'post',
                  data: {id:id,[csrfName]:csrfHash},
                  cache: false,
                  success: function(response){
                    //   console.log(response);
                    $('#frnd_req').show();
                    $('#notifi_content').html(response);
                    $('#notifi_content').toggle();
                    
                    return false;
                  },
            });
        });
        $('#body-section').click(function(){
            $('#notifi_content').hide();
        });
        $("body").on("click", ".like_clic", function(event){
            var like_id = $(this).attr('id');
            var type = $(this).attr('type');
            if(type != undefined)
            {
                var type = 'page';
            }
            var like_val = $(this).val();
            var like_coun = '#text_black'+like_val;
            var $btn = $('#'+like_id);
            var wasLiked = $btn.hasClass('text-main');
            var count = parseInt($(like_coun).text(), 10) || 0;
            if(wasLiked)
            {
                $btn.removeClass('text-main').find('i.bi').removeClass('bi-heart-fill').addClass('bi-heart');
                $(like_coun).text(Math.max(0, count - 1));
            }
            else
            {
                $btn.addClass('text-main').find('i.bi').removeClass('bi-heart').addClass('bi-heart-fill');
                $(like_coun).text(count + 1);
            }
            var csrfName = $('.txt_csrfname').attr('name');
            var csrfHash = $('.txt_csrfname').val();
            $.ajax({
                url: "<?php echo base_url(); ?>/add-like",
                type: "POST",
                data: {like_val:like_val,type:type,[csrfName]:csrfHash
                },
                cache: false,
                success: function(result){
                    var liked = String(result).trim() === '1';
                    if(liked === !wasLiked)
                    {
                        return;
                    }
                    if(liked)
                    {
                        $btn.addClass('text-main').find('i.bi').removeClass('bi-heart').addClass('bi-heart-fill');
                        $(like_coun).text(count + 1);
                    }
                    else
                    {
                        $btn.removeClass('text-main').find('i.bi').removeClass('bi-heart-fill').addClass('bi-heart');
                        $(like_coun).text(Math.max(0, count - (wasLiked ? 1 : 0)));
                    }
                },
                error: function(){
                    if(wasLiked)
                    {
                        $btn.addClass('text-main').find('i.bi').removeClass('bi-heart').addClass('bi-heart-fill');
                    }
                    else
                    {
                        $btn.removeClass('text-main').find('i.bi').removeClass('bi-heart-fill').addClass('bi-heart');
                    }
                    $(like_coun).text(count);
                }
            });
        });
    });
    function like_post(id) 
    {
        var like_coun = '#text_black'+id;
        var like_count_val = $(like_coun).text();
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
                url: "<?php echo base_url(); ?>/add-like",
                type: "POST",
                data: {like_val:id,[csrfName]:csrfHash},
                cache: false,
                success: function(result){
                    if(result == 1)
                    {
                        if(like_count_val == 0)
                        {
                            countval1 = 1;
                            $(like_coun).text(countval1);
                        }
                        else
                        {
                            countval1 = parseInt(like_count_val)+1;
                            $(like_coun).text(countval1);
                        }
                        $('#like_id'+id).addClass('text-main');
                    }
                    if(result == 0)
                    {
                        if(like_count_val == 0)
                        {}
                        else

                        {

                            countval1 = parseInt(like_count_val)-1;

                            $(like_coun).text(countval1);

                        }

                        $('#like_id'+id).removeClass('text-main');

                    }

                }

            });

    }

</script>
<script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
<script>
    const swiper3 = new Swiper('.swiper-post', {

      loop: true,



      // If we need pagination

      pagination: {

        el: '.swiper-pagination',

        clickable: true,

      },



      /*autoplay: {

        delay: 2500,

        disableOnInteraction: false,

      },*/



      // Navigation arrows

      navigation: {

        nextEl: '.swiper-button-next',

        prevEl: '.swiper-button-prev',

      },



      // And if we need scrollbar

      scrollbar: {

        el: '.swiper-scrollbar',

      },

    });



      var minVal = 1,

      maxVal = 100; // Set Max and Min values

        // Increase product quantity on cart page

        $(".increaseQty").on("click", function () {

          var $parentElm = $(this).parents(".qtySelector");

          $(this).addClass("clicked");

          setTimeout(function () {

            $(".clicked").removeClass("clicked");

          }, 100);

          var value = $parentElm.find(".qtyValue").val();

          if (value < maxVal) {

            value++;

          }

          $parentElm.find(".qtyValue").val(value);

        });

        // Decrease product quantity on cart page

        $(".decreaseQty").on("click", function () {

          var $parentElm = $(this).parents(".qtySelector");

          $(this).addClass("clicked");

          setTimeout(function () {

            $(".clicked").removeClass("clicked");

          }, 100);

          var value = $parentElm.find(".qtyValue").val();

          if (value > 1) {

            value--;

          }

          $parentElm.find(".qtyValue").val(value);

        });


    var swiper = new Swiper(".mySwiper", {

      loop: false,

      spaceBetween: 10,

      slidesPerView: 5,

      freeMode: true,

      watchSlidesProgress: true,

    });

    var swiper2 = new Swiper(".mySwiper2", {

      loop: false,

      spaceBetween: 10,

      navigation: {

        nextEl: ".swiper-button-next",

        prevEl: ".swiper-button-prev",

      },

      thumbs: {

        swiper: swiper,

      },

    });





</script>







<script type="text/javascript">

$('#pageMessages2').hide();

function cart_msg()

{

    $('#pageMessages2').show();

    setTimeout(function() {

        $('#pageMessages2').fadeOut('fast');

    }, 1000);

}    

function createAlert(title, summary, details, severity, dismissible, autoDismiss, appendToId) {

  var iconMap = {

    info: "fa fa-info-circle",

    success: "fa fa-thumbs-up",

    warning: "fa fa-exclamation-triangle",

    danger: "fa ffa fa-exclamation-circle"

  };



  var iconAdded = false;



  var alertClasses = ["alert", "animated", "flipInX"];

  alertClasses.push("alert-" + severity.toLowerCase());



  if (dismissible) {

    alertClasses.push("alert-dismissible");

  }



  var msgIcon = $("<i />", {

    "class": iconMap[severity] // you need to quote "class" since it's a reserved keyword

  });



  var msg = $("<div />", {

    "class": alertClasses.join(" ") // you need to quote "class" since it's a reserved keyword

  });



  if (title) {

    var msgTitle = $("<h4 />", {

      html: title

    }).appendTo(msg);

    

    if(!iconAdded){

      msgTitle.prepend(msgIcon);

      iconAdded = true;

    }

  }



  if (summary) {

    var msgSummary = $("<strong />", {

      html: summary

    }).appendTo(msg);

    

    if(!iconAdded){

      msgSummary.prepend(msgIcon);

      iconAdded = true;

    }

  }



  if (details) {

    var msgDetails = $("<p />", {

      html: details

    }).appendTo(msg);

    

    if(!iconAdded){

      msgDetails.prepend(msgIcon);

      iconAdded = true;

    }

  }

  



  if (dismissible) {

    var msgClose = $("<span />", {

      "class": "close", // you need to quote "class" since it's a reserved keyword

      "data-dismiss": "alert",

      html: "<i class='fa fa-times-circle'></i>"

    }).appendTo(msg);

  }

  

  $('#' + appendToId).prepend(msg);

  

  if(autoDismiss){

    setTimeout(function(){

      msg.addClass("flipOutX");

      setTimeout(function(){

        msg.remove();

      },1000);

    }, 5000);

  }

}

    $(document).ready(function()
    {
        setInterval(function() {
                var csrfName = $('.txt_csrfname').attr('name');
                var csrfHash = $('.txt_csrfname').val();
                $.ajax({
                url: '<?php echo base_url(); ?>/navdynamic',
                method: 'get',
                data: { [csrfName]: csrfHash },
                success: function(result) {
                    $('.nav-dynamic').show();
                    $('.nav-dynamic').html(result);
                }
            });
        }, 1000);

        setInterval(function() {
            $.ajax({
                url: '<?php echo base_url(); ?>/notify',
                method: 'get',
                dataType: 'json',
                success: function(result) {
                    if(result.msg!="")
                    {
                        toastr.options.duration=50000;
                        toastr.options.closeButton = false;
                        toastr.options.positionClass='toast-bottom-right';
                        var msg = result.msg;
                        if(result.type=="Comment")
                        {
                            toastr.success("",msg,{iconClass:"toast-comment toast-success"},"info");
                        }
                        else if(result.type=="Liked")
                        {
                            toastr.success("",msg,{iconClass:"toast-like toast-success"},"info");
                        }
                        else
                        {
                            toastr.success("",msg,{iconClass:"toast-success"},"success");
                        }
                    }
                }
            });
        }, 3000);
    });
    
    
$("body").on("click", ".reportPost", function(event){
    var id = $(this).val();
    var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
    var csrfHash = $('.txt_csrfname').val();
    $('#postId').val(id);
    $('#reportModal').modal('show');
});
$("body").on("click", "#submit_report", function(event){
    var reason = $('#reason').val();
    var postId = $('#postId').val();

    if(reason!="")
    {
        var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
            type: 'POST',
            url: "<?php echo base_url(); ?>/submit-report",
            data: {reason:reason,postId:postId,[csrfName]:csrfHash},
            success: function(data) {
                // console.log(data);
                $('#form1')[0].reset();
                $('#reportModal').modal('hide');
                var result = "Reported";
                toastr.options.positionClass='toast-bottom-right';
                toastr.success("",result);
            }
        });
    }
    else
    {
        $('#reason-error').text('Veuillez entrer la raison.');
        $('#reason-error').css('color','red');
        $('#reason-error').show();
    }
});
    
    function playaudiobuttonclick()
    {
        var url = 'https://itanoh.com/assets/notification.mp3';
        const audio = new Audio(url);
    }

    function joingroup(id) {
        $.ajax({
            url: "<?php echo base_url(); ?>/join-group",
            type: "GET",
            data:{group_id:id},
        }).done(function (data) {
            if(data == 1)
            {
                $('#groupuser'+id).text('Requested'); 
                $('.currentgroupuser').text('Requested');
                $('.sugg-'+id).hide();
                $('.sugge-'+id).show();
            }
        }).fail(function (jqXHR, ajaxOptions, thrownError) {
            console.log('No response');
        });
    }
    
    function friendsearch(name)
    {
        $('.pages-box').removeClass('d-flex');
        $('.pages-box').hide();
        $('[class~='+name+']').addClass('d-flex');
        if(name=="")
        {
            $('.pages-box').addClass('d-flex');
        }
    }

    function group_setting(id) {
        $('#group_setting').modal('show');
    }

    function updateGroupSetting() {
        var group_id = $('#group_id').val();
        var group_type = $('#group_type').val();
        var can_post = $('#can_post').val();
        var csrfName = $('.txt_csrfname').attr('name');
        var csrfHash = $('.txt_csrfname').val();
        $.ajax({
            url: "<?php echo base_url(); ?>/update-group-setting",
            type: "post",
            data:{group_id:group_id,group_type:group_type,can_post:can_post,[csrfName]:csrfHash},
        }).done(function (data) {
            $('#group_setting').modal('hide');
            $('#groupUpdated').show();
            setTimeout(function() {
                $('#groupUpdated').fadeOut('fast');
            }, 1000);
        }).fail(function (jqXHR, ajaxOptions, thrownError) {
            console.log('No response');
        });
    }

    function shareIcon(id) {
        $('#event_id').val(id);
        $.ajax({
            url: "<?php echo base_url(); ?>/get-event-detail",
            type: "get",
            data:{event_id:id},
        }).done(function (data) {
            $('#event-preview').html(data);
            $('#share_event').modal('show');
            
        }).fail(function (jqXHR, ajaxOptions, thrownError) {
            console.log('No response');
        });
    }

    function shareVideo(id) {
        $('#video_id').val(id);
        $.ajax({
            url: "<?php echo base_url(); ?>/get-video-detail",
            type: "get",
            data:{id:id},
        }).done(function (data) {
            $('#video-preview').html(data);
            $('#share_video').modal('show');
        }).fail(function (jqXHR, ajaxOptions, thrownError) {
            console.log('No response');
        });
    }

    function shareVideos(id) {
        var id = $('#video_id').val();
        var content = $('#post_content101').val();
        var csrfName = $('.txt_csrfname').attr('name');
        var csrfHash = $('.txt_csrfname').val();
        if(id!="")
        {
            $.ajax({
                url: "<?php echo base_url(); ?>/share-video",
                type: "get",
                data:{id:id,content:content,[csrfName]:csrfHash},
                dataType: 'json',
            }).done(function (data) {
                $('.txt_csrfname').val(data.token);
                $('#share_video').modal('hide');
                $('#form101')[0].reset();
                $('#video-preview').html('');
                if(data.status!='not')
                {
                    var result = "Successfully shared.";
                    toastr.options.positionClass='toast-bottom-right';
                    toastr.success("",result);
                }
                else
                {
                    $('#errorMessageText').text("Quelque chose s'est mal passé.");
                    $('#errorMessages').show();
                     setTimeout(function() {
                        $("#errorMessages").hide();
                    }, 2000);
                }
            }).fail(function (jqXHR, ajaxOptions, thrownError) {
               
            });
        }
        else
        {
            alert('wrong');
        }
    }

    function shareEvent() {
        var id = $('#event_id').val();
        var content = $('#post_content101').val();
        var csrfName = $('.txt_csrfname').attr('name');
        var csrfHash = $('.txt_csrfname').val();
        if(id!="")
        {
            $.ajax({
                url: "<?php echo base_url(); ?>/share-event",
                type: "get",
                data:{event_id:id,content:content,[csrfName]:csrfHash},
                dataType: 'json',
            }).done(function (data) {
                $('.txt_csrfname').val(data.token);
                $('#share_event').modal('hide');
                $('#form101')[0].reset();
                $('#event-preview').html('');
                if(data.status!='not')
                {
                    toastr.options.positionClass='toast-bottom-right';
                    toastr.success("","Successfully shared.");
                }
                else
                {
                    $('#errorMessageText').text("Quelque chose s'est mal passé.");
                    $('#errorMessages').show();
                     setTimeout(function() {
                        $("#errorMessages").hide();
                    }, 2000);
                }
            }).fail(function (jqXHR, ajaxOptions, thrownError) {
               
            });
        }
        else
        {
            alert('wrong');
        }
    }

    setInterval(function() {
        $.ajax({
            url: "<?php echo base_url(); ?>/msg-notification",
            type: 'get',
            data: {test:'test'},
            cache: false,
            success: function(response){
                if(response=='msg')
                {
                    // $('#chatAudio')[0].play();
                    $('.newmsgnptificationbar').show();
                }
                else
                {
                   $('.newmsgnptificationbar').hide(); 
                }
            },
        });
    }, 5000);
    
/*Emoji daynamic on posts*/
function emojiFunction(id)
{
    /*emoji*/
    const button1 = document.querySelector('.emoji-icon'+id);
    const picker1 = new EmojiButton({position:"auto"});
    picker1.on('emoji', emoji => {
        document.querySelector('.posts_comms'+id).value += emoji;
      });
    button1.addEventListener('click', () => {
      picker1.togglePicker(button1);
    });
    /*emoji*/
}
/*Emoji daynamic on posts*/

</script>
<script type="text/javascript">
/*emoji*/
    if ($('.emoji-button2').length > 0) {
        const button2 = document.querySelector('.emoji-button2');
        const picker2 = new EmojiButton({position:"auto"});
        picker2.on('emoji', emoji => {
            document.querySelector('#post_comment2').value += emoji;
          });
        button2.addEventListener('click', () => {
          picker2.togglePicker(button2);
        }); 
    }
/*emoji*/
</script>
<script type="text/javascript">
    var swiperStory = new Swiper('.swiperStory', {
      loop: false,
      spaceBetween: 10,
      slidesPerView: 2.4,
      spaceBetween: 12,
      
      navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
      },
      breakpoints: {
        575: {
          slidesPerView: 3.2
        },
        768: {
          slidesPerView: 4
        },
        992: {
          slidesPerView: 6
        },
        1280: {
          slidesPerView: 6
        }
      }
    });
    
    function DeletedAccount()
    {
        var result = "This account was deleted.";
        toastr.options.positionClass='toast-bottom-right';
        toastr.warning("", result);
    }
</script>


<script type="text/javascript">
    var swiperStory2;
    
    // Event listener for modal show
    var myModal = document.getElementById('storyModal');
    myModal.addEventListener('shown.bs.modal', function () {
        swiperStory2 = new Swiper('.swiperStory2', {
            loop: true,
            spaceBetween: 0,
            slidesPerView: 1,
    	    speed: 500,
            autoplay: {
                delay: 30000,
                disableOnInteraction: false
            },
            pagination: {
                el: ".swiper-pagination",
                // type: "fraction"
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            watchSlidesProgress: true,
            on: {
                slideChangeTransitionStart: function () {
                    var videos = document.querySelectorAll('.swiper-slide video');
                    videos.forEach(function(video) {
                        video.pause();
                        video.currentTime = 0;
                    });
                },
                slideChangeTransitionEnd: function () {
                    var activeSlide = this.slides[this.activeIndex];
                    var video = activeSlide.querySelector('video');
                    if (video) {
                        video.muted = false;
                        video.play();
                    }
                }
            }
        });
    });

    // Optional: Destroy Swiper when the modal is hidden
    myModal.addEventListener('hidden.bs.modal', function () {
      if (swiper) {
        swiperStory2.destroy(true, true);
      }
    });
    

</script>

<div class="col-lg-4 col-md-4 col-sm-6 col-12">

</div>

</body>

<?php
    if($page=='profile')
    {
        ?>
    <script src="<?php echo base_url();?>/assets/js/profile.js"></script>
        <?php
    }
?>

</html>