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

        foreach ( $tree['statistics'] as $item ) $out .= $this->get_stat_part( $item ); 


        return apply_filters( 'mif_mr_part_get_stat', $out );
    }
    
    



    // 
    // Показывает stat part
    // 
    
    public function get_stat_part( $a )
    {

        $out = '';

        // $out .= '<div class="content p-3 mb-0">';

        $color = 'mr-gray';
        if ( $a['result'] == 'complete' ) $color = 'mr-green';
        if ( $a['result'] == 'incomplete' ) $color = 'mr-yellow';


        $out .= '<div class="row">';
        
        $out .= '<div class="col-md-3 col-12 pt-2 pb-2">';
        $out .= $a['title'];
        $out .= '</div>';
        
        $out .= '<div class="col-md-5 col-7 pt-3 pb-2">';
        $out .= '<div class="progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" style="height: 18px">';
        // $out .= '<div class="progress-bar text-light" style="height: 20px; width: ' . $a['percent'] . '%">' . $a['percent'] . '%</div>';
        $out .= '<div class="progress-bar mr-blue-2" style="height: 18px; width: ' . $a['percent'] . '%"></div>';
        $out .= '</div>';
        $out .= '</div>';

        $out .= '<div class="col-md-1 col-1 pt-2 pb-2">';
        $out .= '<span class="p-1 rounded mr-gray">';
        $out .= '<a href="' . mif_mr_opop_core::get_opop_url() . '/' . $a['url']. '/"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>';
        // $out .= '<a href="#"><i class="fa-solid fa-up-right-from-square"></i></a>';
        // $out .= '<a href="#"><i class="fa-solid fa-square-arrow-up-right"></i></a>';
        $out .= '</span>';
        $out .= '</div>';

        $out .= '<div class="col-md-3 col-4 pt-2 pb-2">';
        $out .= '<span class="p-1 pr-3 pl-3 rounded ' . $color . '">';
        $out .= $a['count'] . ' из ' . $a['оf_which'];
        $out .= '</span>';
        $out .= '</div>';
        
        $out .= '</div>';

        return $out;
    }

  
    

    //

}

?>