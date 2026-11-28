<?php

//
// Список список дисциплин
// 
//


defined( 'ABSPATH' ) || exit;

class mif_mr_courses_list extends mif_mr_table {
    
    function __construct()
    {

        parent::__construct();
        

        add_filter( 'mif-mr-tbody-col', array( $this, 'filter_tbody_col'), 10, 4 );
        add_filter( 'mif-mr-thead-col', array( $this, 'filter_thead_col'), 10 );
        add_filter( 'mif-mr-tbody-colspan', array( $this, 'filter_tbody_colspan'), 10 );
       

        $this->save( 'courses' );

    }
    

    
    // 
    // Показывает Панель загрузки
    // 
    
    public function get_download_panel()
    {
        global $tree;
    
        $out = '';

        if ( ! empty( $this->get_courses_arr() ) ) {

            $out .= '<div class="row">';
            $out .= '<div class="col p-0 mb-5 mt-3">';
            $out .= $this->get_one_archive( 'Шаблоны дисциплин', 'x-tpl' );
            $out .= '</div>';
            $out .= '</div>';

        }

        return apply_filters( 'mif_mr_courses_list_download_panel', $out );
    }
    
    
    // 
    // Показывает список дисциплины
    // 
    
    public function get_list_courses()
    {
        // global $mr;

        // if ( ! $mr->user_can( 1 ) ) {
            
        //     echo $mr->access_denied();
        //     return false;
        
        // }

        if ( isset( $_REQUEST['edit'] ) ) return $this->companion_edit( 'courses' );
        
        $arr = $this->get_courses_arr(); 
        // return '@2';
        
        $out = '';
        $out .= '<div class="content-ajax col-12 p-0">';
        
        $out .= $this->get_table_html( $arr );       
        $out .= '</div>';
        
        return apply_filters( 'mif_mr_part_get_list_courses', $out );
    }
    
    



  
    public function filter_tbody_col( $arr, $key, $key2, $courses_arr )
    {
        global $tree;
        global $mr;
        
        $a = $tree['content']['courses']['complete'];
        // p($a[$key2]);
        // p($courses_arr[$key]['courses'][$key2]['unit']);

        // $making = ( in_array( $courses_arr[$key]['courses'][$key2]['unit'], array( 'ЭК', 'ЗЧ', 'ЗЧО', 'К', 'КР', 'КРП', 'ГИА' ) )  ) ? false : true;
        $making = ( in_array( $courses_arr[$key]['courses'][$key2]['unit'], mif_mr_opop_make::not_making() ) ) ? false : true;

        $course_id = ( isset( $a[$key2]['course_id'] ) ) ? $a[$key2]['course_id'] : 0;
        $link_lib = mif_mr_opop_core::get_opop_url() . 'lib-courses/' . $course_id;
        $link_clean = ( isset( $a[$key2]['course_id'] ) ) ? mif_mr_opop_core::get_opop_url() . 'courses/' . $a[$key2]['course_id'] : '';
        
        $percent = ( isset( $tree['content']['courses']['clean'][$key2]['percent'] ) ) ? $tree['content']['courses']['clean'][$key2]['percent'] : 0;
        $percent_color = ( $percent == 0 ) ? 'mr-gray' : ( ( $percent == 100 ) ? 'mr-green' : 'mr-red' );

        
        $green = 'mr-green-2';
        $blue = 'mr-blue-2';
        $orange = 'mr-orange-2';

        if ( ! $mr->user_can(2) ) {

            $percent_color = 'mr-gray';
            $green = 'mr-gray';
            $blue = 'mr-gray';
            $orange = 'mr-gray';



        }

        // %

        $text = ( $making ) ? '<span class="' . $percent_color . ' rounded pl-2 pr-2 p-1">' .   $percent   . '</span>' : '';
        $arr[] = $this->add_to_col( $text, array('elem' => 'td', 'class' => '', 'title' => '') );

        // НС

        $text = '';
        if ( $making && isset( $a[$key2]['category'] ) && $a[$key2]['category'] == 'local') 
            $text = mif_mr_opop_core::get_span_label( 'a', $green, 'Локальная дисциплина', 'p-1 pr-2 pl-2' );    
        if ( $making && isset( $a[$key2]['category'] ) && $a[$key2]['category'] == 'lib') 
            $text = mif_mr_opop_core::get_span_label( 'b', $blue, 'Дисциплина наследуется', 'p-1 pr-2 pl-2' );    
        // $text = '<span class="rounded mr-green p-1" title="Дисциплина наследуется"><i class="fa-solid fa-link fa-xs"></i></span>';
        if ( $making && isset( $a[$key2]['category'] ) && $a[$key2]['category'] == 'missing') 
            $text = mif_mr_opop_core::get_span_label( 'a', $orange, 'Есть родительская дисциплина, но наследование не применяется', 'p-1 pr-2 pl-2' );    
            // $text = '<span class="rounded mr-yellow p-1" title="Есть родительская дисциплина, но наследование не применяется"><i class="fa-solid fa-link-slash fa-xs"></i></span>';

        $arr[] = $this->add_to_col( $text, array('elem' => 'td', 'class' => '', 'title' => '') );    

        // Компетенции

        $text = '';
        $c = new cmp();
        if ( isset( $tree['content']['matrix']['data'][$key2] ) ) $text = $c->get_cmp( $tree['content']['matrix']['data'][$key2] );
        $arr[] = $this->add_to_col( $text, array('elem' => 'td', 'class' => '', 'title' => '') );

        // Каф.

        // p($tree['content']['references']['data']['kaf']['data']);
        ;


        $text = ( isset( $courses_arr[$key]['courses'][$key2]['kaf'] )) ?
            // implode( ', ', (array) $courses_arr[$key]['courses'][$key2]['kaf'] ) : '';
                    $this->get_kaf( $courses_arr[$key]['courses'][$key2]['kaf'] ) : '';
        $arr[] = $this->add_to_col( $text, array('elem' => 'td', 'class' => '', 'title' => '') );    
        
        // Шаблон

        // $name_new_course = ( isset( $a[$key2]['course_id'] ) ) ? '' : '&name=' . urlencode( $key2 );

        $s = '<i class="fa-regular fa-file-excel"></i>';
        // $ss = ( $mr->user_can(2) ) ? '<a href="' . $link_lib . '?download=course-x-tpl&name=' . urlencode( $key2 ) . '" title="Шаблон дисциплины">' . $s . '</a>' : $s;
        $ss = ( $mr->user_can(2) ) ? '<a href="' . mif_mr_opop_core::get_opop_url() . 'courses/?download=course-x-tpl&name=' . urlencode( $key2 ) . '" title="Шаблон дисциплины">' . $s . '</a>' : $s;
        $text = ( $making ) ? '<span class="mr-gray rounded p-1">' . $ss . '</a>' : '';
        $arr[] = $this->add_to_col( $text, array('elem' => 'td', 'class' => '', 'title' => '') );
        
        // Ссылка (clean) 

        $s = '<i class="fa-solid fa-caret-right"></i>';
        $ss = ( $mr->user_can(2) ) ? '<a href="' . $link_clean . '" title="Смотреть дисциплину">' . $s . '</a>' : $s;
        $text = ( $making && isset( $a[$key2]['course_id'] ) ) ? '<span class="mr-gray rounded p-1">' . $ss . '</a>' : '';
        $arr[] = $this->add_to_col( $text, array('elem' => 'td', 'class' => '', 'title' => '') );
        
        // Ссылка на библиотеку 

        $text = '';

        if ( isset( $a[$key2]['course_id'] ) ) {
            $text = ( $making ) ? mif_mr_opop_core::get_a_id( $a[$key2]['course_id'], 
                                                // mif_mr_opop_core::get_opop_url() . 'lib-courses/' . $a[$key2]['course_id'] . '?back=courses', 
                                                $link_lib . '?back=courses', 
                                                'Ссылка на библиотеку', 'p-1 pl-2 pr-2', $mr->user_can(2) ) : '';
        } else {

            $text = ( $making && $mr->user_can(2) ) ? mif_mr_opop_core::get_a_id( '<i class="fa-regular fa-file-lines"></i><i class="fa-solid fa-arrow-right"></i>', 
                                                // mif_mr_opop_core::get_opop_url() . 'lib-courses/0?back=courses&title=' . urlencode( $key2 ), 
                                                $link_lib . '?back=courses&title=' . urlencode( $key2 ), 
                                                'Создать и перейти', 'p-1' ) : '';

        }

        $arr[] = $this->add_to_col( $text, array('elem' => 'td', 'class' => '', 'title' => '') );


        return $arr;
    }
    

    
    private function get_kaf( $kaf )
    {
        global $tree;

        $index = array();
        
        if ( ! empty( $tree['content']['references']['data']['kaf']['data'][0] ) )
            foreach ( $tree['content']['references']['data']['kaf']['data'][0]['data'] as $item ) 
                $index[ $item['value'] ] = $item['key']; 

        $arr = array();

        foreach ( $kaf as $item ) {

            $title = ( ! empty( $index[$item] ) ) ? 
                       ' title="' . $index[$item] . '" class="hint"'  : 
                        '';
            $arr[] = '<span' . $title . '>' . $item . '</span>';

        }

        return implode( ', ', $arr );
    }



    public function filter_thead_col( $arr )
    {
        // $arr[] = $this->add_to_col( '', array('elem' => 'th' ) );
        $arr[] = $this->add_to_col( '%', array('elem' => 'th' ) );
        $arr[] = $this->add_to_col( 'НС', array('elem' => 'th' ) );
        $arr[] = $this->add_to_col( 'Компетенции', array('elem' => 'th' ) );
        $arr[] = $this->add_to_col( 'Каф.', array('elem' => 'th' ) );
        $arr[] = $this->add_to_col( '', array('elem' => 'th' ) );
        $arr[] = $this->add_to_col( '', array('elem' => 'th' ) );
        $arr[] = $this->add_to_col( 'Raw', array('elem' => 'th' ) );
        return $arr;
    }


    public function filter_tbody_colspan( $n )
    {
        return $n + 7;
    }


}

?>