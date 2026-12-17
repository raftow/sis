<?php
$query_0 = "select status, count(*) as nb from diploma_trainee where LastOperation != 'D' group by status;";
$stats_config = array(
            "FOOTER_TITLES" => true,
            "FOOTER_SUM" => true,
            "SHOW_PIE" => "FOOTER",
            "ROW_SUM" => true,
            "COL_SUM" => true,
            "GROUP_SEP" => ".",
            "GROUP_COLS" => array(
                0 => array("COLUMN" => "status", "DISPLAY-FORMAT" => "decode", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
            ),
            
            "DISPLAY_COLS" => array(
                "nb" => array("COLUMN" => "nb", "SHOW-NAME" => "nb", "ROW_SUM" => true, "COL_SUM" => true),
            ),


            "FORMULA_COLS" => array(
                
            ),


        );

$header_trad0 = [];        

$header_trad0["status"] = "الحالة الأكاديمية";
$header_trad0["nb"] = "عدد الطلاب";

$out_scr .= "<h1>عدد طلاب الدبلوم حسب الحالة الأكاديمية</h1><br>";
$out_scr .= AfwSimpleStatsHelper::genereSimpleStatsHtml("nic3pt", $query_0, $header_trad0);
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$query_0 = "select substr(reg_date,1,4) as year, count(*) as nb from diploma_trainee where LastOperation != 'D' group by substr(reg_date,1,4);";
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

$header_trad0["year"] = "سنة التسجيل";
$header_trad0["nb"] = "عدد الطلاب";

$out_scr .= "<h1>عدد طلاب الدبلوم حسب سنة التسجيل</h1><br>";
$out_scr .= AfwSimpleStatsHelper::genereSimpleStatsHtml("nic3pt", $query_0, $header_trad0);
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$query_1 = "select status, substr(reg_date,1,4) as year, count(*) as nb from diploma_trainee where LastOperation != 'D' group by status, substr(reg_date,1,4);";
$stats_config = array(
            "FOOTER_TITLES" => true,
            "FOOTER_SUM" => true,
            "SHOW_PIE" => "FOOTER",
            "ROW_SUM" => true,
            "COL_SUM" => true,
            "GROUP_SEP" => ".",
            "GROUP_COLS" => array(
                
                0 => array("COLUMN" => "year", "DISPLAY-FORMAT" => "val", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
                1 => array("COLUMN" => "status", "DISPLAY-FORMAT" => "val", "FOOTER_SUM_TITLE" => "الإجمــالـي"),
            ),
            "CROSS_STATS_COLS" => ["row" => "year", "col" => "status", "val" => 'nb'],

            "DISPLAY_COLS" => array(
                "nb" => array("COLUMN" => "nb", "SHOW-NAME" => "nb", "ROW_SUM" => true, "COL_SUM" => true),
            ),


            "FORMULA_COLS" => array(
                
            ),


        );



// $header_trad["nb"] = "عدد الطلاب";
// $header_trad["status"] = "الحالة الأكاديمية";
$header_trad["year"] = "سنة التسجيل";


$answerTableArr = [];

$answerTableArr["status"]["terminated"] = "مُنهى - terminated";
$answerTableArr["status"]["transferred"] = "منقول - transferred";
$answerTableArr["status"]["continuous"] = "مستمر";
$answerTableArr["status"]["graduated"] = "متخرّج";




for($yy=2000; $yy<=2026; $yy++) {
        $answerTableArr["year"][$yy] = "سنة ".$yy;
}
$out_scr .="<h1>عدد طلاب الدبلوم بحسب الحالة الأكاديمية وسنة التسجيل</h1><br>";
$out_scr .= AfwSimpleStatsHelper::genereCrossStatsHtml("nic3pt", $query_1, "deacross", $stats_config, $header_trad, [], $answerTableArr);