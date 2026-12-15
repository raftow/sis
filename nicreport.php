<?php
/**
 * @var string $out_scr
 * @var string $tb
 */
$file_dir_name = dirname(__FILE__);
if(!$tb) $tb = "diploma_exam_attempt";
require_once("$file_dir_name/../config/global_config.php");


$out_scr .= "<div class='qfilter col-sm-10 col-md-10 pb10'><h1>إحصائيات بيانات التدريب الأهلي التي سيتم ارسالها إلى بحيرة البيانات الوطنية</h1></div>";

include("nicreport_$tb.php");

?>