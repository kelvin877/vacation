<div class="bodyWrapper">
    <?php if(!isset($_GET['success']) && !isset($_GET['error'])){
    ?>
    <div class="homepageBanner center" style="background:url(<?=PAGE_IMAGE_URL.$pageName?>.jpg) no-repeat center; background-size:cover;">
        <div id="bannerTitle">
          	<div class="rbold">CUSTOM GROUP REQUESTS</div>
        </div>
    </div>
    <?php 
    }
    ?>
    <section class="custom-group-request" <?php if(isset($_GET['success'])) echo 'id="success-bg"'; else if(isset($_GET['error'])) echo 'id="error-bg"' ; ?>>
        <?php 
        if(isset($_GET['success'])){
        ?>
        <div class="contentWrapper msg">
            <div class="center">
                <h1>THANK YOU FOR CONTACTING US</h1>
                <p>Your request has been sent, Thank you!</p>
            </div>
        </div>
        <?php
        }else if(isset($_GET['error'])){
        ?>
        <div class="contentWrapper msg">
            <div class="center">
                <h1>FAIL</h1>
                <p>Your request failed to send, please try again!</p>
            </div>
        </div>
        <?php
        }else{       
        ?>
        <div class="contentWrapper custom-group-request">
            <div class="content">
                <form id="customrequestform" action="./custom-group-requests" method="post">
                    <?php
                        $input = array(
                            "Region" => ["form[region]", "Select Region", "region", 0],
                            "Destination" => ["form[destination]", "Select Region First", "destination", 0],
                            "Contact Name" => ["form[name]", "", "name", 1],
                            "Group Size" => ["form[groupsize]", "", "groupsize", 1],
                            "Dates" => ["form[dates]", "", "dates", 1],
                            "Requested Itinerary" => ["form[itinerary]", "", "itinerary", 1],
                            "Special Requests / Comments" => ["form[specialrequest]", "", "specialrequest", 0],
                            "Phone Number" => ["form[phone]", "", "phone", 1],
                            "Address" => ["form[address]", "", "address", 0],
                            "Email Address" => ["form[email]", "", "email", 1],
                            "Organisation Name" => ["form[organisation]", "", "organisation", 0],
                            "Security code" => ["", "", "code", 0],
                            "Security" => ["captchacode","", "codeinput"]
                        );

                        foreach($input as $key => $item){
                            ?>
                            <div class="row">
                                <div class="col"><label>
                                    <?php 
                                    if($key !== "Security code") echo $key . ":"; 
                                    if($item[3] == 1){
                                        echo "<span class='required error'> * </span>";
                                    }
                                ?></label></div>
                                <div class="col">
                                <?php 
                                if($key == "Region" || $key == "Destination"){
                                    ?>
                                    <div class="selected">
                                    <select name="<?php echo $item[0]; ?>" id=<?php echo $item[2]; ?>>
                                        <option value=""><?php echo $item[1]; ?></option>
                                        <!-- Option list comes here -->
                                        <?php
                                        if($key == "Region"){
                                            foreach($regionList as $rvalue){
                                            ?>
                                                <option value="<?php echo $rvalue['RegionID']; ?>"><?php echo $rvalue['RegionName']; ?></option>
                                            <?php
                                            }
                                        }else if($key == "Destination"){
                                            foreach($destinationList as $dvalue){
                                            ?>
                                                <option value="<?php echo $dvalue['DestinationName']; ?>"><?php echo $dvalue['DestinationName']; ?></option>
                                            <?php
                                            }
                                        }
                                        ?>
                                    </select>
                                    </div>
                                    <?php
                                }else if($key == "Security code"){      //security code
                                    ?>
                                    <img  id="captcha-img" src="<?php echo IMAGE_URL; ?>CaptchaSecurityImages.php" alt="Captcha" />
                                    <?php
                                }else if($key == "Dates"){
                                    echo "<input type='date' name='$item[0]' id='$item[2]'/>"; 
                                }else{
                                    //text input
                                    echo "<input type='text' name='$item[0]' id='$item[2]'/>"; 
                                }
                                
                                ?>
                                </div>
                            </div>
                            <?php
                        }
                    ?>
                    <div class="row">
                        <div class="col"></div>
                        <div class="col">
                            <!-- Submit button -->
                            <a class="button buttonArrow backgroundNavyBlue txtWhite insurance-btn rmedium">
                                <input type="submit" value="SUBMIT" />
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <?php
        }
        ?>
        <!-- <a  href="#popuptest" rel="modal:open">POP UP</a>
        <div id="popuptest" class="modal">
            hihihihi
        </div> -->
    </section>
</div>

<script type="text/javascript">
    var destinationLists = <?php echo json_encode($destinationList); ?>
    
    function populateDestination(s,e) {
      $(e).children().remove();
      $('<option/>', { value : '' }).text("Choose a Destination").appendTo(e);
      var list = JSON.parse(JSON.stringify(destinationLists));
      for(var idx=0; idx<list.length; idx++){
          var temp = list[idx].RegionIDs.split(',');
          if(temp.length > 1){
            //check for more
          }
          while(temp[temp.length-1]){
              var current = temp.pop();
              if(current == s){
                  $(e).append('<option value="'+list[idx].DestinationName+'">'+list[idx].DestinationName+'</option>');
              }
          }
      }
      return false;
    }

    //Event handler
    $('#region').change(function () {
        s = $('#region').val();
        populateDestination(s,'#destination');
    });

</script>   