<?php

//
// Ядро ОПОП
// 
//


defined( 'ABSPATH' ) || exit;


class mif_mr_opop_tree_clean extends mif_mr_opop_tree_raw {
        
    
    function __construct()
    {
        parent::__construct();

        $this->get_tree_clean(); 

    }
    



    // 
    // Tree clean
    // 
    
    public function get_tree()
    {
        global $tree;

        $tree = $this->get_tree_raw();
        $this->get_tree_clean();

        return $tree;       
    }



    // 
    // Tree clean
    // 
    
    public function get_tree_clean()
    {
        global $tree;

        // $tree = $this->get_tree();

        $tree['param']['parents']['adapter'] = $this->get_param_adapter();
        $tree['content']['lib-courses']['data'] = $this->make_lib_courses_clean();
        
        $tree['content']['courses']['clean'] = $this->make_courses_clean();
        $tree['content']['courses']['errors'] = $this->make_courses_errors();
        $tree['content']['competencies']['data'] = $this->make_courses_competencies();
        
        $tree['content']['matrix']['stat']['modules'] = $this->make_matrix_stat( 'modules' );
        $tree['content']['matrix']['stat']['courses'] = $this->make_matrix_stat( 'courses' );
        $tree['content']['matrix']['stat']['all'] = $this->make_matrix_stat_all();
        
        $tree['statistics'] = $this->get_statistics();

    }
    
    
    


   // 
    // Статистика
    // 
    
    private function get_statistics()
    {
        global $tree;
    
        $arr = array();
    

        // Дисциплины

        $a = ( ! empty( $tree['content']['courses']['clean'] )) ? $tree['content']['courses']['clean'] : array();
        foreach ( $a as $k => $i ) if ( in_array( $i['unit'], mif_mr_opop_make::not_making() ) ) unset( $a[$k] );
        $of_which = count( $a );
        $count = 0;
        $percent = 0;

        foreach ( $a as $i ) 
            if ( ! empty( $i['course_id'] ) ) { 
                                                $count++;
                                                $percent += (int) $i['percent'];
                                            }

        $quality = ( $count !== 0 ) ? round( $percent / $count ) : 0;

        $arr['courses'] = array( 
                                'title' => 'Дисциплины',
                                'url' => 'lib-courses',
                                'count' => $count,
                                'оf_which' => $of_which,
                                'result' => ( $of_which === 0 ) ? 'empty' :  ( ( $of_which === $count ) ? 'complete' : 'incomplete' ),
                                'percent' => ( $of_which !== 0 ) ? round( 100 * $count / $of_which ) : 0,
                                'quality' => $quality,
                                'url_quality' => 'courses',
                                'result_quality' => ( $quality === 0 ) ? 'empty' :  ( ( $quality == 100 ) ? 'complete' : 'incomplete' ),
                                    );



        // Матрица компетенций

        $a = ( ! empty( $tree['content']['courses']['clean'] )) ? $tree['content']['courses']['clean'] : array();
        $of_which = count( $a );
        $count = 0;
        foreach ( $a as $k => $i ) 
            if ( ! empty( $tree['content']['matrix']['data'][$k] ) ) { 
                                                $count++;
                                                // $percent += (int) $i['percent'];
                                            }

        $arr['matrix'] = array( 
                                'title' => 'Матрица компетенций',
                                'url' => 'matrix',
                                'count' => $count,
                                'оf_which' => $of_which,
                                'result' => ( $of_which === 0 ) ? 'empty' :  ( ( $of_which === $count ) ? 'complete' : 'incomplete' ),
                                'percent' => ( $of_which !== 0 ) ? round( 100 * $count / $of_which ) : 0,
                                    );


        // Учебный план

        $a = ( ! empty( $tree['content']['courses']['clean'] )) ? $tree['content']['courses']['clean'] : array();
        $of_which = count( $a );
        $count = 0;
        foreach ( $a as $k => $i ) 
            if ( ! empty( $tree['content']['curriculum']['data'][$k] ) ) { 
                                                $count++;
                                                // $percent += (int) $i['percent'];
                                            }

        $arr['curriculum'] = array(
                                'title' => 'Учебный план', 
                                'url' => 'curriculum',
                                'count' => $count,
                                'оf_which' => $of_which,
                                'result' => ( $of_which === 0 ) ? 'empty' :  ( ( $of_which === $count ) ? 'complete' : 'incomplete' ),
                                'percent' => ( $of_which !== 0 ) ? round( 100 * $count / $of_which ) : 0,
                                    );



        
        // $arr['curriculum']
        


        // Атрибуты

        $a = array();
        $aa = ( ! empty( $tree['content']['attributes']['data'] )) ? $tree['content']['attributes']['data'] : array();
        $index = ( isset( $tree['param']['attributes']['data'] )) ? $tree['param']['attributes']['data'] : array();
        foreach ( $index as $item ) $a[$item] = ( isset( $aa[$item] ) ) ? $aa[$item] : '';
        $of_which = count( $a );
        $count = 0;
        foreach ( $a as $i ) if ( $i !== '' ) $count++;
 
        $arr['attributes'] = array(
                                // 'title' => 'Атрибуты', 
                                'title' => 'Основные атрибуты',
                                'url' => 'attributes',
                                'count' => $count,
                                'оf_which' => $of_which,
                                'result' => ( $of_which === 0 ) ? 'empty' :  ( ( $of_which === $count ) ? 'complete' : 'incomplete' ),
                                'percent' => ( $of_which !== 0 ) ? round( 100 * $count / $of_which ) : 0,
                                    );


        
        // $arr['attributes']


        // Компетенции
        
        $a = ( ! empty( $tree['content']['competencies']['data'] )) ? $tree['content']['competencies']['data'] : array();
        $of_which = count( $a );
        $count = 0;
        foreach ( $a as $i ) if ( empty( $i['descr'] ) || $i['descr'] != 'none' ) $count++;
 
        $arr['competencies'] = array(
                                'title' => 'Компетенции', 
                                'url' => 'lib-competencies',
                                'count' => $count,
                                'оf_which' => $of_which,
                                'result' => ( $of_which === 0 ) ? 'empty' :  ( ( $of_which === $count ) ? 'complete' : 'incomplete' ),
                                'percent' => ( $of_which !== 0 ) ? round( 100 * $count / $of_which ) : 0,
                                    );

        
        
        
        // Справочники
        
        $a = ( ! empty( $tree['content']['references']['data'] )) ? $tree['content']['references']['data'] : array();
        $of_which = count( $a );
        $count = 0;
        foreach ( $a as $i ) if ( ! empty( $i['data'] ) ) $count++;
 
        $arr['references'] = array(
                                'title' => 'Справочники', 
                                'url' => 'lib-references',
                                'count' => $count,
                                'оf_which' => $of_which,
                                'result' => ( $of_which === 0 ) ? 'empty' :  ( ( $of_which === $count ) ? 'complete' : 'incomplete' ),
                                'percent' => ( $of_which !== 0 ) ? round( 100 * $count / $of_which ) : 0,
                                    );



        // Шаблоны

        $a = ( ! empty( $tree['content']['templates']['data']['templates']['data'] )) ? $tree['content']['templates']['data']['templates']['data'] : array();
        $of_which = count( $a );
        $count = 0;
        foreach ( $a as $i ) if ( ! empty( $i['file']['path'] ) ) $count++;
 
        $arr['templates'] = array(
                                'title' => 'Шаблоны', 
                                'url' => 'lib-templates',
                                'count' => $count,
                                'оf_which' => $of_which,
                                'result' => ( $of_which === 0 ) ? 'empty' :  ( ( $of_which === $count ) ? 'complete' : 'incomplete' ),
                                'percent' => ( $of_which !== 0 ) ? round( 100 * $count / $of_which ) : 0,
                                    );


        // Итог

        $total_arr = array();

        foreach ( $arr as $a ) {

            if ( isset( $a['percent'] ) ) $total_arr[] = $a['percent'];
            if ( isset( $a['quality'] ) ) $total_arr[] = $a['quality'];

        }

        // $percent = ( ! empty( $total_arr ) ) ? round( array_sum( $total_arr ) / count( $total_arr ) ) : 0;        
        $percent = ( ! empty( $total_arr ) ) ? floor( array_sum( $total_arr ) / count( $total_arr ) ) : 0;        

        $arr['total'] = array(
                                'title' => 'Итоговая готовность ОПОП', 
                                'percent' => $percent,
                            );
        

                            
        return $arr;
    }



