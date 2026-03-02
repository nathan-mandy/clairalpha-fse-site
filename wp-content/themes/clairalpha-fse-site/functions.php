<?php

$inc = sprintf('%s/includes/', get_stylesheet_directory());
$blocks = sprintf('%s/blocks/', $inc);
$blog = sprintf('%s/blog', $inc);

$career = sprintf('%s/career', $inc);
$portfolio = sprintf('%s/portfolio', $inc);

$event = sprintf('%s/events', $inc);

require_once $inc . 'child_views.php';
require_once $inc . 'enqueuer.php';
require_once $inc . 'dashboard-settings.php';
require_once $inc . 'import-patterns.php';

require_once $blog . '/template.php';

require_once $career . '/template.php';

require_once $portfolio . '/template.php';

require_once $event . '/template.php';

require_once $blocks . '/post-card.php';

require_once $blocks . '/event-card.php';
