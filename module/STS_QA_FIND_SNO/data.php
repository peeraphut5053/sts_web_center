<?php

foreach ($_GET as $key => $value) {
    ${$key} = trim($value);
}
foreach ($_POST as $key => $value) {
    ${$key} = trim($value);
}

include "../../initial.php";

$load = isset($load) ? $load : '';

if ($load === 'ajax') {
    $invStart = isset($invStart) ? $invStart : '';
    $invEnd = isset($invEnd) ? $invEnd : '';
    $dateStart = isset($dateStart) ? $dateStart : '';
    $dateEnd = isset($dateEnd) ? $dateEnd : '';
    $poNum = isset($poNum) ? $poNum : '';

    $CallModel = new CallModel();
    $CallModel->SyteLine_Models();
    $qcModel = new QcTestLab();
    $qcModel->setConn($ConnSL);

    $rows = $qcModel->FindExportCoilSNO($invStart, $invEnd, $dateStart, $dateEnd, $poNum);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($rows);
}

sqlsrv_close($ConnSL);