    // 
    // Сделать lib competencies чистыми
    // 
    
    private function make_lib_courses_clean()
    {
        global $tree;
        
        if ( empty( $tree['content']['lib-courses']['data'] ) ) return array();
        
        $arr = $tree['content']['lib-courses']['data'];
        
        foreach ( $arr as $key => $item ) {

            if ( $item['from_id'] === mif_mr_opop_core::get_opop_id() ) continue;


            if ( isset( $item['data']['content']['parts'] ) ) {

                foreach ( $item['data']['content']['parts'] as $k => $i ) {

                    $arr[$key]['data']['content']['parts'][$k]['cmp'] = $this->do_adapter( $i['cmp'], $item['from_id'] );
                    // $arr[$key]['data']['content']['parts'][$k]['cmp'] = $i['cmp'];

                }

            }


            if ( isset( $item['data']['evaluations'] ) ) {

                foreach ( $item['data']['evaluations'] as $k => $i ) {
                
                    foreach ( $i['data'] as $k2 => $i2 ) {

                        $arr[$key]['data']['evaluations'][$k]['data'][$k2]['att']['cmp'] = $this->do_adapter( $i2['att']['cmp'], $item['from_id'] );

                    }

                }
      
            }

            // p($item);

        }


        return apply_filters( 'mif_mr_core_opop_make_lib_courses', $arr );
    }






    // 
    // 
    //

