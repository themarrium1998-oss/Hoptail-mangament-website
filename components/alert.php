<?php

if (isset($success_message))0 {
    foreach ($success_message as $success_message) {
        echo '<script>swal("'.$sucess_message.'", "", "success_message");</script>';
    }
}

    if (isset($warning_message)) {
        foreach ($warning_message as $warning_message) {
            echo '<script>swal("'.$warning_message.'", "", "warning");</script>';
        }
}
    if (isset($info_message)) {
        foreach ($info_message as $info_message) {
            echo '<script>swal("'.$info_message.'", "", "info");</script>';
                }
            }
    if (isset($error_message)) {
        foreach ($error_message as $error_message) {
            echo '<script>swal("'.$error_message.'", "", "error");</script>';
            }
}
?>