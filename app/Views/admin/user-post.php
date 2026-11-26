<?php include 'include/header.php';?>
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-account"></i>
                </span> All User 
              </h3>
            </div>

            <div class="row gx-4">
              <div class="col-md-12 grid-margin stretch-card">
                <div class="">
                  <input type="hidden" name="user_id" id="user_id" value="<?php echo $id; ?>">
                  <div class="">
                    <div class="clearfix">
                    </div>
                    <div class="row">
                      <div class="col-lg-12 col-12">
                        <div class="row" id="postDiv">
                          <div id="show_post"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

            </div>

          </div>

        <div id="reasonModal" class="modal fade modal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
              <div class="modal-content">
                <div class="modal-header align-items-center">
                    <h5 class="modal-title" id="modalBasicLabel">Write Delete Reason</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="get" id="reasonForm" class="form form1">
                        <input type="hidden" name="delete_id" id="delete_id" >
                        <div class="mb-3">
                            <div class="position-relative">
                                <textarea class="form-control" name="reason" id="reason" placeholder="Please write reason..." style="height: 100px;"></textarea>
                                <br>
                                <span id="reason-error" class="error" style="display: none;">Please write a reason.</span>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <div class="text-center mt-3">
                        <a class="btn btn1 mt-2" href="javascript:void(0);" onclick="Delete();">Delete</a>
                    </div>
                </div>
              </div>
            </div>
        </div>

<script type="text/javascript">
    
    var SITEURL = "<?php echo base_url(); ?>/admin";
    var page = 0;
    // var page = 1;
    var isDataLoading = true;
    var isLoading = false;
    load_more(page);
    $(window).scroll(function () {
      if ($(window).scrollTop() + $(window).height() >= $(document).height() - 500) {
          if (isLoading == false) {
              isLoading = true;
              if(page==0){ page++; }
              // alert(page);  
              if (isDataLoading) {
                  load_more(page);
                  page++;
              }
          }
      }
    });
    function load_more(page) {
      var user_id = $('#user_id').val();
        $.ajax({
            url: SITEURL+"/load_more_post",
            type: "GET",
            data:{page:page,id:user_id},
            dataType: "html",
        }).done(function (data) {
            isLoading = false;
            if (data.length == 0) {
                isDataLoading = false;
                $('#loader').hide();
                return;
            }
            $('#loader').hide();
            $('#postDiv').append(data).show('slow');

            const swiper = new Swiper('.swiper-post', {
                loop: true,
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
            });
        }).fail(function (jqXHR, ajaxOptions, thrownError) {
            console.log('No response');
        });
    }

    function delete_post(id)
    {
        $('#delete_id').val(id);
        $('#reasonModal').modal('show');
    }
    function Delete() {
        var post_id = $('#delete_id').val();
        var reason = $('#reason').val();
        if(reason!="")
        {
          $('#reason-error').hide();
            $.ajax({
                url: SITEURL+"/delete-post",
                type: "get",
                data:{post_id:post_id,reason:reason},
            }).done(function (data) {
               $('#div'+post_id).hide();
               $('#reasonForm')[0].reset();
               $('#reasonModal').modal('hide');
               swal({
                title: 'Post Deleted!',
                icon: 'success'
              });
            }).fail(function (jqXHR, ajaxOptions, thrownError) {
                console.log('No response');
                swal({
                title: 'Something went wrong!',
                icon: 'error'
              });
            });
        }
        else
        {
          $('#reason-error').show();
        }
    }
    $("body").on("click", ".showCommBox", function(event){
      var showCommBoxId = $(this).attr('id');
      var id = parseInt(showCommBoxId.replace("showCommBox", ""), 10);
      var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
      var csrfHash = $('.txt_csrfname').val();
      $.ajax({
          url: "<?php echo base_url(); ?>/admin/comment_from_ajax",
          type: 'get',
          data: {id:id,[csrfName]:csrfHash},
          cache: false,
          success: function(result){
              $('#show_comm_box'+id).html(result);
              $('#commentModal'+id).addClass('show');
              jQuery('#commentModal'+id).modal('show');
                  
          },
      });
  });
  </script>
<?php include 'include/footer.php';?>

<script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>

</body>
</html>