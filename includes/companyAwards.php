<?php 
    $years = array(
        2007, 2008, 2009, 2010, 2011, 2012, 2013, 2014, 2015, 2016, 2017, 2018
    );
    $images = array(
        2007 => array("aw2007img1.jpg", "aw2007img2.jpg", "aw2007img3.jpg", "aw2007img4.jpg", "aw2007img5.jpg", "aw2007img6.jpg"),
        2008 => array("aw2008img1.jpg"),
        2009 => array("aw2009img1.jpg", "aw2009img2.jpg", "aw2009img3.jpg", "aw2009img4.jpg", "aw2009img5.jpg", "aw2009img6.jpg"),
        2010 => array("aw2010img1.jpg", "aw2010img2.jpg", "aw2010img3.jpg", "aw2010img4.jpg", "aw2010img5.jpg", "aw2010img6.jpg", "aw2010img7.jpg", "aw2010img8.jpg", "aw2010img9.jpg", "aw2010img10.jpg"),
        2011 => array("aw2011img1.jpg", "aw2011img2.jpg", "aw2011img3.jpg", "aw2011img4.jpg"),
        2012 => array("aw2012img1.jpg", "aw2012img2.jpg", "aw2012img3.jpg", "aw2012img4.jpg", "aw2012img5.jpg", "aw2012img6.jpg", "aw2012img7.jpg", "aw2012img8.jpg", "aw2012img9.jpg"),
        2013 => array("aw2013img1.jpg", "aw2013img2.jpg", "aw2013img3.jpg", "aw2013img4.jpg","aw2013img5.jpg"),
        2014 => array("aw2014img1.jpg", "aw2014img2.jpg", "aw2014img3.jpg", "aw2014img4.jpg", "aw2014img5.jpg", "aw2014img6.jpg", "aw2014img7.jpg", "aw2014img8.jpg", "aw2014img9.jpg", "aw2014img10.jpg", "aw2014img11.jpg", "aw2014img12.jpg", "aw2014img13.jpg", "aw2014img14.jpg", "aw2014img1.jpg"),
        2015 => array("aw2015img1.jpg", "aw2015img2.jpg", "aw2015img3.jpg", "aw2015img4.jpg", "aw2015img5.jpg", "aw2015img6.jpg", "aw2015img7.jpg", "aw2015img8.jpg", "aw2015img9.jpg"),
        2016 => array("aw2016img1.jpg", "aw2016img2.jpg", "aw2016img3.jpg", "aw2016img4.jpg", "aw2016img5.jpg", "aw2016img6.jpg"),
        2017 => array("aw2017img1.jpg", "aw2017img2.jpg", "aw2017img3.jpg", "aw2017img4.jpg", "aw2017img5.jpg", "aw2017img6.jpg", "aw2017img7.jpg", "aw2017img8.jpg"),
        2018 => array("aw2018img1.jpg", "aw2018img2.jpg", "aw2018img3.jpg", "aw2018img4.jpg", "aw2018img5.jpg", "aw2018img6.jpg", "aw2018img7.jpg", "aw2018img8.jpg", "aw2018img9.jpg")
    )
    ?>
    <div class="slide-show">
        <!-- Years -->
        <div class="row section">
        <?php
        $idx = 0;
        foreach($years as $value){
        ?>
            <div class="col year <?php if($years[0] == $value) echo 'selected'; ?>" id="<?php echo "index-".$idx; ?>">
                <?php echo $value; ?>
            </div>
        <?php
            $idx++;
        }
        ?>
        </div>
        <!-- Images -->
        <div class="container">
        <span class="sprites prev"></span>
        <?php
        $currentImageY = 0;
        foreach($years as $value){
        ?>
        <div class="eachimage <?php echo "image-".$currentImageY; ?>">
            <!-- <div class="desc"><?php echo $value; ?></div> -->
            <?php
            foreach($images[$value] as $img){
                ?>
                <!-- <div> -->
                    <span style="<?php echo 'background-image: url(images/retreats_and_company_awards/'.$value.'/'.$img.')' ?> ; background-size: 100%">
                        <!-- <img src="<?php echo 'images/retreats_and_company_awards/'.$value.'/'.$img; ?>" alt="<?php echo $value; ?>"/> -->
                    </span>
                <!-- </div> -->
                <?php
            }
            ?>
        </div>
        <?php
        $currentImageY++;
        }
        ?>
        <span class="sprites next"></span>
        </div>
        <div class="desc center">Victoria, British Columbia</div>
    </div>
    <?php
?>