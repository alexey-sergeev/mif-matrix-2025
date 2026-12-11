<?php

//
// Загрузка файлов с Matrix
// 
//


defined( 'ABSPATH' ) || exit;



class mif_mr_helper_download_ajax extends mif_mr_download {  

    
    function __construct()
    {

        parent::__construct();

    }




    function force_download()
    {
        global $tree;

        $item = sanitize_key( $_REQUEST['download'] );
        
        $out = '';

        
        // docx

        if ( preg_match( '/^docx-/', $item ) ) {
            
            preg_match( '/(^docx-)(.*)/', $item, $a );
            $type = $a[2];

            $dir = $this->get_home_dir( $type );

            
            // Аннотация, Программа, Фонд оценочных средств дисциплины и д.р.

            if ( preg_match( '/^b.*/', $type ) ) {
                
                foreach ( $tree['content']['courses']['clean'] as $course ) {
                    
                    if ( ! empty( $tree['content']['templates']['data']['templates']['index_by_place'][$type][$course['unit']] ) ) {

                        $item = $tree['content']['templates']['data']['templates']['index_by_place'][$type][$course['unit']];
                        // $file = $course['name'] . ' (' . mb_strtolower( $item['name'] ) . ').docx';
                        $file = mif_mr_functions::mb_substr( $course['name'], 90 ) . ' (' . mb_strtolower( $item['name'] ) . ').docx';
                        
                        $m = new mif_mr_docx_program( $item['path'] );
                        $m->arr_to_docx( $course, $dir . '/' . $file );

                    }
                    
                }
                
            }


            // Паспорта и программы формирования компетенций

            if ( $type === 'a' ) {

                foreach ( $tree['content']['competencies']['data'] as $name => $data ) {

                    if ( ! empty( $tree['content']['templates']['data']['templates']['index_by_slug']['passport'] ) ) {

                        $blank = $tree['content']['templates']['data']['templates']['index_by_slug']['passport']['path'];
                        $file = $name . ' (паспорт компетенции).docx';
                        
                        $m = new mif_mr_docx_program( $blank );
                        $m->arr_to_docx_passport( $data, $dir . '/' . $file );

                    }
                



                }

            
            }


            $names = apply_filters( 'mif-mr-download-panel-names', mif_mr_functions::get_download_panel_names() );
            $name_zip = $tree['main']['title'] . ' (' . mb_strtolower( $names[$type] ) . ').zip';

            $name_zip = $this->make_zip( $dir, $name_zip );

            $out .= mif_mr_opop_core::get_opop_url() . '?download=zip&type=' . $type;

        }

        // p($tree);

        // x-tpl

        if ( $item === 'x-tpl' ) {
            
            $blank = mif_mr_opop_make::get_blank();
            $dir = $this->get_home_dir( 'x-tpl' );

            foreach ( $tree['content']['courses']['clean'] as $course ) {
                
                if ( in_array( $course['unit'], mif_mr_opop_make::not_making() ) ) continue;
                    
                // p($course);
                // if ( empty( $arr2['name'] ) && isset( $_REQUEST['name'] ) ) $arr2['name'] = sanitize_text_field( $_REQUEST['name'] );
                // if ( empty( $arr2['data'] ) && isset( $_REQUEST['name'] ) ) $arr2['data'] = array('data'=>array()); // !!!!

                // $arr['name'] .= $arr2['name'] . ' (шаблон дисциплины).xlsx';
                
                // $file = $course['name'] . ' (шаблон дисциплины).xlsx';
                $file = mif_mr_functions::mb_substr( $course['name'], 100 ) . ' (шаблон дисциплины).xlsx';
               
                $m = new mif_mr_xlsx_tpl( $blank );
                $arr['path'] = $m->arr_to_xlsx( $course, $dir . '/' . $file );

            }

            
            $name_zip = $tree['main']['title'] . ' (шаблоны дисциплин).zip';
            $name_zip = $this->make_zip( $dir, $name_zip );
            
            $out .= mif_mr_opop_core::get_opop_url() . '?download=zip&type=x-tpl';

        }



        
     
        
        
        return $out;
    }




    public function make_zip( $dir, $name_zip = '' )
    {
        if ( empty( $name_zip ) ) $name_zip = array_pop( explode( '/', $dir ) ) . '.zip';

        $files = scandir( $dir );
        $files = array_diff( $files, array( '.', '..' ) );
        // foreach ( $files as $k => $f ) if ( ! preg_match( '/.*.docx$/', $f ) ) unset( $files[$k] );
        foreach ( $files as $k => $f ) if ( preg_match( '/.*.zip$/', $f ) ) unset( $files[$k] );

        $zip = new ZipArchive();

        if ( $zip->open( $dir . '/' . $name_zip, ZipArchive::CREATE | ZipArchive::OVERWRITE ) ) {

            foreach ( $files as $f ) $zip->addFile( $dir . '/' . $f, $f );
            $zip->close();

        } else {

            p( 'Ошибка создания архива (27111): ' . $zip->getStatusString() );

        }

        foreach ( $files as $f ) unlink( $dir . '/' . $f );

        return $name_zip;
    }



}

?>