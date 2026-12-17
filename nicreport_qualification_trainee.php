<?php
$query_0 = "select count(*) as nb from qualification_trainee where LastOperation != 'D';";
$stats_config = array(
            "FOOTER_TITLES" => true,
            "FOOTER_SUM" => true,
            "SHOW_PIE" => "FOOTER",
            "ROW_SUM" => true,
            "COL_SUM" => true,
            "GROUP_SEP" => ".",
            
            "DISPLAY_COLS" => array(
                "nb" => array("COLUMN" => "nb", "SHOW-NAME" => "nb", "ROW_SUM" => true, "COL_SUM" => true),
            ),


            "FORMULA_COLS" => array(
                
            ),


        );

$header_trad0 = [];        
$header_trad0["nb"] = "عدد الطلاب";

$out_scr .= "<h1>عدد طلاب الدورات التأهيلية</h1><br>";
$out_scr .= AfwSimpleStatsHelper::genereSimpleStatsHtml("nic3pt", $query_0, $header_trad0);
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$query_0 = "select substr(registration_date,1,4) as year, count(*) as nb from qualification_trainee where LastOperation != 'D' group by substr(registration_date,1,4);";
$stats_config = array(
            "FOOTER_TITLES" => true,
            "FOOTER_SUM" => true,
            "SHOW_PIE" => "FOOTER",
            "ROW_SUM" => true,
            "COL_SUM" => true,
            "GROUP_SEP" => ".",
            "GROUP_COLS" => array(
                0 => array("COLUMN" => "year", "DISPLAY-FORMAT" => "val", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
            ),
            
            "DISPLAY_COLS" => array(
                "nb" => array("COLUMN" => "nb", "SHOW-NAME" => "nb", "ROW_SUM" => true, "COL_SUM" => true),
            ),


            "FORMULA_COLS" => array(
                
            ),


        );

$header_trad0 = [];        

$header_trad0["year"] = "السنة";
$header_trad0["nb"] = "عدد الطلاب";

$out_scr .= "<h1>عدد طلاب الدورات التأهيلية حسب سنة التسجيل</h1><br>";
$out_scr .= AfwSimpleStatsHelper::genereSimpleStatsHtml("nic3pt", $query_0, $header_trad0);
