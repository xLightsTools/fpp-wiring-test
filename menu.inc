<?php
$menuEntries = Array(
    Array('text' => 'Wiring Viewer Display Testing', 'type' => 'status', 'page' => 'test.php', 'wrap' => 1),
    Array('text' => 'Wiring Viewer Display Testing - Help', 'type' => 'help', 'page' => 'https://github.com/xLightsTools/fpp-wiring-test', 'wrap' => 1)
);
foreach ($menuEntries as $entry) {
    if ($entry['type'] != $menu) continue;
    if (preg_match('/^http.?:\/\//', $entry['page']))
        printf("<li><a href='%s' target='_blank'>%s</a></li>\n", $entry['page'], $entry['text']);
    else
        printf("<li><a href='plugin.php?plugin=%s&page=%s'>%s</a></li>\n", $plugin, $entry['page'], $entry['text']);
}
?>
