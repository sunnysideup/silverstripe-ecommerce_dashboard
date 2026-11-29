<?php

use SilverStripe\Admin\CMSMenu;

if (isset($_SERVER['REQUEST_URI']) && str_starts_with($_SERVER['REQUEST_URI'], '/admin/')) {
    CMSMenu::remove_menu_item('Dashboard');
}
