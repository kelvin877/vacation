<div class="contentWrapper marginTop">
    <?php 
    $events = $object->getAgentEvents();
    if($events !== false){
        //Image
        ?>
        <span class="larger txtNavyBlue eventName rcbold"><?php echo strtoupper($events[0]['AgentEventName']);?></span>
        <div class="event-big">
            <!-- Set default image - first one -->
            <img src="<?php echo "/images/agent_deals/banner/".$events[0]['AgentEventID'].".jpg";?>" />
        </div>
        <?php 
        if(count($events) > 1){
            ?>
             <div class="event-slider">
                <?php
                // Slider
                foreach($events as $event){
                    ?>
                    <div class="floatleft eventResult">
                        <img src="<?php echo "/images/agent_deals/banner/".$event['AgentEventID'].".jpg";?>" />
                        <span class="hidden"><?php echo $event['AgentEventName'];?></span>
                    </div>
                    <?php
                }
                ?>
            </div>
        <?php
        }
    }else{
        ?>
        <span class="larger txtNavyBlue centerTxt"><strong>WELCOME</strong> TO OUR TRAVEL AGENT PORTAL</span>
        <span class="sprites agentPortal marginTop"></span>
        <?php
    }
    ?>
</div>