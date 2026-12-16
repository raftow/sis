<?php
$query_0 = "select count(*) as nb from diploma_plan where LastOperation != 'D' ";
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

$header_trad0["nb"] = "عدد خطط الدبلوم";

$out_scr .= "<h1>إحصائية عدد خطط الدبلوم</h1><br>";
$out_scr .= AfwSimpleStatsHelper::genereSimpleStatsHtml("nic3pt", $query_0, $header_trad0);
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$query_0 = "select diploma_type, count(*) as nb from diploma_plan dp where LastOperation != 'D' 
              group by diploma_type;";
$stats_config = array(
            "FOOTER_TITLES" => true,
            "FOOTER_SUM" => true,
            "SHOW_PIE" => "FOOTER",
            "ROW_SUM" => true,
            "COL_SUM" => true,
            "GROUP_SEP" => ".",
            "GROUP_COLS" => array(
                0 => array("COLUMN" => "diploma_type", "DISPLAY-FORMAT" => "val", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
            ),
            
            "DISPLAY_COLS" => array(
                "nb" => array("COLUMN" => "nb", "SHOW-NAME" => "nb", "ROW_SUM" => true, "COL_SUM" => true),
            ),


            "FORMULA_COLS" => array(
                
            ),


        );

$header_trad0 = [];        

$header_trad0["diploma_type"] = "نوع الدبلوم";
$header_trad0["nb"] = "عدد خطط الدبلوم";

$out_scr .= "<h1>إحصائيات عدد خطط الدبلوم حسب نوع الدبلوم</h1><br>";
$out_scr .= AfwSimpleStatsHelper::genereSimpleStatsHtml("nic3pt", $query_0, $header_trad0);
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

$query_0 = "select duration, count(*) as nb from diploma_plan dp where LastOperation != 'D' 
              group by duration;";
$stats_config = array(
            "FOOTER_TITLES" => true,
            "FOOTER_SUM" => true,
            "SHOW_PIE" => "FOOTER",
            "ROW_SUM" => true,
            "COL_SUM" => true,
            "GROUP_SEP" => ".",
            "GROUP_COLS" => array(
                0 => array("COLUMN" => "duration", "DISPLAY-FORMAT" => "val", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
            ),
            
            "DISPLAY_COLS" => array(
                "nb" => array("COLUMN" => "nb", "SHOW-NAME" => "nb", "ROW_SUM" => true, "COL_SUM" => true),
            ),


            "FORMULA_COLS" => array(
                
            ),


        );

$header_trad0 = [];        

$header_trad0["duration"] = "مدة الدبلوم بالسنة";
$header_trad0["nb"] = "عدد خطط الدبلوم";

$out_scr .= "<h1>إحصائيات عدد خطط الدبلوم حسب مدة الدبلوم</h1><br>";
$out_scr .= AfwSimpleStatsHelper::genereSimpleStatsHtml("nic3pt", $query_0, $header_trad0);
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$query_1 = "select duration, diploma_type, count(*) as nb from diploma_plan where LastOperation != 'D' 
 group by duration, diploma_type;";
$stats_config = array(
            "FOOTER_TITLES" => true,
            "FOOTER_SUM" => true,
            "SHOW_PIE" => "FOOTER",
            "ROW_SUM" => true,
            "COL_SUM" => true,
            "GROUP_SEP" => ".",
            "GROUP_COLS" => array(
                0 => array("COLUMN" => "duration", "DISPLAY-FORMAT" => "val", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
                1 => array("COLUMN" => "diploma_type", "DISPLAY-FORMAT" => "val", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
            ),
            "CROSS_STATS_COLS" => ["row" => "duration", "col" => "diploma_type", "val" => 'nb'],

            "DISPLAY_COLS" => array(
                "nb" => array("COLUMN" => "nb", "SHOW-NAME" => "nb", "ROW_SUM" => true, "COL_SUM" => true),
            ),


            "FORMULA_COLS" => array(
                
            ),


        );

$header_trad["duration"] = "مدة الدبلوم بالسنة";
// $header_trad["diploma_type"] = "نوع الدبلوم";

$answerTableArr = [];
$periodArr = [1, 1.5, 2.5];

foreach($periodArr as $period) {
    $answerTableArr["duration"][$period] = $period." سنة";
}

$answerTableArr["diploma_type"]["برنامج تأهيلي"] = "برنامج تأهيلي";
$answerTableArr["diploma_type"]["دبلوم مشارك"] = "دبلوم مشارك";
$answerTableArr["diploma_type"]["دبلوم"] = "دبلوم";

$out_scr .="<h1> عدد خطط الدبلوم حسب المدة ونوع الدبلوم</h1><br>";
$out_scr .= AfwSimpleStatsHelper::genereCrossStatsHtml("nic3pt", $query_1, "dpcross", $stats_config, $header_trad, [], $answerTableArr);