    private function do_adapter( $cmp, $from_id )
    {
        global $tree;

        $arr = array();

        $m = new cmp();

        if ( isset( $tree['param']['parents']['adapter'][$from_id] ) ) {
            
            $adapter = $tree['param']['parents']['adapter'][$from_id];

            foreach ( $m->get_cmp( $cmp, 'a' ) as $c ) {

                if ( isset( $adapter[$c] ) ) {

                    foreach ( $adapter[$c] as $i ) $arr[] = $i;

                } else {

                    $arr[] = $c;

                }

            }  

            $cmp = implode( ', ', $arr );
        }

        return $cmp;

    }





    
    private function get_param_adapter()
    {
        global $tree;

        $arr = array();

        if ( ! empty( $tree['param']['parents']['data_att'] ) ) {
        
            foreach ( $tree['param']['parents']['data_att'] as $item ) {

                foreach ( $item['att'] as $i ) {

                    $a = array_map( 'trim', explode( ':', $i ) );

                    if ( isset( $a[1] ) ) {

                        $arr[ $item['name'] ][ $a[0] ][] = $a[1]; 

                    }

                }

            }
            
        }

        return $arr;
    }




    private function make_matrix_stat( $by = 'modules' )
    {
        global $tree;
    
        $courses_arr = $tree['content']['courses']['data'];
        $matrix_arr = $tree['content']['matrix']['data'];

        if ( $by == 'courses' ) {

            $m = new modules();
            $courses_arr = $m->get_courses_tree( $courses_arr );

        }

        $cmp_stat = array();

        foreach ( $courses_arr as $key => $item ) {
        
            foreach ( $item['courses'] as $key2 => $item2 ) {
            
                if ( isset( $matrix_arr[$key2] ) ) {
                 
                    foreach ( $matrix_arr[$key2] as $c ) {
                
                        if ( ! isset( $cmp_stat[$key][$c] ) ) $cmp_stat[$key][$c] = 0;
                        $cmp_stat[$key][$c]++;

                    }

                }
                
            }

        }

        return $cmp_stat;
    }

    
    
    private function make_matrix_stat_all()
    {
        global $tree;
    
        $matrix_arr = $tree['content']['matrix']['data'];

        $cmp_stat = array();

        foreach ( $matrix_arr as $course ) {
  
            foreach ( $course as $c ) {
            
                if ( ! isset( $cmp_stat[$c] ) ) $cmp_stat[$c] = 0;
                $cmp_stat[$c]++;
            
            }

        }

        return $cmp_stat;
    }



    
    
    
    // 
    // Сделать competencies чистыми
    // 
    
    private function make_courses_competencies()
    {
        global $tree;
        
        if ( empty( $tree['content']['competencies']['data'] ) ) return array();
        
        $arr = $tree['content']['competencies']['data'];
        
        foreach ( (array) $tree['content']['competencies']['data'] as $key => $cmp ) {

            if ( empty( $arr[$key]['name'] ) ) $arr[$key]['name'] = $key;
            if ( empty( $arr[$key]['descr'] ) ) $arr[$key]['descr'] = apply_filters( 'mif-mr-none', 'none' );
            if ( empty( $arr[$key]['category'] ) ) $arr[$key]['category'] = apply_filters( 'mif-mr-default', 'default' );

            $arr[$key]['unit'] = $this->get_cmp_unit( $key );
            $arr[$key]['outcomes'] = $this->get_cmp_outcomes( $key );
            $arr[$key]['courses'] = $this->get_cmp_courses( $key );
            
        }

        return apply_filters( 'mif_mr_core_opop_make_courses_competencies', $arr );
    }
    
    

    
    private function get_cmp_outcomes( $name )
    {
        global $tree;
    
        $arr = array( 'z' => array(), 'u' => array(), 'v' => array() );        

        $c = new cmp();

        foreach ( $tree['content']['courses']['clean'] as $a ) {
            
            if ( empty( $a['meta']['cmp'] ) ) continue;
            if ( ! in_array( $name, $a['meta']['cmp'] ) ) continue;
            if ( empty( $a['data']['content']['parts'] ) ) continue;

            foreach ( (array) $a['data']['content']['parts'] as $i ) {

                if ( ! in_array( $name, $c->get_cmp( $i['cmp'], 'a' ) ) ) continue;

                if ( isset( $i['outcomes']['z'] ) ) $arr['z'] = array_merge( $arr['z'], $i['outcomes']['z'] );
                if ( isset( $i['outcomes']['u'] ) ) $arr['u'] = array_merge( $arr['u'], $i['outcomes']['u'] );
                if ( isset( $i['outcomes']['v'] ) ) $arr['v'] = array_merge( $arr['v'], $i['outcomes']['v'] );

            };

        }

        sort( $arr['z'] );
        sort( $arr['u'] );
        sort( $arr['v'] );

        return $arr;
    }


    
    
