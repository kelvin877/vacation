<div class="contentWrapper resourceWrapper">
    <span class="larger txtNavyBlue titlePadding rcbold">VIDEO INSPIRATION</span>
    <p class="contentTxtSize txtNavyBlue">
    A selection of inspirational videos from destinations that we visit – check back as we add more videos. 
    All videos are from the official Tourism Destination youtube channels.
    </p>
    <div class="region-menu">
        <?php 
            //Region
            $idx = 0;
            foreach($agentVideos as $rkey => $rvalue){ ?>
            <?php if($idx !== 0) echo "&nbsp | &nbsp"; ?><span><a class="menu-item" href=<?="#".strToCamelCase($rkey)?>><?=strtoupper($rkey)?></a></span>
        <?php  $idx++; } ?>
    </div>
</div>
<div class="contentWrapper resourceWrapper">
    <?php
    foreach($agentVideos as $rkey => $rvalue){ ?>
        <span class="larger txtNavyBlue titlePadding thicker" id=<?=strToCamelCase($rkey)?>><?=strtoupper($rkey)?></span>
        <div>
            <!-- Get destination -->
            <?php foreach($rvalue as $eachDestinationKey => $eachDestinationValue){ ?>
                    <?php if($eachDestinationKey !== $rkey) echo '<span class="txtNavyBlue thicker bigger countryName">' . $eachDestinationKey . '</span>'; ?>
                    <div class="video-box-wrapper lightgallery">
                    <?php foreach($eachDestinationValue as $eachVideo){ ?>
                        <?php 
                            //Get thumbnail image from youtube
                            /* $videoUrl   =   explode('?v=', $eachVideo['VideoUrl']);
                            $videoUrl   =   $videoUrl[1];
                            $videoUrl   =   explode('&', $videoUrl);
                            $videoUrl   =   $videoUrl[0]; */
                            if (strpos($eachVideo['VideoUrl'], '?v=') !== false) {
                                $videoUrl   =   explode('?v=', $eachVideo['VideoUrl']);
                                $videoUrl   =   $videoUrl[1];
                                $videoUrl   =   explode('&', $videoUrl);
                                $videoUrl   =   $videoUrl[0];
                            }
                            else {
                                $videoUrl   =   explode('/', $eachVideo['VideoUrl']);
                                $videoUrl   =   $videoUrl[3];
                            }
                        ?>
                        <!-- Each video -->
                        <div class="left video-box video videoLink" data-src="<?=$eachVideo['VideoUrl']?>" data-id="<?=$eachVideo['AgentVideoID']?>">
                            <a href="">
                                <div class="each-video" <?php if(isset($videoUrl)) echo "style='background-image:url(https://img.youtube.com/vi/".$videoUrl."/0.jpg)'"; ?>></div>
                            </a>
                            <span class="contentTxtInfoColor"><?=$eachVideo['VideoName']?></span>
                        </div>
                    <?php } ?>
                </div>
            <?php }?>
        </div>
    <?php } ?>
</div>
<?php
    // String to CamelCase
    function strToCamelCase($string){
        $item = str_replace(' ', '', ucwords(str_replace('-', ' ', $string)));
        return $item;
    }
?>
<script>
    //Scroll down menu
    $('.menu-item').on('click', function(e){
        e.preventDefault();
        $("html, body").animate({ scrollTop: $($(this).attr("href")).offset().top - 100}, 500);
    });

    //Show video with lightgallery
    $('.lightgallery').lightGallery();
</script>