<div class="contentWrapper resourceWrapper">
    <span class="larger txtNavyBlue titlePadding rcbold">BRAND RESOURCES</span>
    <p class="contentTxtSize txtNavyBlue">
        Anderson Vacations Corporate Logos and a selection of our popular flyers and flat sheets are available for download.
        <br />
        If you require other brand sources please email: <a href="mailto:marketing@andersonvacations.ca"><strong>marketing@andersonvacations.ca</strong></a>
    </p>
</div>
<div class="contentWrapper">
    <span class="larger txtNavyBlue rcbold">TRAINING RESOURCES</span>
    <br /><br />
    <?php 
    /* $trainingResource = array(
        0 => array(
            'title' => 'Atlantic Canada Training Course',
            'url' => 'https://www.onlinetraveltraining.com/free-courses/providers/atlanticcanadausa/home'
        )
    ); */

    foreach($trainingResource as $tvalue){?>
    <div class="webinar-item"><?=$tvalue['Title']?>, <a href="<?=$tvalue['URL']?>" target="_blank" rel="nofollow" title="<?=$tvalue['Title']?>" class="trainingResourceLink" data-id="<?=$tvalue['TrainingID']?>">view the resource here »</a></div>
    <?php } ?>
</div>
<div class="contentWrapper resourceWrapper promotionMaterials">
    <span class="larger txtNavyBlue titlePadding thicker rcbold">FLYERS & PROMOTIONAL MATERIALS</span>
    <div class="desc contentTxtSize txtNavyBlue" style="margin-bottom: 30px">
        All flatsheets and flyers are in $CAD pricing unless otherwise stated, 
        please contact your Business Development Contact or one of our reservations team to have the resource provided in $USD
    </div>
    <?php
    $countries  =   $object->getFlyerRegions();
    $ind = 0;
    foreach($countries as $key => $country){
        $countryName = str_replace(" ", "-", $country);
        // $countryName = str_replace("&", "_", $countryName);
        ?>
        <div class="countryList row">
            <div class="col">
                <span class="txtNavyBlue thicker bigger countryName">
                    <?php 
                        $countryTitle = str_replace('&', ' & ', $country);
                        echo strtoupper($countryTitle); 
                    ?>
                </span>
                <!-- Image here -->
                <div class="flyer-wrapper" >
                    <span class="thumbnail <?php echo $countryName; ?>"></span>
                </div>
            </div>
            <div class="col flyerList">
                <p class="desc contentTxtSize txtNavyBlue">List of <?php echo $country; ?> Flyers. Click to download</p>
                <div class="row">
                <?php
                    $flyerLists = $object->getFlyerList($key);
                    $idx = 1;
                    foreach($flyerLists as $item){
                        if($idx <= 15){
                            if($idx == 1){ ?> <div class="col half"> <?php } ?>
                            <a href="<?php echo 'images/resource/pdf/'.$item['PdfUrl']; ?>" target="_blank" class="flyerLink <?php echo 'images/resource/thumbnail/'.str_replace(' ','%20',$item['ThumbnailUrl']); ?>" data-id="<?=$item['MaterialID']?>"><span class="list" id="<?php echo $countryName; ?>"><?php echo stripslashes($item['MaterialTitle']); ?></span></a>
                            <?php
                        }else if($idx > 15){
                            if($idx == 16){
                            ?></div><div class="col half"><?php } ?>
                                <a href="<?php echo 'images/resource/pdf/'.$item['PdfUrl']; ?>" target="_blank" class="flyerLink <?php echo 'images/resource/thumbnail/'.$item['ThumbnailUrl']; ?>" data-id="<?=$item['MaterialID']?>"><span class="list" id="<?php echo $countryName; ?>"><?php echo stripslashes($item['MaterialTitle']); ?></span></a>
                            <?php
                        }
                        $idx++;
                    }
                    ?>
                    </div>
                </div>
            </div>
        </div>
        <hr />
        <?php
        $ind++;
    }
    ?>
