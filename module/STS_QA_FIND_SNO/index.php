<?php
include "../initial.php";
$temp = new ReplaceHtml("../../template/STS_QA_FIND_SNO/index.html");
echo $temp->getReplace();
sqlsrv_close($ConnSL);
