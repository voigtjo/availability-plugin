<?php
defined('ABSPATH') or die('Kein Zugriff erlaubt.');

function acal_render_admin_page() {
    add_filter('admin_body_class', function($classes) {
        return "$classes admin-page";
    });

    $weekday_labels = ['Montag','Dienstag','Mittwoch','Donnerstag','Freitag','Samstag','Sonntag'];
    $weekday_options = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
    $closed_days = get_option('acal_closed_weekdays', []);
    $frontend_weeks = intval(get_option('acal_weeks', 2));
    $backend_weeks = 10;

    // 🔄 Einstellungen speichern
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['acal_closed_weekdays'])) {
            update_option('acal_closed_weekdays', array_map('sanitize_text_field', $_POST['acal_closed_weekdays']));
            echo '<div class="updated"><p>Ruhetage gespeichert.</p></div>';
        } else {
            update_option('acal_closed_weekdays', []);
        }

        if (isset($_POST['acal_weeks'])) {
            update_option('acal_weeks', intval($_POST['acal_weeks']));
            echo '<div class="updated"><p>Wochenanzahl gespeichert.</p></div>';
        }

        // Reload nach POST
        $closed_days = get_option('acal_closed_weekdays', []);
        $frontend_weeks = intval(get_option('acal_weeks', 2));
    }

    echo '<div class="wrap">';
    echo '<h1>Verfügbarkeitskalender</h1>';

    // 🔧 Formular für Einstellungen
    echo '<form method="post">';
    echo '<label><strong>Ruhetage:</strong></label><br>';
    foreach ($weekday_options as $i => $wd) {
        $checked = in_array($wd, $closed_days) ? 'checked' : '';
        echo '<label style="margin-right:10px;"><input type="checkbox" name="acal_closed_weekdays[]" value="' . esc_attr($wd) . '" ' . $checked . '> ' . esc_html($weekday_labels[$i]) . '</label>';
    }

    echo '<br><br><label for="acal_weeks"><strong>Wieviele Wochen im Frontend anzeigen?</strong></label><br>';
    echo '<select name="acal_weeks">';
    for ($i = 0; $i <= 10; $i++) {
        $selected = ($frontend_weeks === $i) ? 'selected' : '';
        echo "<option value='$i' $selected>$i Woche(n)</option>";
    }
    echo '</select><br><br>';
    echo '<input type="submit" class="button button-primary" value="Einstellungen speichern">';
    echo '</form>';

    // 🗓 Kalenderanzeige
    echo '<div class="availability-admin">';
    echo '<table class="widefat fixed striped">';
    echo '<thead><tr>';
    foreach ($weekday_labels as $label) {
        echo '<th>' . esc_html($label) . '</th>';
    }
    echo '</tr></thead><tbody>';

    $today = strtotime('today');
    $start_of_week = strtotime('monday this week', $today);

    for ($w = 0; $w < $backend_weeks; $w++) {
        $week_row = array_fill(0, 7, '<td></td>');

        for ($d = 0; $d < 7; $d++) {
            $timestamp = strtotime("+$d days", strtotime("+$w weeks", $start_of_week));
            $date = date('Y-m-d', $timestamp);
            $weekday = date('l', $timestamp);
            $weekday_index = date('w', $timestamp); // 0 = Sonntag
            $index = ($weekday_index == 0) ? 6 : $weekday_index - 1;

            $status = acal_get_day_status($date) ?: 'available';
            $note = acal_get_day_note($date);
            $is_closed = in_array($weekday, $closed_days);
            $is_today = ($date === date('Y-m-d'));
            $is_past = $timestamp < strtotime(date('Y-m-d'));

            $display_status = $is_closed ? 'Ruhetag' : ($status === 'closed' ? 'geschlossen' : 'offen');
            $color_class = $is_closed || $status === 'closed' ? 'vk-unavailable' : 'vk-available';
            $today_class = $is_today ? 'vk-today' : '';
            $past_class = $is_past ? 'vk-past' : '';

            $cell = '<td class="vk-day ' . esc_attr("$color_class $today_class $past_class") . '" data-date="' . esc_attr($date) . '" data-weekday="' . esc_attr($weekday) . '">';
            $cell .= '<strong>' . date_i18n('d.m.', $timestamp) . '</strong><br>';
            $cell .= '<div class="status-text">' . esc_html($display_status) . '</div>';
            $cell .= '<textarea class="day-note" data-date="' . esc_attr($date) . '">' . esc_textarea($note) . '</textarea>';
            $cell .= '</td>';

            $week_row[$index] = $cell;
        }

        echo '<tr>' . implode('', $week_row) . '</tr>';
    }

    echo '</tbody></table></div></div>';
}
