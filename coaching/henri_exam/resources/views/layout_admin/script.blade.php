
  {{-- <script data-cfasync="false"
    src="{{url('/')}}/assets_new/qradmin/js/email/email-decode.min.js"></script> --}}
  <script src="{{url('/')}}/assets_new/qradmin/js/vendor/jquery-1.12.4.min.js"></script>

  <script src="{{url('/')}}/assets_new/qradmin/js/bootstrap.min.js"></script>

  <script src="{{url('/')}}/assets_new/qradmin/js/wow.min.js"></script>

  <script src="{{url('/')}}/assets_new/qradmin/js/jquery-price-slider.js"></script>

  <script src="{{url('/')}}/assets_new/qradmin/js/jquery.meanmenu.js"></script>

  <script src="{{url('/')}}/assets_new/qradmin/js/owl.carousel.min.js"></script>

  <script src="{{url('/')}}/assets_new/qradmin/js/jquery.sticky.js"></script>

  <script src="{{url('/')}}/assets_new/qradmin/js/jquery.scrollUp.min.js"></script>

  <script src="{{url('/')}}/assets_new/qradmin/js/scrollbar/jquery.mCustomScrollbar.concat.min.js"></script>
  <script src="{{url('/')}}/assets_new/qradmin/js/scrollbar/mCustomScrollbar-active.js"></script>

  <script src="{{url('/')}}/assets_new/qradmin/js/metisMenu/metisMenu.min.js"></script>
  <script src="{{url('/')}}/assets_new/qradmin/js/metisMenu/metisMenu-active.js"></script>

  <script src="{{url('/')}}/assets_new/qradmin/js/data-table/bootstrap-table.js"></script>
  <script src="{{url('/')}}/assets_new/qradmin/js/data-table/tableExport.js"></script>
  <script src="{{url('/')}}/assets_new/qradmin/js/data-table/data-table-active.js"></script>
  <script src="{{url('/')}}/assets_new/qradmin/js/data-table/bootstrap-table-editable.js"></script>
  <script src="{{url('/')}}/assets_new/qradmin/js/data-table/bootstrap-editable.js"></script>
  <script src="{{url('/')}}/assets_new/qradmin/js/data-table/bootstrap-table-resizable.js"></script>
  <script src="{{url('/')}}/assets_new/qradmin/js/data-table/colResizable-1.5.source.js"></script>
  <script src="{{url('/')}}/assets_new/qradmin/js/data-table/bootstrap-table-export.js"></script>

  <script src="{{url('/')}}/assets_new/qradmin/js/editable/jquery.mockjax.js"></script>
  <script src="{{url('/')}}/assets_new/qradmin/js/editable/mock-active.js"></script>
  <script src="{{url('/')}}/assets_new/qradmin/js/editable/select2.js"></script>
  <script src="{{url('/')}}/assets_new/qradmin/js/editable/moment.min.js"></script>
  <script src="{{url('/')}}/assets_new/qradmin/js/editable/bootstrap-datetimepicker.js"></script>
  <script src="{{url('/')}}/assets_new/qradmin/js/editable/bootstrap-editable.js"></script>
  <script src="{{url('/')}}/assets_new/qradmin/js/editable/xediable-active.js"></script>

  {{-- <script src="{{url('/')}}/assets_new/qradmin/js/chart/jquery.peity.min.js"></script>
  <script src="{{url('/')}}/assets_new/qradmin/js/peity/peity-active.js"></script> --}}

  <script src="{{url('/')}}/assets_new/qradmin/js/tab.js"></script>

  <script src="{{url('/')}}/assets_new/qradmin/js/plugins.js"></script>

  <script src="{{url('/')}}/assets_new/qradmin/js/main.js"></script>

  <!-- <script src="{{url('/')}}/assets_new/qradmin/js/tawk-chat.js"></script> -->

  
  <script type="text/JavaScript" src="https://cdnjs.cloudflare.com/ajax/libs/jQuery.print/1.6.0/jQuery.print.js"></script>
  
  <script>
      $(document).ready(function(){
    
        $(".{{$title??'ddd'}}").addClass("active"); 
        
        $(".{{$title??'ddd'}} .has-arrow").addClass("a-active");
        $(".{{$title??'ddd'}} .has-arrow").attr("aria-expanded","true");
        $(".{{$title??'ddd'}} .submenu-angle").attr("aria-expanded","true");
        
        $(".{{$title??'ddd'}} .submenu-angle").addClass("in");
        $(".{{$title??'ddd'}} .icon-wrap").addClass("span-active");
        $(".{{$title1??'ddd'}}").addClass("span1-active");
    });
  </script>
  @if (Session::has('info'))
    <script>
         toastr.error("{{ Session::get('info')}}");
    </script>
  @endif
  