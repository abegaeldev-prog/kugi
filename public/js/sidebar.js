
  $(document).ready(function() {
    $("#logoContainer-open").show();
    $("#logoContainer-close").hide();
    tab = $('#tab_id').val();
    console.log(tab);
    if(tab ==="dashboard_id"){
      removeAllClass(); 
      $('#dashboard_id').addClass("present");
    }else{
      $('body').css("background-image", "url('white.png')");
      removeAllClass();
      $('#'+tab).addClass("present");
      $('body').css("background-image", "url('white.png')");
    }

    if(tab == "home"){
      
      console.log("home");
    }
    

      $(document).on('click','#toolBar',function(){
       
        //console.log("toollbar");
          status = $('#toolBarStatus_id').val();
          width = $('.sidebar').width();
          //console.log(width);

          if(width == "225"){
            sideBarClose();
          
            $('#toolBarStatus_id').val("close");
          }else{
            sideBarOpen();
           
            $('#toolBarStatus_id').val("open");
          }
          
      
      });

      function sideBarClose() {
          $("#logoContainer-open").hide();
          $("#logoContainer-close").show();
          $("#dashboard_menu").hide();
          $("#services_menu").hide();
          $("#presentation_menu").hide();
          $("#message_menu").hide();
          $("#songs_menu").hide();
          $("#scripture_menu").hide();
          $("#out_menu").hide();
          $("#logoContainer").css({'border-color':'#fd7e14'});
          // $("#toolBarContainer").css({'margin-left':'45px'});
          $("#toolBarContainer").css({'margin-left':'0px'});
          // $(".sidebar").css({'width':'50px'});
          $(".sidebar").css({'width':'0px'});
          $(".sidebar").hide();
          // $("#dashboardTable_id").css({'margin-left':'70px'});
          $("#dashboardTable_id").css({'margin-left':'20px'});
          
          
      }

      function sideBarOpen() {
          $("#logoContainer-open").show();
          $("#logoContainer-close").hide();
          $("#dashboard_menu").show();
          $("#services_menu").show();
          $("#message_menu").show();
          $("#songs_menu").show();
          $("#presentation_menu").show();
          $("#scripture_menu").show();
          $("#out_menu").show();
          $("#logoContainer").css({'border-color':'whitesmoke'});
          $("#toolBarContainer").css({'margin-left':'195px'});     
          $(".sidebar").show();
          $(".sidebar").css({'width':'225'});
          $("#dashboardTable_id").css({'margin-left':'240px'});
          
      }

      function removeAllClass(){
        $("#dashboard_id").removeClass("present");
        $("#services_id").removeClass("present");
        $("#message_id").removeClass("present");
        $("#songs_id").removeClass("present");
        $("#presentation_id").removeClass("present");
        $("#scripture_id").removeClass("present");
        
      }

});