    private function get_cmp_courses( $name )
    {
        global $tree;
    
        $arr = array();        
        $c = new cmp();

        foreach ( $tree['content']['courses']['clean'] as $a ) {
            
            if ( empty( $a['meta']['cmp'] ) ) continue;
            if ( ! in_array( $name, $a['meta']['cmp'] ) ) continue;

            if ( in_array( $a['unit'], array( 'ОД', 'ВД', 'УП', 'ПП', 'НИР' ) ) ) $arr[] = $a['name'];

        }

        return $arr;
    }




    private function get_cmp_unit( $name )
    {
        
        $prefix = explode( '-', $name )[0];

        switch ( $prefix ) {
            
            case 'УК':
                $arr = array( 'универсальная', 'универсальные', 'универсальных' );
                break;
            
            case 'ОПК':
                $arr = array( 'общепрофессиональная', 'общепрофессиональные', 'общепрофессиональных' );
                break;
            
            case 'БК':
                $arr = array( 'базовая', 'базовые', 'базовых' );
                break;
            
            default:
                $arr = array( 'профессиональная', 'профессиональные', 'профессиональных' );
                break;

        }
        
        return $arr;
    }

    




    // 
    // Сделать courses чистыми
    // 
    
    private function make_courses_clean()
    {
        global $tree;

        $arr = array();
        
        foreach ( $tree['content']['courses']['complete'] as $key => $item ) {

            $is_course = ( empty( $item['course_id'] ) ) ? false : true;

            $key2 = $key;

            $c = new cmp( ( isset( $tree['content']['matrix']['data'][$key] ) ) ? $tree['content']['matrix']['data'][$key] : '' );

            $arr[$key2]['course_id'] = ( isset( $item['course_id'] ) ) ? $item['course_id'] : NULL;
            $arr[$key2]['name'] = $key;
            
            $p = new parser();
            $arr[$key2]['module'] = ( $item['module'] != $p->default_name ) ? $item['module'] : '';
            $arr[$key2]['unit'] = $item['unit'];
            $arr[$key2]['code'] = $item['code'];
            $arr[$key2]['kaf'] = $item['kaf'];
            $arr[$key2]['kaf_descr'] = $this->get_kaf( $item['kaf'] );


            // Компетенции

            if ( ( isset( $tree['content']['matrix']['data'][$key] ) ) ) {

                $arr[$key2]['meta']['cmp'] = $tree['content']['matrix']['data'][$key];
                $arr[$key2]['meta']['cmp_raw'] = $c->get_cmp( $tree['content']['matrix']['data'][$key] );

                foreach ( $tree['content']['matrix']['data'][$key] as $i ) {

                    $arr[$key2]['meta']['cmp_descr'][] = ( ! empty( $tree['content']['competencies']['data'][$i] ) ) ?
                            array( 
                                'name' => $tree['content']['competencies']['data'][$i]['name'],
                                'descr' => ( isset( $tree['content']['competencies']['data'][$i]['descr'] ) ) ? $tree['content']['competencies']['data'][$i]['descr'] : NULL,
                                'category' => ( isset( $tree['content']['competencies']['data'][$i]['category'] ) ) ? $tree['content']['competencies']['data'][$i]['category'] : NULL,
                                ) :
                            array( 'name' => '', 'descr' => '', 'category' => '' );
                }


            }
            

            // Список дисциплин который связывает по критерии компетенции

            $arr[$key2]['meta']['prev_next'] = $this->get_prev_next( $key ); 
            

            // Этапы формирования компетенций 
            
            $arr[$key2]['meta']['stage'] = $this->get_stage( $key );
            

            // Семестры (академические часы, конроль)

            if ( isset( $tree['content']['curriculum']['data'][$key]['semesters'] ) ) {

                $arr[$key2]['meta']['semesters'] = $tree['content']['curriculum']['data'][$key]['semesters'];
                $arr[$key2]['meta']['semesters_stat'] = $this->get_semesters_stat( $tree['content']['curriculum']['data'][$key]['semesters'] );
                $arr[$key2]['meta']['exam'] = $this->get_exam( $tree['content']['curriculum']['data'][$key]['semesters'] );
                $arr[$key2]['meta']['exam_arr'] = $this->get_exam( $tree['content']['curriculum']['data'][$key]['semesters'], 'a' );
                // $arr[$key2]['meta']['exam_descr'] = $this->get_exam_descr( $tree['content']['curriculum']['data'][$key]['semesters'] );
                $arr[$key2]['meta']['exam_stat'] = $this->get_exam_stat( $tree['content']['curriculum']['data'][$key]['semesters'] );

            }

            // Cтатистика по всем семестрам 
            
            if ( isset( $tree['content']['curriculum']['data'][$key]['course_stat'] ) ) {

                $arr[$key2]['meta']['hours'] = $tree['content']['curriculum']['data'][$key]['course_stat'];

                $arr[$key2]['meta']['hours_stat']['hours'] = $this->get_hours_z( $tree['content']['curriculum']['data'][$key]['course_stat'] );
                $arr[$key2]['meta']['hours_stat']['hours_ze'] = $this->get_hours_ze( $tree['content']['curriculum']['data'][$key]['course_stat'] );
                $arr[$key2]['meta']['hours_raw'] = $this->get_hours_raw( $tree['content']['curriculum']['data'][$key]['course_stat'] );
                
            }


            // Сводные индикаторы

            $d = ( $is_course ) ? $tree['content']['lib-courses']['data'][$item['course_id']]['data'] : array();
            
            $arr[$key2]['meta']['outcomes'] = array( 'z' => NULL, 'u' => NULL, 'v' => NULL );
            
            if ( ! empty( $dd = $this->get_outcomes( $d, 'z' ) ) ) $arr[$key2]['meta']['outcomes']['z'] = $dd;
            if ( ! empty( $dd = $this->get_outcomes( $d, 'u' ) ) ) $arr[$key2]['meta']['outcomes']['u'] = $dd;
            if ( ! empty( $dd = $this->get_outcomes( $d, 'v' ) ) ) $arr[$key2]['meta']['outcomes']['v'] = $dd;
            
            if ( ! empty( $dd = $this->get_evaluations( $d ) ) ) $arr[$key2]['meta']['evaluations'] = $dd;
            
            

            // Содержание

            $arr[$key2]['data']['content']['target'] = ( isset( $d['content']['target'] ) ) ? $d['content']['target'] : '';
            $arr[$key2]['data']['content']['parts'] = array();

            if ( isset( $d['content']['parts'] ) ) {

                
                if ( ! empty( $tree['content']['curriculum']['data'][$key]['course_stat'] ) ) 
                    $hours_arr = $this->get_part_hours( $tree['content']['curriculum']['data'][$key]['course_stat'], $d['content']['parts'] );
                $cmp_total_arr = array();
                $hours_total_arr = array();
                
                foreach ( $d['content']['parts'] as $k => $i ) {
                    
                    $arr[$key2]['data']['content']['parts'][$k]['name'] = $i['name'];
                    $arr[$key2]['data']['content']['parts'][$k]['cmp'] = $c->get_cmp( $i['cmp'] );
                    $cmp_total_arr[] = $c->get_cmp( $i['cmp'] );
                    $arr[$key2]['data']['content']['parts'][$k]['content'] = $i['content'];
                    $arr[$key2]['data']['content']['parts'][$k]['outcomes'] = $i['outcomes'];
                    $arr[$key2]['data']['content']['parts'][$k]['hours'] = $hours_arr[$k];
                    $hours_total_arr[] = $hours_arr[$k];
                    $arr[$key2]['data']['content']['parts'][$k]['hours_z'] = array_sum( $hours_arr[$k] );
                    $arr[$key2]['data']['content']['parts'][$k]['hours_raw'] = implode( ', ', $hours_arr[$k] );

                }

                $hours_total = $this->get_hours_total( $hours_total_arr );
                $arr[$key2]['data']['content']['parts_stat'] = array( 
                                                'cmp' => $c->get_cmp( implode( ', ', $cmp_total_arr ) ) ,
                                                'hours' => $hours_total,
                                                'hours_raw' => implode( ', ', $hours_total ),
                                                'hours_z' => array_sum( $hours_total ),
                                                'hours_ze' => array_sum( $hours_total ) / 36,
                                            );
            
            }


            // Оценочные средства

            $arr[$key2]['data']['evaluations'] = array();

            $n = 0;
            $cmp_total_arr = array();

            if ( isset( $arr[$key2]['meta']['semesters'] ) )
                foreach ( (array) $arr[$key2]['meta']['semesters'] as $k => $i ) {

                    $rating = 0;
                    $cmp_arr = array();

                    if ( isset( $d['evaluations'][$n]['data'] ) ) {

                        foreach ( $d['evaluations'][$n]['data'] as $k2 => $i2 ) {

                            $cmp = $c->get_cmp( $i2['att']['cmp'] );

                            $arr[$key2]['data']['evaluations'][$k]['data'][] = array(
                                'name' => $i2['name'],
                                'att' => array( 
                                    'rating' => $i2['att']['rating'],
                                    'cmp' => $cmp,
                                )
                            ); 

                            $rating += $i2['att']['rating'];
                            $cmp_arr[] = $cmp;
                            $cmp_total_arr[] = $cmp;
                            
                        }

                        $arr[$key2]['data']['evaluations'][$k]['stat']['rating'] = $rating;
                        $arr[$key2]['data']['evaluations'][$k]['stat']['cmp'] = $c->get_cmp( implode( ', ', $cmp_arr ) );

                    } 

                    if ( isset( $d['evaluations'][$n+1]['data'] ) ) $n++;

                }

            ksort( $arr[$key2]['data']['evaluations'] );

            $arr[$key2]['data']['evaluations_stat'] = array( 'cmp' => $c->get_cmp( implode( ', ', $cmp_total_arr ) ) );

            $arr[$key2]['data']['biblio'] = ( $is_course ) ? $d['biblio'] : array( 'basic' => NULL, 'additional' => NULL );
            $arr[$key2]['data']['it'] = ( $is_course ) ? $d['it'] : array( 'inet' => NULL, 'app' => NULL );
            $arr[$key2]['data']['mto'] = ( $is_course ) ? $d['mto'] : array( 'mto' => NULL );

            $g = new guidelines();
            
            $lib = ( ! empty( $tree['content']['references']['data']['guidelines'] ) ) ? $tree['content']['references']['data']['guidelines'] : '';
            $cur = ( ! empty( $tree['content']['curriculum']['data'][$key] ) ) ? $tree['content']['curriculum']['data'][$key] : '';

            $arr[$key2]['data']['guidelines'] = ( $is_course ) ? $g->get_guidelines( $d['guidelines'], $lib, $arr[$key2] ) : array();

            $arr[$key2]['data']['authors'] = ( $is_course ) ? $d['authors'] : array( 'authors' => NULL );

        }

        return apply_filters( 'mif_mr_core_opop_make_courses_clean', $arr );
    }