</div>
<div class="contentWrapper resourceWrapper brochures">
    <span class="larger txtNavyBlue titlePadding thicker rcbold">ANDERSON VACATION BROCHURE</span>
    <div class="row">
    <?php

        // $brochure = array(
        //     array("Canada & Alaska <br />Destination Planner", "2019-2020", "canada.jpg", "https://view.joomag.com/canada-usa-destination-planner-2018-19-canada-destination-planner/0952753001542137740"),
        //     array("Downunder <br />Destination Planner", "2019-2020", "australia.jpg", "https://view.joomag.com/australia-new-zealand-and-the-south-pacific-islands-2019-2021-destination-planner-2019-2020/0194849001560188074"),
        //     array("Grand Pacific Tours", "2019-2020", "newzealandand.jpg", "https://view.joomag.com/grand-pacific-tours-travel-brochure-grand-pacific-tours-2019-2020/0937188001554493501?short"),
        //     array("AAT Kings", "2019-2020", "aus_new.jpg", "https://view.joomag.com/aat-kings-escorted-2019-2020/M0599946001541627528")
        // );

        $brochure = array(
            array("Canada & Alaska <br />Destination Planner", "2023", "canada_2023.jpg", "https://issuu.com/andersonvacationscanada/docs/canada-2023", PDF_URL . 'CanadaDestinationPlanner-2023.pdf'),
            array("Downunder <br />Destination Planner", "2023", "australia_2023.jpg", "https://issuu.com/andersonvacationscanada/docs/av_downunder_2023", PDF_URL . 'AV Downunder 2023.pdf'),
            // array("Grand Pacific Tours", "2020-2021", "newzealandand.jpg", "https://view.joomag.com/grand-pacific-tours-travel-brochure-grand-pacific-tours-2020-2021/0971300001590427821?short"),
            // array("AAT Kings", "2020-2021", "aus_new.jpg", "https://view.joomag.com/aat-kings-escorted-2019-2020/M0599946001541627528")
        );

        foreach($brochure as $bvalue){
            ?>
                <div class="col quarter">
                    <img src="<?php echo "./images/brochure/".$bvalue[2]; ?>" alt="brochure" />
                    <div class="brochure-desc">
                        <p class="thicker small"><?php echo $bvalue[0]; ?></p>
                        <p class="thicker small"><?php echo $bvalue[1]; ?></p>
                    </div>
                    <a href="<? echo $bvalue[3]; ?>" target="_blank" id="brochures" onclick="copyBrochureLink('<?=$bvalue[3]?>')">
                        <div class="btn small btnBackgroundColor">VIEW AND COPY LINK</div>
                    </a>
                    <br />
                    <a href="<?=$bvalue[4]?>" download>
                        <div class="btn small btnBackgroundColor"><span class="sprites download"></span> DOWNLOAD PDF</div>
                    </a>
                </div>
            <?php
        }
    ?>
    </div>
</div>
<div class="contentWrapper resourceWrapper andersonLogo">
    <span class="larger txtNavyBlue titlePadding thicker rcbold">ANDERSON VACATION LOGO</span>
    <span></span>
    <a href="/images/logo_anderson.png" target="_blank"><div class="btn btnBackgroundColor"><span class="sprites download"></span>DOWNLOAD LOGO</div></a>
    <div class="logo-bg row">
        <div class="col half">
            <p>ANDERSON PRIMARY LOGO</p>
            <div class="primarylogo-wrapper">
                <span class="sprites primarylogo"></span>
            </div>
        </div>
        <div class="col half">
            <p>ANDERSON BRAND COLOUR</p>
            <div class="brandcolour-wrapper">
                <span class="brandcolour">
                    HEX: #00456A <br />
                    RGB: 0 69 106
                </span>
            </div>
        </div>
    </div>
</div>
<script>
    function copyBrochureLink(link){
        let textarea    =   document.createElement("textarea")
        textarea.textContent    =   link;
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand("copy");
        document.body.removeChild(textarea);
    }
</script>