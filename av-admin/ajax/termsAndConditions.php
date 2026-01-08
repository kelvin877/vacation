<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/av-admin/includes/config.php');

if ($_POST['Action'] == 'Update') {
    $tcID   =   !empty($_POST['TCID']) ? $_POST['TCID'] : NULL;
    if (!empty($tcID)) {
        $oldTC  =   $object->getTC($tcID);
        if ($oldTC['TCOrder'] < $_POST['TCOrder']) {
            $result =   $object->run("SELECT * FROM terms_conditions WHERE TCCategory = '" . $_POST['TCCategory'] . "' AND TCOrder > " . $oldTC['TCOrder'] . " AND TCOrder <= " . $_POST['TCOrder'] . " AND TCID != '$tcID'");
            foreach ($result as $value) {
                // $object->update("terms_conditions", array('TCOrder' => $value['TCOrder'] - 1), "TCID = '" . $value['TCID'] . "'");
                $object->run("UPDATE terms_conditions SET TCOrder = '" . ($value['TCOrder'] - 1) . "' WHERE TCID = '" . $value['TCID'] . "'");
            }
        }
        else if ($oldTC['TCOrder'] > $_POST['TCOrder']) {
            $result =   $object->run("SELECT * FROM terms_conditions WHERE TCCategory = '" . $_POST['TCCategory'] . "' AND TCOrder >= " . $_POST['TCOrder'] . " AND TCOrder < " . $oldTC['TCOrder'] . " AND TCID != '$tcID'");
            foreach ($result as $value) {
                // $object->update("terms_conditions", array('TCOrder' => $value['TCOrder'] + 1), "TCID = '" . $value['TCID'] . "'");
                $object->run("UPDATE terms_conditions SET TCOrder = '" . ($value['TCOrder'] + 1) . "' WHERE TCID = '" . $value['TCID'] . "'");
            }
        }
    }
    else {
        $tcID   =   $object->getLastInsertId();
        $result =   $object->run("SELECT * FROM terms_conditions WHERE TCCategory = '" . $_POST['TCCategory'] . "' AND TCOrder >= " . $_POST['TCOrder'] . " AND TCID != '$tcID'");
        if (count($result) > 0) {
            foreach ($result as $value) {
                // $object->update("terms_conditions", array('TCOrder' => $value['TCOrder'] + 1), "TCID = '" . $value['TCID'] . "'");
                $object->run("UPDATE terms_conditions SET TCorder = '" . ($value['TCOrder'] + 1) . "' WHERE TCID = '" . $value['TCID'] . "'");
            }
        }
    }

    $update =   array(
        'TCOrder'       =>  $_POST['TCOrder'],
        'TCQuestion'    =>  trim($_POST['TCQuestion']),
        'TCContent'     =>  trim($_POST['TCContent']),
        'TCCategory'    =>  $_POST['TCCategory'],
        'Modifiedby'    =>  $_POST['ModifiedBy']
    );
    
    $result =   $object->updateTC($update, $tcID);
    if (is_null($result)) {
        echo json_encode(true);
    }
    else {
        echo json_encode(false);
    }
}
else if ($_POST['Action'] == 'Delete') {
    $termsCount =   intval($object->run("SELECT COUNT(*) FROM terms_conditions WHERE TCCategory = '" . $_POST['TCCategory'] . "'")[0]['COUNT(*)']);
    if (is_null($object->deleteTC($_POST['TCID']))) {
        if ($_POST['TCOrder'] > 0 && $_POST['TCOrder'] < $termsCount) {
            $result =   $object->run("SELECT * FROM terms_conditions WHERE TCCategory = '" . $_POST['TCCategory'] . "' AND TCOrder > " . $_POST['TCOrder']);
            foreach ($result as $value) {
                $object->run("UPDATE terms_conditions SET TCOrder = '" . ($value['TCOrder'] - 1) . "' WHERE TCID = '" . $value['TCID'] . "'");
            }
        }
        echo json_encode(true);
    }
    else {
        echo json_encode(false);
    }
}
?>