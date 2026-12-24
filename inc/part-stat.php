<?php

//
// Матрица компетенций
// 
//


defined( 'ABSPATH' ) || exit;

class mif_mr_stat extends mif_mr_part_core {
    
    function __construct()
    {

        parent::__construct();
       
    }
    

    

    // 
    // Показывает часть 
    // 

    public function the_show()
    {
        global $mr;

        if ( ! $mr->user_can( 2 ) ) {
            
            echo $mr->access_denied();
            return false;
        
        }


        if ( $template = locate_template( 'mr-part-stat.php' ) ) {
           
            load_template( $template, false );

        } else {

            load_template( dirname( __FILE__ ) . '/../templates/mr-part-stat.php', false );

        }
    }
    
    
    
    
    // 
    // Показывает stat
    // 
    
    public function get_stat()
    {
        global $mr;
        if ( ! $mr->user_can(2) ) return;

        global $tree;

        // p($tree['statistics']);

        $out = '';

        // foreach ( $tree['statistics'] as $item ) $out .= $this->get_stat_part( $item ); 

        $out .= $this->get_circle( $tree['statistics']['total'] );

        // Количественный анализ

        $out .= '<div class="row mt-5 mb-3">';
        $out .= '<div class="col pt-2 pb-2 border bg-body-secondary fw-semibold text-center">';
        $out .= 'Количественный анализ';
        $out .= '</div>';
        $out .= '</div>';

        $out .= '<div class="row mt-4 mb-4">';
        $out .= '<div class="col pt-2 pb-2 border bg-light border-light fw-semibold">';
        $out .= 'Содержание';
        $out .= '</div>';
        $out .= '</div>';

        $out .= $this->get_stat_part( $tree['statistics']['courses'] );
        $out .= $this->get_stat_part( $tree['statistics']['curriculum'] );
        
        // $out .= '<div class="row mt-3 mb-3">';
        // $out .= '<div class="col pt-2 pb-2 border bg-light border-light fw-semibold">';
        // $out .= 'Компетенции';
        // $out .= '</div>';
        // $out .= '</div>';
        
        $out .= $this->get_stat_part( $tree['statistics']['competencies'] );
        $out .= $this->get_stat_part( $tree['statistics']['matrix'] );
        
        $out .= '<div class="row mt-3 mb-3">';
        $out .= '<div class="col pt-2 pb-2 border bg-light border-light fw-semibold">';
        $out .= 'Для документов';
        $out .= '</div>';
        $out .= '</div>';
        
        $out .= $this->get_stat_part( $tree['statistics']['attributes'] );
        $out .= $this->get_stat_part( $tree['statistics']['references'] );
        $out .= $this->get_stat_part( $tree['statistics']['templates'] );

        
        
        // Качественный анализ

        $out .= '<div class="row mt-6 mb-3">';
        $out .= '<div class="col pt-2 pb-2 border bg-body-secondary fw-semibold text-center">';
        $out .= 'Качественный анализ';
        $out .= '</div>';
        $out .= '</div>';

        // $out .= '<div class="row mt-4 mb-4">';
        // $out .= '<div class="col pt-2 pb-2 border bg-light border-light fw-semibold">';
        // $out .= 'Содержимое';
        // $out .= '</div>';
        // $out .= '</div>';

        $out .= $this->get_stat_part( $tree['statistics']['courses'], 'q' );


        return apply_filters( 'mif_mr_part_get_stat', $out );
    }
    
    



    // 
    // Показывает circle
    // 
    
    public function get_circle( $a )
    {
        $r = ( $a['percent'] !== 0 ) ? 3.14 * $a['percent']  : 0;

        $out = '';

        $out .= '<div class="row mt-5 mb-6">';

        $out .= '<div class="col-lg-2 col-12">';

        $out .= '<svg width="120" height="120">';
        $out .= '<circle transform="rotate(90)" r="50" cx="60" cy="-60"></circle>';
        $out .= '<circle transform="rotate(90)" r="50" cx="60" cy="-60" style="stroke-dasharray:' . $r . 'px 314px;"></circle>';
        $out .= '<text class="progress" x="62" y="67">' . $a['percent'] . '%</text>';
        $out .= '</svg>';

        $out .= '</div>';
        
        $out .= '<div class="col-lg-10 col-12 fw-semibold align-self-center">';

        $out .= $a['title'];
        
        $out .= '</div>';
        
        
        $out .= '</div>';

        return $out;
    }




    // 
    // Показывает stat part
    // 
    
    public function get_stat_part( $a, $type = 'n' )
    {

        $out = '';
        // p($a);
        // $out .= '<div class="content p-3 mb-0">';

        $color = 'mr-gray';
        
        if ( $type === 'n' ) {

            if ( $a['result'] == 'complete' ) $color = 'mr-green';
            if ( $a['result'] == 'incomplete' ) $color = 'mr-yellow';

        } else {

            if ( $a['result_quality'] == 'complete' ) $color = 'mr-green';
            if ( $a['result_quality'] == 'incomplete' ) $color = 'mr-yellow';

        } 

        $url = ( $type == 'n' ) ? $a['url'] : $a['url_quality']; 
        $percent = ( $type == 'n' ) ? $a['percent']  : $a['quality']; 




        $out .= '<div class="row">';
        
        $out .= '<div class="col-md-3 col-12 pt-2 pb-2">';
        $out .= $a['title'];
        $out .= '</div>';
        
        $out .= '<div class="col-md-5 col-7 pt-3 pb-2">';
        $out .= '<div class="progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" style="height: 18px">';
        // $out .= '<div class="progress-bar text-light" style="height: 20px; width: ' . $a['percent'] . '%">' . $a['percent'] . '%</div>';
        $out .= '<div class="progress-bar mr-blue-2" style="height: 18px; width: ' . $percent . '%"></div>';
        $out .= '</div>';
        $out .= '</div>';

        $out .= '<div class="col-md-1 col-1 pt-2 pb-2">';
        $out .= '<span class="p-1 rounded mr-gray">';
        $out .= '<a href="' . mif_mr_opop_core::get_opop_url() . '/' . $url . '/"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>';
        // $out .= '<a href="#"><i class="fa-solid fa-up-right-from-square"></i></a>';
        // $out .= '<a href="#"><i class="fa-solid fa-square-arrow-up-right"></i></a>';
        $out .= '</span>';
        $out .= '</div>';
        
        $out .= '<div class="col-md-3 col-4 pt-2 pb-2">';
        $out .= '<span class="p-1 pr-3 pl-3 rounded ' . $color . '">';
        $out .= ( $type == 'n' ) ? $a['count'] . ' из ' . $a['оf_which'] : $percent . '%';
        $out .= '</span>';
        $out .= '</div>';
                
        $out .= '</div>';

        return $out;
    }

  
    

    //

}

?>