    // 
    // Поиск ошибок
    // 
    
    private function make_courses_errors()
    {
        global $tree;

        $err = array();
        
        foreach ( $tree['content']['courses']['complete'] as $key => $item ) {
            
            if ( empty( $item['course_id'] ) ) continue;
            
            $key2 = $key;
            $arr = $tree['content']['courses']['clean'][$key2];


            // Цель освоения дисциплины

            $err[$key2]['data']['content']['target']['errors'][] = $this->is_empty( $arr['data']['content']['target'] );



            // Планируемые результаты обучения

            if ( ! empty( $arr['meta']['cmp_descr'] ) ) {
                
                foreach ( $arr['meta']['cmp_descr'] as $k => $i ) {

                    $err[$key2]['meta']['errors']['cmp_descr'][$k]['name'][] = $this->is_empty( $i['name'] );
                    $err[$key2]['meta']['errors']['cmp_descr'][$k]['descr'][] = $this->is_empty( $i['descr'] );
                    $err[$key2]['meta']['errors']['cmp_descr'][$k]['category'][] = $this->is_empty( $i['category'] );

                }
            
            }

            $err[$key2]['meta']['errors']['outcomes'][] = $this->is_empty( $arr['meta']['outcomes'] );


            // Содержание дисциплины

            if ( ! empty( $arr['data']['content']['parts'] ) ) {

                foreach ( $arr['data']['content']['parts'] as $k => $i ) {
                    
                    $err[$key2]['data']['content']['parts']['errors'][$k]['name'][] = $this->is_empty( $i['name'] );
                    $err[$key2]['data']['content']['parts']['errors'][$k]['content'][] = $this->is_empty( $i['content'] );

                }
                        
            } else {
                
                $err[$key2]['data']['content']['parts']['errors'][] = $this->is_empty( $arr['data']['content']['parts'] );

            }
            
            
            // Оценочные средства

            if ( ! empty( $arr['data']['evaluations'] ) ) {

                foreach ( $arr['data']['evaluations'] as $k => $i ) {

                    foreach ( $i['data'] as $k2 => $i2 ) {

                        $err[$key2]['data']['evaluations']['errors'][$k]['data'][$k2]['name'][] = $this->is_empty( $i2['name'] );
                        $err[$key2]['data']['evaluations']['errors'][$k]['data'][$k2]['att']['rating'][] = $this->is_empty( $i2['att']['rating'] );
                        $err[$key2]['data']['evaluations']['errors'][$k]['data'][$k2]['att']['cmp'][] = $this->is_empty( $i2['att']['cmp'] );

                    }

                }

            } else {
                
                $err[$key2]['data']['evaluations']['errors'][] = $this->is_empty( $arr['data']['evaluations'] );

            }


            // Индикаторы
            
            if ( ! empty( $arr['data']['content']['parts'] ) ) {

                foreach ( $arr['data']['content']['parts'] as $k => $i ) {
                    
                    $err[$key2]['data']['content']['indicator']['errors'][$k]['outcomes'][] = $this->is_empty( $i['outcomes'] );
                    $err[$key2]['data']['content']['indicator']['errors'][$k]['cmp'][] = $this->is_empty( $i['cmp'] );

                }
                        
            } else {
                
                $err[$key2]['data']['content']['indicator']['errors'][] = $this->is_empty( $arr['data']['content']['parts'] );

            }


            // Литература

            $err[$key2]['data']['biblio']['errors']['basic'][] = $this->is_empty( $arr['data']['biblio']['basic'] );
            $err[$key2]['data']['biblio']['errors']['additional'][] = $this->is_empty( $arr['data']['biblio']['additional'] );


            // Информационные технологии
            
            $err[$key2]['data']['it']['errors']['inet'][] = $this->is_empty( $arr['data']['it']['inet'] );
            $err[$key2]['data']['it']['errors']['app'][] = $this->is_empty( $arr['data']['it']['app'] );
            
            
            // Материально-техническое обеспечение
            
            $err[$key2]['data']['mto']['errors']['mto'][] = $this->is_empty( $arr['data']['mto']['mto'] );
            
            
            // Методические рекомендации
            $err[$key2]['data']['guidelines']['errors']['guidelines'][] = 0;  // !!!!


            // Разработчики
            
            $err[$key2]['data']['authors']['errors']['authors'][] = $this->is_empty( $arr['data']['authors']['authors'] );


            // Итого

            $b = array();

            $b[] = $this->total( $err[$key2]['meta'] );
            $err[$key2]['meta']['total'] = $b[array_key_last( $b )];

            $b[] = $this->total( $err[$key2]['data']['content']['target'] );
            $err[$key2]['data']['content']['target']['total'] = $b[array_key_last( $b )];
            
            $b[] = $this->total( $err[$key2]['data']['content']['parts'] );
            $err[$key2]['data']['content']['parts']['total'] = $b[array_key_last( $b )];
            
            $b[] = $this->total( $err[$key2]['data']['content']['indicator'] );
            $err[$key2]['data']['content']['indicator']['total'] = $b[array_key_last( $b )];
            
            $b[] = $this->total( $err[$key2]['data']['evaluations'] );
            $err[$key2]['data']['evaluations']['total'] = $b[array_key_last( $b )];
            
            $b[] = $this->total( $err[$key2]['data']['biblio'] );
            $err[$key2]['data']['biblio']['total'] = $b[array_key_last( $b )];
            
            $b[] = $this->total( $err[$key2]['data']['it'] );
            $err[$key2]['data']['it']['total'] = $b[array_key_last( $b )];
            
            $b[] = $this->total( $err[$key2]['data']['mto'] );
            $err[$key2]['data']['mto']['total'] = $b[array_key_last( $b )];
            
            $b[] = $this->total( $err[$key2]['data']['guidelines'] );
            $err[$key2]['data']['guidelines']['total'] = $b[array_key_last( $b )];
            
            $b[] = $this->total( $err[$key2]['data']['authors'] );
            $err[$key2]['data']['authors']['total'] = $b[array_key_last( $b )];

            $p = 0;
            foreach ( $b as $i ) if ( empty( $i) ) $p++;

            $tree['content']['courses']['clean'][$key2]['percent'] = round( 100 * $p / count( $b ) );
            
        }

        return apply_filters( 'mif_mr_core_opop_make_courses_errors', $err );
    }



