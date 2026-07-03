<div id = "spinner_id" style="  visibility:hidden; margin-left:50%; ">
  <img src="public/images/flower.gif" alt="">
</div>

<script>
/*if("serviceWorker" in navigator){
    window.addEventListener("load",()=>{
        navigator.serviceWorker.register("sw.js").then(swReg=>{
            console.log("worker Registered!");
        }).catch(error=>{
            console.log("there was an error", error);
        })
    })
}
*/
</script>

<div class="modal fade .bd-example-modal-lg" data-backdrop="static" data-keyboard="false" tabindex="-1">
    
        <div class="modal-content modal-dialog modal-sm" style="width: 1px; background-color:none;margin-top:30%;">
            <div class="spinner-grow" role="status" style="background-color:none;">
                <span class="sr-only" style="background-color:none;margin-top:50%;"></span>
            </div>
        </div>
</div>

</body>
</html>