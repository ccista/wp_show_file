// Показывать название шаблона в админ-панели для админов
add_action('wp_footer', 'show_template_name');
function show_template_name() {
    if (current_user_can('administrator')) {
        global $template;
        echo '<div style="position:fixed; bottom:10px; right:10px; background:#000; color:#fff; padding:5px 10px; z-index:9999; font-size:12px;">';
        echo 'Шаблон: ' . basename($template);
        echo '</div>';
    }
}
/******  *******/
