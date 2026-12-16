<?php
$query_0 = "select count(*) as nb from development_training_plan where LastOperation != 'D'";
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

$header_trad0["nb"] = "عدد الدورات التطويرية المنفذة";

$out_scr .= "<h1>إحصائية عدد الدورات التطويرية المنفذة</h1><br>";
$out_scr .= AfwSimpleStatsHelper::genereSimpleStatsHtml("nic3pt", $query_0, $header_trad0);
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$query_0 = "select r.name_ar as region_name, count(*) as nb from development_training_plan dp
                    left join institute i on i.institute_code = dp.institute_code
                    left join region r on r.code = i.region_code
            where dp.LastOperation != 'D' 
              group by r.name_ar;";
$stats_config = array(
            "FOOTER_TITLES" => true,
            "FOOTER_SUM" => true,
            "SHOW_PIE" => "FOOTER",
            "ROW_SUM" => true,
            "COL_SUM" => true,
            "GROUP_SEP" => ".",
            "GROUP_COLS" => array(
                0 => array("COLUMN" => "region_name", "DISPLAY-FORMAT" => "val", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
            ),
            
            "DISPLAY_COLS" => array(
                "nb" => array("COLUMN" => "nb", "SHOW-NAME" => "nb", "ROW_SUM" => true, "COL_SUM" => true),
            ),


            "FORMULA_COLS" => array(
                
            ),


        );

$header_trad0 = [];        

$header_trad0["region_name"] = "المنطقة";
$header_trad0["nb"] = "عدد الدورات التطويرية المنفذة";

$out_scr .= "<h1>إحصائيات عدد الدورات التطويرية المنفذة حسب المنطقة</h1><br>";
$out_scr .= AfwSimpleStatsHelper::genereSimpleStatsHtml("nic3pt", $query_0, $header_trad0);

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/*$query_1 = "select rating, substr(test_date,1,4) as year, count(*) as nb from diploma_exam_attempt where LastOperation != 'D' group by rating, substr(test_date,1,4);";
$stats_config = array(
            "FOOTER_TITLES" => true,
            "FOOTER_SUM" => true,
            "SHOW_PIE" => "FOOTER",
            "ROW_SUM" => true,
            "COL_SUM" => true,
            "GROUP_SEP" => ".",
            "GROUP_COLS" => array(
                0 => array("COLUMN" => "rating", "DISPLAY-FORMAT" => "val", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
                1 => array("COLUMN" => "year", "DISPLAY-FORMAT" => "val", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
            ),
            "CROSS_STATS_COLS" => ["row" => "rating", "col" => "year", "val" => 'nb'],

            "DISPLAY_COLS" => array(
                "nb" => array("COLUMN" => "nb", "SHOW-NAME" => "nb", "ROW_SUM" => true, "COL_SUM" => true),
            ),


            "FORMULA_COLS" => array(
                
            ),


        );



// $header_trad["nb"] = "عدد الطلاب";
$header_trad["rating"] = "الدرجة";
// $header_trad["year"] = "السنة";

$answerTableArr = [];

for($yy=2000; $yy<=2026; $yy++) {
        $answerTableArr["year"][$yy] = "سنة ".$yy;
}
$out_scr .="<h1>نتائج الاختبارات للدبلوم عبر السنوات</h1><br>";
$out_scr .= AfwSimpleStatsHelper::genereCrossStatsHtml("nic3pt", $query_1, "deacross", $stats_config, $header_trad, [], $answerTableArr);
*/