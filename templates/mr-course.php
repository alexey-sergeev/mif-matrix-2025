
<h3 class="pt-4 pb-4">Дисциплина</h3>

<div class="container">
    <div class="row">
        
        <div class="col-10 p-0">
            
            <?php mif_mr_show_messages() ?>
            <?php mif_mr_the_course( 'courses' ); ?>

        </div>
        
        <div class="sidebar col-2 pl-5">

            <div class="fiksa">
            
                <?php mif_mr_the_comp_id(); ?>
                <?php mif_mr_show_back( 'courses' ); ?>
                <?php mif_mr_link_to_lib(); ?>
                <?php mif_mr_download_link( 'x-tpl' ); ?>
                <?php mif_mr_download_link( 'program' ); ?>
            
            </div>

        </div>
        
    </div>
</div>