    private function get_kaf( $kaf )
    {
        global $tree;

        $index = array();
        
        if ( ! empty( $tree['content']['references']['data']['kaf']['data'][0] ) )
            foreach ( $tree['content']['references']['data']['kaf']['data'][0]['data'] as $item ) 
                $index[ $item['value'] ] = $item['key']; 

        $arr = array();

        foreach ( $kaf as $item )
            $arr[] = ( ! empty( $index[$item] ) ) ? $index[$item] : $item; 

        return $arr;
    }



    private function total( $arr )
    {
        $res = array();
        
        array_walk_recursive( $arr, function( $item ) use ( &$res ) { $res[] = $item; } );
        $res = array_unique( $res );
        $res = array_diff( $res, array( 0 ) );

        return $res;
    }






    private function get_stage( $current_course )
    {
        global $tree;

        if ( empty( $tree['content']['matrix']['data'][$current_course] ) ) return;

        $cmp_arr = $tree['content']['matrix']['data'][$current_course];
        
        $a = array();

        foreach ( $cmp_arr as $cmp ) {

            $a[$cmp] = array( '1' => NULL, '2' => NULL, '3' => NULL );

            foreach ( $tree['content']['courses']['complete'] as $course => $item  ) {

                if ( empty( $tree['content']['matrix']['data'][$course] ) ) continue;

                if ( in_array( $cmp, $tree['content']['matrix']['data'][$course] ) ) {

                    if ( in_array( $item['unit'], array( 'ОД' ) ) ) $a[$cmp]['1'][] = $course;
                    if ( in_array( $item['unit'], array( 'ВД' ) ) ) $a[$cmp]['2'][] = $course;
                    if ( in_array( $item['unit'], array( 'УП', 'ПП', 'НИР' ) ) ) $a[$cmp]['3'][] = $course;

                }

            }

        }

        return $a;
    }




