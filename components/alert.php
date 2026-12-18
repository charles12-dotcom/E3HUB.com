<?php
if (!function_exists('_render_alert_messages')) {
    function _render_alert_messages($messages, $title, $icon) {
        if (empty($messages)) return;
        if (!is_array($messages)) {
            $messages = [$messages];
        }
        foreach ($messages as $message) {
            $title_js = json_encode($title, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
            $message_js = json_encode($message, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
            $icon_js = json_encode($icon, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
            echo '<script>(function() {
                var retries = 0;
                function showAlert() {
                    if (typeof swal === "function") {
                        swal(' . $title_js . ', ' . $message_js . ', ' . $icon_js . ');
                    } else if (retries < 20) {
                        retries++;
                        setTimeout(showAlert, 50);
                    } else {
                        window.alert(' . $message_js . ');
                    }
                }
                if (document.readyState === "loading") {
                    document.addEventListener("DOMContentLoaded", showAlert);
                } else {
                    showAlert();
                }
            })();</script>';
        }
    }
}

// prevent running twice when the file is included multiple times in one request
if (empty($GLOBALS['__alerts_rendered'])) {
    if (!empty($success_msg)) {
        _render_alert_messages($success_msg, 'Success!', 'success');
    }
    if (!empty($warning_msg)) {
        _render_alert_messages($warning_msg, 'Warning!', 'warning');
    }
    if (!empty($info_msg)) {
        _render_alert_messages($info_msg, 'Info', 'info');
    }
    if (!empty($error_msg)) {
        _render_alert_messages($error_msg, 'Error!', 'error');
    }
    $GLOBALS['__alerts_rendered'] = true;
}

?>