<?php
require __DIR__ . '/../config/data.php';
require __DIR__ . '/../includes/icons.php';

$active           = 'services';
$slug             = 'inventory-management';
$page_title       = $SERVICES[$slug]['title'] . ' Development';
$page_description = $SERVICES[$slug]['short'];
$page_path        = '/services/inventory-management.php';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/service-detail-body.php';
require __DIR__ . '/../includes/footer.php';
