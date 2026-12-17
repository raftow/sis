<?php
$query_0 = "select rating, count(*) as nb from diploma_exam_attempt where LastOperation != 'D' group by rating;";
$stats_config = array(
            "FOOTER_TITLES" => true,
            "FOOTER_SUM" => true,
            "SHOW_PIE" => "FOOTER",
            "ROW_SUM" => true,
            "COL_SUM" => true,
            "GROUP_SEP" => ".",
            "GROUP_COLS" => array(
                0 => array("COLUMN" => "rating", "DISPLAY-FORMAT" => "val", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
            ),
            
            "DISPLAY_COLS" => array(
                "nb" => array("COLUMN" => "nb", "SHOW-NAME" => "nb", "ROW_SUM" => true, "COL_SUM" => true),
            ),


            "FORMULA_COLS" => array(
                
            ),


        );

$header_trad0 = [];        

$header_trad0["rating"] = "الدرجة";
$header_trad0["nb"] = "عدد الطلاب";

$out_scr .= "<h1>نتائج الاختبارات للدبلوم حسب الدرجة</h1><br>";
$out_scr .= AfwSimpleStatsHelper::genereSimpleStatsHtml("nic3pt", $query_0, $header_trad0);
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$query_0 = "select substr(test_date,1,4) as year, count(*) as nb from diploma_exam_attempt where LastOperation != 'D' group by substr(test_date,1,4) order by substr(test_date,1,4) asc;";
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

$out_scr .= "<h1>نتائج الاختبارات للدبلوم حسب السنة</h1><br>";
$out_scr .= AfwSimpleStatsHelper::genereSimpleStatsHtml("nic3pt", $query_0, $header_trad0);
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$query_1 = "select rating, substr(test_date,1,4) as year, count(*) as nb from diploma_exam_attempt where LastOperation != 'D' group by rating, substr(test_date,1,4) order by substr(test_date,1,4) asc;";
$stats_config = array(
            "FOOTER_TITLES" => true,
            "FOOTER_SUM" => true,
            "SHOW_PIE" => "FOOTER",
            "ROW_SUM" => true,
            "COL_SUM" => true,
            "GROUP_SEP" => ".",
            "GROUP_COLS" => array(
                0 => array("COLUMN" => "year", "DISPLAY-FORMAT" => "val", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
                1 => array("COLUMN" => "rating", "DISPLAY-FORMAT" => "val", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
                
            ),
            "CROSS_STATS_COLS" => ["row" => "year", "col" => "rating", "val" => 'nb'],

            "DISPLAY_COLS" => array(
                "nb" => array("COLUMN" => "nb", "SHOW-NAME" => "nb", "ROW_SUM" => true, "COL_SUM" => true),
            ),


            "FORMULA_COLS" => array(
                
            ),


        );



// $header_trad["nb"] = "عدد الطلاب";
// $header_trad["rating"] = "الدرجة";
$header_trad["year"] = "السنة";

$answerTableArr = [];


$answerTableArr["rating"]["جيد"] = "جيد";
$answerTableArr["rating"]["ممتاز"] = "ممتاز";
$answerTableArr["rating"]["جيد جدا"] = "جيد جدا";
$answerTableArr["rating"]["مقبول"] = "مقبول";
$answerTableArr["rating"]["غير محدد"] = "غير محدد";
$answerTableArr["rating"]["راسب"] = "راسب";
$answerTableArr["rating"]["---"] = "---";

for($yy=2000; $yy<=2026; $yy++) {
        $answerTableArr["year"][$yy] = "سنة ".$yy;
}
$out_scr .="<h1>نتائج الاختبارات للدبلوم عبر السنوات</h1><br>";
$out_scr .= AfwSimpleStatsHelper::genereCrossStatsHtml("nic3pt", $query_1, "deacross", $stats_config, $header_trad, [], $answerTableArr);