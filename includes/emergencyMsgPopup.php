<?php

//Emergency Message popup
if(isset($webStatus) && $webStatus['Country']['PopupActive'] == 'Y'){
    ?><div id="display-emergency-popup" class="emergency-popup-content"></div><?php
} ?>

<div class="modal" id="emergency-msg-popup">
    <div class="content center"><br /><?=nl2br($webStatus['Country']['PopupMsg'])?></div>
</div>