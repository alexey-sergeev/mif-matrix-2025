<h3 class="pt-4 pb-4">Главная</h3>

<div class="main container mt-3 overflow-auto">
    
    <div class="row">
        
        <div class="col-10 p-0">
            
            <?php // mif_mr_the_avatar() ?>
            <?php mif_mr_the_download_panel( 'main' ); ?>
            <?php mif_mr_the_competencies(); ?>
            
            <div class="container">
                <div class="row">
                    <?php mif_mr_show_panel( 'main' ); ?>
                    <?php mif_mr_the_main(); ?>
                </div>
            </div>

        </div>
        
        <div class="sidebar col-2 pl-5">

            <div class="fiksa">
            
                <?php mif_mr_the_widget_user() ?>

                <!-- @     -->
                <?php // echo wp_get_current_user()->user_login ; ?>
                
                <?php // if ( ! is_user_logged_in() ) echo '<br><a href="' . wp_login_url(get_permalink()) . '">войти на сайт</a>'; ?>
                
                <?php // if ( is_user_logged_in() ) echo '<br><a href="' . wp_logout_url(get_permalink()) . '">выйти</a>'; ?>
            
            </div>

        </div>

    </div>
  
</div>


