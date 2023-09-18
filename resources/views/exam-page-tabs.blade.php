<script>
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token" ]').attr('content')
    }
  });
  $(document).ready(function () {
    $(document).on('click', '.pagination a', function (event) {
      event.preventDefault();
      var page = $(this).attr('href').split('page=')[1];
      getData(page);
    });

    $('#dataForm').on('submit', function (event) {
      event.preventDefault();
      $(".errSpan").text('');
      $.ajax({
        url: "{{ aurl($page_route.'/store-ajax/') }}",
        method: "POST",
        data: new FormData(this),
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
          //alert(data);
          if ($.isEmptyObject(data.error)) {
            //alert(data.success);
            if(data.hasOwnProperty('success')){
              var h = 'Success';
            var msg = data.success;
            var type = 'success';
            getData();
            getTabs();
          } else {
            var h = 'Failed';
            var msg = data.failed;
            var type = 'danger';
          }
          $('#dataForm')[0].reset();
          CKEDITOR.instances.description.setData('');
          CKEDITOR.instances.description2.setData('');
        } else {
          //alert(data.error);
          printErrorMsg(data.error);
          var h='Failed';
          var msg='Some error occured.';
          var type = 'danger';
        }
        showToastr(h, msg, type);
        }
      });
    });
  });

  function printErrorMsg(msg) {
    $.each(msg,function (key, value) {
      $("#" + key + "-err").text(value);
    });
  }

  getData();

  function getData(page) {
    if (page) {
      page = page;
    } else {
      var page = '{{ $page_no }}';
    }
    var exam_id = '{{ $exam->id }}';
    //alert(page+exam_id);
    return new Promise(function (resolve, reject) {
      $.ajax({
        url: "{{ aurl($page_route.'/get-data') }}",
        method: "GET",
        data: {
          page: page,
          exam_id: exam_id,
        },
        success: function (data) {
          $("#trdata").html(data);
        }
      });
    });
  }

  function DeleteAjax(id) {
    //alert(id);
    var cd = confirm("Are you sure ?");
    if (cd == true) {
      $.ajax({
        url: "{{ url('admin/'.$page_route.'/delete') }}" + "/" + id,
        success: function (data) {
          if (data == '1') {
            getData();
            getTabs();
            var h = 'Success';
            var msg = 'Record deleted successfully';
            var type = 'success';
            //$('#row' + id).remove();
            $('#toastMsg').text(msg);
            $('#liveToast').show();
            showToastr(h, msg, type);
          }
        }
      });
    }
  }

  function changeStatus(id, col, val) {
    //alert(id);
    var tbl = 'exam_tabs';
    $.ajax({
      url: "{{ url('common/update-field') }}",
      method: "GET",
      data: {
        id: id,
        tbl: tbl,
        col: col,
        val: val
      },
      success: function (data) {
        if (data == '1') {
          //alert('status changed of ' + id + ' to ' + val);
          if (val == '1') {
            $('#a' + col + id).toggle();
            $('#i' + col + id).toggle();
          }
          if (val == '0') {
            $('#a' + col + id).toggle();
            $('#i' + col + id).toggle();
          }
        }
      }
    });
  }

  $(function () {
    var $description = CKEDITOR.replace('description');
    $description.on('change', function () {
      $description.updateElement();
    });

    var $description2 = CKEDITOR.replace('description2');
    $description2.on('change', function () {
      $description2.updateElement();
    });
  });

  function getTabs() {
    var exam_id = '{{ $exam->id }}';
    //alert(exam_id);
    return new Promise(function (resolve, reject) {
      setTimeout(() => {
        $.ajax({
          url: "{{ aurl($page_route.'/get-tabs') }}",
          method: "GET",
          data: {
            exam_id: exam_id,
          },
          success: function (data) {
            //alert(data);
            $("#parent_id").html(data);
          }
        }).fail(err => {
          // $("#migrateBtn").attr('class','btn btn-danger');
          // $("#migrateBtn").text('Migration Failed');
        });
      });
    });
  }
</script>