    private function get_prev_next( $current_course )
    {
        global $tree;

        if ( empty( $tree['content']['curriculum']['data'] ) ) return;
        if ( empty( $tree['content']['curriculum']['data'][$current_course]['semesters'] ) ) return;
        if ( empty( $tree['content']['matrix']['data'][$current_course] ) ) return;


        $cmp_arr = $tree['content']['matrix']['data'][$current_course];
        
        $a = array( 'prev' => NULL, 'next' => NULL );
        $courses = array();

        foreach ( $cmp_arr as $cmp )
            foreach ( $tree['content']['matrix']['data'] as $course => $i ) 
                if ( isset( $tree['content']['courses']['complete'][$course] ) && 
                        ! in_array( $tree['content']['courses']['complete'][$course]['unit'], array( 'ЭК', 'ЗЧ', 'ЗЧО' ) ) && in_array( $cmp, $i ) ) $courses[] = $course;
        
        $courses = array_unique( $courses );
        $courses = array_values( $courses );
        
        $semesters = array();
        foreach ( $courses as $course ) {

            if ( isset( $tree['content']['curriculum']['data'][$course]['semesters'] ) )
                $semesters[] = array( 'name' => $course,
                                    'sem' => array_keys( (array) $tree['content']['curriculum']['data'][$course]['semesters'] ) );
    
        }

        foreach ( $semesters as $k => $i ) sort( $semesters[$k]['sem'] );
        
        $cc = array_keys( $tree['content']['curriculum']['data'][$current_course]['semesters'] );
        sort($cc);
        
        foreach ( $courses as $key => $course )
            if ( isset( $semesters[$key]['sem'][0] ) && $semesters[$key]['sem'][0] < $cc[0] ) $a['prev'][] = $course;
        
        foreach ( $courses as $key => $course ) 
            if ( isset( $semesters[$key]['sem'] ) && $semesters[$key]['sem'][array_key_last($semesters[$key]['sem'])] > $cc[array_key_last($cc)] ) $a['next'][] = $course; 
 
        return $a;
    }




