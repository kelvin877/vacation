<?php
//connecting team with team id
$staff = array(
    "EXECUTIVE TEAM" => 1,
    "SALES AND MARKETING TEAM" => 2,
    "MANAGEMENT TEAM" => 3,
    "OPERATIONS TEAM" => 4,
    // "TOUR DIRECTORS & DRIVER GUIDES" => 5
);
?>
<div class="team-page">
    <div class="row section">
    <?php
        $idx = 0;
        foreach($staff as $key => $svalue){
            ?>
            <div class="col staff <?php if($idx == $value) echo 'selected'; ?>" id="<?php echo 'index-'.$svalue; ?>">
                <?php echo $key; ?>
            </div>
            <?php
            $idx++;
        }
    ?>
    </div>
    <div class="row staff">
    <!-- List of Staff -->
    <?php
        $staffList = $object->getStaff();
		
        foreach($staffList as $svalue){
            ?>
            <div <?php if($svalue['Team']!== "Executive Team") echo "class='col card hidden index-".$svalue['TeamID']."'"; else echo "class='col card index-".$svalue['TeamID']."'"; ?>>
                <div class="row">
                    <span class="col" <?php if($svalue['ImageUrl']) {echo 'id="pic"'; } else{ echo 'id="pic_empty"';} ?>>
                        <?php if($svalue['ImageUrl']){
                            ?>
                            <img src="<?php echo 'images/'.$svalue['ImageUrl']; ?>" />
                            <?php
                        }?>
                    </span>
                    <div class="col">
                        <div class="staff-title">
                            <h1 class="rregular"><?php echo $svalue['Name']; ?></h1>
                            <p><?php echo $svalue['Position']; ?></p>
                        </div>
                        <div class="staff-desc">
                            <?php if(!empty($svalue['Email'])) { ?><p><span class="sprites email"></span><?php echo $svalue['Email']; ?></p><?php } ?>
                            <?php if(!empty($svalue['Phone'])) { ?><p><span class="sprites phone"></span><?php echo $svalue['Phone']; ?></p><?php } ?>
                        </div>
                    </div>
                </div>
                <p id="content" class=" contentTxtSize contentTxtInfoColor">
                    <?php echo $svalue['Content']; ?>
                </p>
                <div id="modal" class="readmore">Read More > </div>
            </div>
            <?php
        }
    ?>
    </div>
</div>
<div id="modal-popup" class="popup-window">
    <div class="modal-content">
        <span class="close-modal sprites"></span>
        <p></p>
    </div>
</div>