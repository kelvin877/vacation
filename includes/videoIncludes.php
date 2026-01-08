<?php if(count($videos) > 0){ ?>
<section class="extraMargin">
    <div class="contentWrapper">
        <a id="Videos" class="anchor"></a>
        <?php
        if(isset($regionName)) $currentPage = $regionName;
        else if(isset($destinationName)) $currentPage = $destinationName;
        else if(isset($provinceName)) $currentPage = $provinceName;
        else if(isset($placeName))  $currentPage = $placeName;

        ?>
        <p class="txtNavyBlue center mainHeaderTextSize rcregular line-center"><span class="sprites playVideoIcon"></span><span class="rcbold"><?=$language == 'FR' ? 'VIDÉO' : 'VIDEO'?> </span><?=strtoupper($currentPage)?></p>
        <br />
        <!-- Tour slider -->
        <div class="videoSlider">
        </div>
    </div>
</section>
<?php } ?>
<script>
    // Youtube URL
    <?php foreach($videos as $video) { ?>
        // $('.videoSlider').append('<div class="videobox"><iframe width="100%" height="100%" src="//www.youtube.com/embed/'+getId("<?php echo $video; ?>")+'" frameborder="0" allowfullscreen></iframe></div>');

        //Optimized youtube video player
        $('.videoSlider').append('<div class="youtube-player" data-id="'+ getId("<?php echo $video; ?>") + '"></div>');
    <?php } ?>

    function getId(url) { //Get ID of youtube link
        const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=)([^#&?]*).*/;
        const match = url.match(regExp);

        return (match && match[2].length === 11)? match[2] : null;
    }

    document.addEventListener("DOMContentLoaded",
        function() {
            var div, n,
                v = document.getElementsByClassName("youtube-player");
            for (n = 0; n < v.length; n++) {
                div = document.createElement("div");
                div.setAttribute("data-id", v[n].dataset.id);
                div.innerHTML = labnolThumb(v[n].dataset.id);
                div.onclick = labnolIframe;
                v[n].appendChild(div);
            }
        });

    function labnolThumb(id) {
        var thumb = '<img src="https://i.ytimg.com/vi/ID/hqdefault.jpg">',
            play = '<div class="play">▶</div>';
        return thumb.replace("ID", id) + play;
    }

    function labnolIframe() {
        var iframe = document.createElement("iframe");
        var embed = "https://www.youtube.com/embed/ID?autoplay=1";
        iframe.setAttribute("src", embed.replace("ID", this.dataset.id));
        iframe.setAttribute("frameborder", "0");
        iframe.setAttribute("allowfullscreen", "1");
        this.parentNode.replaceChild(iframe, this);
    }

</script>