    private function is_empty( &$a ) 
    {
        return empty( $a ) ? 1 : 0;
    }



    private function get_hours_total( $a ) 
    {
        $b = array( 'lec' => 0, 'lab' => 0, 'prac' => 0, 'srs' => 0, 'exam' => 0 );
        foreach ( $a as $i ) foreach ( $i as $k => $i2 ) $b[$k] += $i2; 

        return $b;
    }



    private function get_evaluations( $d ) 
    {
        if ( empty( $d['evaluations'] ) ) return;
        
        $a = array();
        foreach ( $d['evaluations'] as $i ) foreach( (array) $i['data'] as $i2 ) $a[] = $i2['name'];
        $a = array_unique( $a );
        sort( $a );
        
        return $a;
    }




    private function get_outcomes( $d, $k = 'z' ) 
    {
        if ( empty( $d['content']['parts'] ) ) return;
        
        $a = array();
        foreach ( $d['content']['parts'] as $i ) foreach( (array) $i['outcomes'][$k] as $i2 ) $a[] = trim( $i2, ',.;: ');
        $a = array_unique( $a );

        return $a;
    }




    private function get_exam( $a, $type = 's' ) 
    {
        ksort( $a );

        $b = array();

        foreach ( $a as $k => $i ) {
            $e = ( isset( $i['att'] ) ) ? ' (' . implode( ', ', $i['att'] ) . ')' : '';
            $b[$k] = $k . $e;
        }

        return ( $type == 's' ) ? implode( ', ', $b ) : $b;
    }


    private function get_exam_stat( $a ) 
    {
        $b = array();

        foreach ( $a as $i ) 
            if ( isset( $i['att'] ) ) $b = array_merge( $b, $i['att'] );

        $b = array_unique( $b );
        sort( $b );

        if ( empty( $b ) ) $b[] = 'нет'; 

        return implode( ', ', $b );
    }




    private function get_semesters_stat( $a ) 
    {
        $b = array();

        foreach ( $a as $k => $i ) {

            if ( isset( $i['att'] ) ) unset( $i['att'] );
            $b[$k] = array( 'hours' => array_sum( $i ), 'hours_ze' => array_sum( $i ) / 36 );

        }

        return $b;
    }



    private function get_hours_z( $a ) 
    {
        if ( isset( $a['att'] ) ) unset( $a['att'] );
        return array_sum( $a );
    }


    
    private function get_hours_ze( $a ) 
    {
        if ( isset( $a['att'] ) ) unset( $a['att'] );
        return array_sum( $a ) / 36;
    }




    private function get_hours_raw( $a ) 
    {
        if ( isset( $a['att'] ) ) unset( $a['att'] );
        return implode( ', ', $a );
    }




    private function get_part_hours( $ht, $d ) 
    {

        $hours_arr = array();
        $hours_arr[0] = array( 'lec' => 0, 'lab' => 0, 'prac' => 0, 'srs' => 0, 'exam' => 0 );

        $hs = array( 'lec' => 0, 'lab' => 0, 'prac' => 0, 'srs' => 0, 'exam' => 0 );
        $hf = array( 'lec' => 0, 'lab' => 0, 'prac' => 0, 'srs' => 0, 'exam' => 0 );
        $hd = array();

        foreach ( $d as $k => $i ) foreach ( $i['hours'] as $k2 => $i2 ) $hs[$k2] += $i2;
        foreach ( $d as $k => $i ) foreach ( $i['hours'] as $k2 => $i2 ) $hours_arr[$k][$k2] = ( $hs[$k2] !== 0 ) ? floor( $i2 * $ht[$k2] / $hs[$k2] ) : 0;
        foreach ( $hours_arr as $k => $i ) foreach ( $i as $k2 => $i2 ) $hf[$k2] += $i2;
        foreach ( $hf as $k => $i ) $hd[$k] = $ht[$k] - $hf[$k];
        foreach ( $hd as $k => $i ) $hours_arr[0][$k] += $i; 

        return $hours_arr;

    }

   
}

?>