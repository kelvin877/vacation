<div class="bodyWrapper blog">
<?php if (!empty($blog)) { ?>
    <div class="homepagebanner center" style="background: url(../images/blogs/banner/<?=$blog['PostSEOImage'] . '?v=' . rand(1, 1000)?>) no-repeat center; background-size: cover;">
        <div id="bannerTitle">
            <div class="rbold uppercase"><?=strlen($blog['PostName']) > 70 ? substr($blog['PostName'], 0, 70) . "..." : $blog['PostName']?></div>
        </div>
    </div>
    <div class="contentWrapper">
        <section id="blogPostContent">
            <div id="blogPostBreadcrumbs">
                <a href="https://www.andersonvacation.com/blog" target="_self" title="Blog Home"><span>Blog Home</span></a>
                <span class="active"><?=$blog['PostName']?></span>
            </div>
            <div id="blogDateCategories">
                <div><?=!empty($blog['PublishInitialDate']) ? date("F d, Y", strtotime($blog['PublishInitialDate'])) : date("F d, Y")?></div>
                <div>
                    <?php if (!empty($blog['DestinationName'])) { ?>
                    <a href="https://www.andersonvacation.com/destination/<?=$blog['DestinationFriendlyUrl']?>" target="_self" title="<?=$blog['DestinationName']?>">
                        <span><?=$blog['DestinationName']?></span>
                    </a>
                    <?php } if (!empty($blog['RegionName'])) { ?>
                    <a href="https://www.andersonvacation.com/region/<?=$blog['RegionFriendlyUrl']?>" target="_self" title="<?=$blog['RegionName']?>">
                        <span><?=$blog['RegionName']?></span>
                    </a>
                    <?php } if (!empty($blog['KeywordName'])) { ?>
                    <a href="https://www.andersonvacation.com/search&waysToTravel=<?=$blog['KeywordFriendlyUrl']?>" target="_self" title="<?=$blog['KeywordName']?>">
                        <span><?=$blog['KeywordName']?></span>
                    </a>
                    <?php } ?>
                </div>
            </div>
            <div id="blogContent">
                <?php if (!empty($blog['TourID'])) { ?>
                <div id="blogContentTourHeader">Associated Tour <span style="color: #ff5400;">|</span> Tour Code</div>
                <a id="blogContentTourInfo" href="https://www.andersonvacation.com/trip/<?=$blog['TourFriendlyUrl']?>" target="_self" title="<?=$blog['TourName']?>">
                    <div><?=$blog['TourName']?> <span style="color: #ff5400; font-weight: bold;">|</span> <?=$blog['TourID']?></div>
                </a>
                <?php } ?>
                <?=$blog['PostContent']?>
            </div>
            <div id="blogSocials">
                <h6>Share This Post With Others</h6>
                <a href="https://www.facebook.com/sharer.php?u=<?=urlencode("https://www.andersonvacation.com/blog/" . $blog['PostFriendlyUrl'])?>" target="_blank">
                    <span id="blogFacebook"></span>
                </a>
                <a href="https://twitter.com/intent/tweet?text=<?=urlencode("Awesome post from Anderson Vacations!")?>&url=<?=urlencode("https://www.andersonvacation.com/blog/" . $blog['PostFriendlyUrl'])?>" target="_blank">
                    <span id="blogTwitter"></span>
                </a>
            </div>
            <div id="nextPreviousBlogsInContent">
                <hr>
                <div>
                    <?php if (!empty($previousBlog)) { ?>
                    <a href="https://www.andersonvacation.com/blog/<?=$previousBlog['PostFriendlyUrl']?>" target="_self" title="<?=$previousBlog['PostName']?>">
                        <div id="previousBlog">
                            <span class="arrow"><span></span>Previous</span><br>
                            <?=$previousBlog['PostName']?>
                        </div>
                    </a>
                    <?php } if (!empty($nextBlog)) { ?>
                    <a href="https://www.andersonvacation.com/blog/<?=$nextBlog['PostFriendlyUrl']?>" target="_self" title="<?=$nextBlog['PostName']?>">                    
                        <div id="nextBlog">
                            <span class="arrow">Next<span></span></span><br>
                            <?=$nextBlog['PostName']?>
                        </div>
                    </a>
                    <?php } ?>
                </div>
                <div class="clearfloat"></div>
                <hr>
            </div>
        </section><section id="relatedBlogs">
            <?php if (!empty($relatedArticles)) { ?>
            <div id="relatedArticles">
                <h6>RELATED ARTICLES</h6>
                <hr>
                <div>
                    <?php foreach ($relatedArticles as $post) { ?>
                    <div class="relatedArticleWrapper">
                        <a href="https://www.andersonvacation.com/blog/<?=$post['PostFriendlyUrl']?>" target="_self" title="<?=$post['PostName']?>">
                            <div class="relatedArticleBox">
                                <div class="relatedArticleThumbnail" style="background: url(https://www.andersonvacation.com/images/blogs/banner/<?=$post['PostSEOImage']?>) no-repeat center; background-size: cover;"></div><div class="relatedArticleTitleWrapper">
                                    <div class="relatedArticleTitle"><?=$post['PostName']?></div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php } ?>
                </div>
                <div class="clearfloat"></div>
                <hr>
            </div>
            <?php } ?>
            <?php if (!empty($latestBlogs)) { ?>
            <div id="latestPosts">
                <h6>LATEST POSTS</h6>
                <hr>
                <div>
                    <?php foreach ($latestBlogs as $post) { ?>
                    <div class="latestBlogWrapper">
                        <a href="https://www.andersonvacation.com/blog/<?=$post['PostFriendlyUrl']?>" target="_self" title="<?=$post['PostName']?>">
                            <div class="latestBlogBox">
                                <div class="latestBlogThumbnail" style="background: url(https://www.andersonvacation.com/images/blogs/banner/<?=$post['PostSEOImage']?>) no-repeat center; background-size: cover;"></div><div class="latestBlogTitleWrapper">
                                    <div class="latestBlogTitle"><?=$post['PostName']?></div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php } ?>
                </div>
                <div class="clearfloat"></div>
                <hr>
            </div>
            <?php } ?>
        </section>
    </div>
    <div class="clearfloat"></div>
    <?php if (!empty($previousBlog) || !empty($nextBlog)) { ?>
    <section id="nextPreviousBlogs">
        <div class="contentWrapper">
            <hr>
            <div>
                <?php if (!empty($previousBlog)) { ?>
                <a href="https://www.andersonvacation.com/blog/<?=$previousBlog['PostFriendlyUrl']?>" target="_self" title="<?=$previousBlog['PostName']?>">
                    <div id="previousBlog">
                        <span class="arrow"><span></span>Previous</span><br>
                        <?=$previousBlog['PostName']?>
                    </div>
                </a>
                <?php } if (!empty($nextBlog)) { ?>
                <a href="https://www.andersonvacation.com/blog/<?=$nextBlog['PostFriendlyUrl']?>" target="_self" title="<?=$nextBlog['PostName']?>">                    
                    <div id="nextBlog">
                        <span class="arrow">Next<span></span></span><br>
                        <?=$nextBlog['PostName']?>
                    </div>
                </a>
                <?php } ?>
            </div>
            <div class="clearfloat"></div>
            <hr>
        </div>
    </section>
    <?php } ?>
<?php } else { ?>
    <div class="homepageBanner center" style="background: url(../images/blogs/20221021_BlogHome.jpg) no-repeat center; background-size: cover;">
        <div id="bannerTitle" class="blogHome">
            <div class="rbold">BLOG</div>
            <div>Come Join Us As We Explore!</div>
            <div class="rbold">OUR BLOG</div>
        </div>
    </div>
    <div class="contentWrapper condensedWrapper">
        <div class="filterSearch">
            <div class="center">
                <div class="txtLeft rbold filterText">Filter Blog By:</div>
            </div>
            <form method="get" action="blog" id="filterBlogs">
                <div class="searchBox center">
                    <div class="floatleft filterWidth">
                        <select class="fullwidth" name="destination">
                            <option value selected default>Destination</option>
                            <?php foreach ($blogDestinations as $destinationID => $destinationName) { ?> 
                            <option value="<?=$destinationID?>"<?=!empty($search['destination']) && $search['destination'] == $destinationID ? ' selected' : ''?>><?=$destinationName?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="floatleft filterWidth">
                        <select class="fullwidth" name="region">
                            <option value selected default>Region</option>
                            <?php foreach ($blogRegions as $regionID => $regionName) { ?> 
                            <option value="<?=$regionID?>"<?=!empty($search['region']) && $search['region'] == $regionID ? ' selected' : ''?>><?=$regionName?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="floatleft filterWidth">
                        <select class="fullwidth" name="waysToTravel">
                            <option value selected default>Ways to Travel</option>
                            <?php foreach ($blogKeywords as $keywordID => $keyword) { ?>
                            <option value="<?=$keywordID?>"<?=!empty($search['keyword']) && $search['keyword'] == $keywordID ? ' selected' : ''?>><?=$keyword?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </form>
            <form method="get" action="blog" id="searchBlogs">
                <div class="searchBox center">
                    <div class="floatright filterWidth">
                        <input type="text" class="fullwidth" name="title" placeholder="Search Blog"<?=!empty($search['title']) ? ' value="' . $search['title'] . '"' : ''?>>
                        <span id="searchBlogAppend">
                            <button type="submit"><img src="../images/searchIcon.png"></button>
                        </span>
                    </div>
                </div>
            </form>
        </div>
        <div class="clearfloat"></div>
    </div>
    <section id="blogSearchResults">
        <div class="contentWrapper">
            <div class="center">
                <?php foreach ($blogs as $blog) { ?>
                <div class="floatleft searchResult">
                    <div class="blogBox">
                        <a href="https://www.andersonvacation.com/blog/<?=$blog['PostFriendlyUrl']?>" target="_self" title="<?=$blog['PostName']?>">
                            <div class="blogThumbnail" style="background: url(https://www.andersonvacation.com/images/blogs/banner/<?=$blog['PostSEOImage']?>) no-repeat center; background-size: cover;"></div>
                        </a>
                        <div class="blogCategories">
                            <?php if (!empty($blog['DestinationName'])) { ?>
                            <a href="https://www.andersonvacation.com/destination/<?=$blog['DestinationFriendlyUrl']?>" target="_self" title="<?=$blog['DestinationName']?>">
                                <span class="blogDestination"><?=$blog['DestinationName']?></span>
                            </a>
                            <?php }
                            if (!empty($blog['RegionName'])) { ?>
                            <a href="https://www.andersonvacation.com/region/<?=$blog['RegionFriendlyUrl']?>" target="_self" title="<?=$blog['RegionName']?>">
                                <span class="blogRegion"><?=$blog['RegionName']?></span>
                            </a>
                            <?php }
                            if (!empty($blog['ProvinceName'])) { ?>
                            <a href="https://www.andersonvacation.com/province/<?=$blog['ProvinceFriendlyUrl']?>" target="_self" title="<?=$blog['ProvinceName']?>">
                                <span class="blogProvince"><?=$blog['ProvinceName']?></span>
                            </a>
                            <?php }
                            if (!empty($blog['KeywordName'])) { ?>
                            <a href="https://www.andersonvacation.com/search&waysToTravel=<?=$blog['KeywordFriendlyUrl']?>" target="_self" title="<?=$blog['KeywordName']?>">
                                <span class="blogTravel"><?=$blog['KeywordName']?></span>
                            </a>
                            <?php } ?>
                        </div>
                        <div class="blogDate"><?=date("F j, Y", strtotime($blog['PublishInitialDate']))?></div>
                        <div class="blogTitle"><?=$blog['PostName']?></div>
                        <div class="blogContent"><?=strip_tags($blog['PostContent'])?></div>
                        <a class="blogLink" href="https://www.andersonvacation.com/blog/<?=$blog['PostFriendlyUrl']?>" target="_self" title="<?=$blog['PostName']?>">READ MORE</a>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>
    <div class="clearfloat"></div>
    <?php if ($blogCount > 6) { ?>
    <section id="blogPagination">
        <div class="contentWrapper">
            <div class="center">
                <a href="https://www.andersonvacation.com/blog?p=1" target="_self"<?=$p == 1 ? ' style="visibility: hidden;"' : ''?>></a>
                <?php 
                if ($p <= 3)
                    $start  =   1;
                else if ($p > 3 && $p < $pageCount) {
                    $start  =   $p - 2;
                }
                else {
                    $start  =   $p - 3;
                }
                for ($i = $start; $i < ($pageCount < 4 ? $pageCount + 1 : $start + 4); $i++) { ?> 
                <a class="blogPagination<?=$i == $p ? ' active' : ''?>" href="https://www.andersonvacation.com/blog?p=<?=$i . $paginationGET?>" target="_self"><?=$i?></a>
                <?php } ?>
                <a href="https://www.andersonvacation.com/blog?p=<?=$pageCount?>" target="_self"<?=$p == $pageCount ? ' style="visibility: hidden;"' : ''?>></a>
            </div>
        </div>
    </section>
    <?php } ?>
<?php } ?>
</div>