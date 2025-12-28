<div class="paggination fx sb">
    <span class="dst-page dst-prev br-rd"><i class="fa fa-arrow-left"></i></span>
    <div>
        <span class="dst-page current br br-rd" data-page="1">1</span>
    <?php for ($i=2; $i <= $pages; $i++) {
       echo '<span class="dst-page br-rd numbers" data-page="'.$i.'">'.$i.'</span>';
    } ?>
    </div>
    <span class="dst-page dst-next br br-rd" data-max="<?php echo $pages;?>"><i class="fa fa-arrow-right"></i></span>
    <input type="hidden" id="hidden-query" value="<?php echo $target;?>" data-order="<?php echo $order;?>" data-table="<?php echo $pager;?>">
</div>