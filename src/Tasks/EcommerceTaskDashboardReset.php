<?php

namespace Sunnysideup\EcommerceDashboard\Tasks;

use Symfony\Component\Console\Input\InputInterface;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Command\Command;
use SilverStripe\Dev\BuildTask;
use SilverStripe\ORM\DB;

/**
 * Adds all members, who have bought something, to the customer group.
 *
 * @author: Nicolaas [at] Sunny Side Up .co.nz
 * @package: ecommerce
 * @sub-package: tasks
 * @inspiration: Silverstripe Ltd, Jeremy
 */
class EcommerceTaskDashboardReset extends BuildTask
{
    protected string $title = 'Reset all dashboard settings';

    protected static string $description = 'Resets all data set for the dashboard customisation.  There is NO undo!';

    protected $tables = [
        'DashboardBlogEntryPanel',
        'DashboardGoogleAnalyticsPanel',
        'DashboardGridFieldPanel',
        'DashboardModelAdminPanel',
        'DashboardPanel',
        'DashboardPanelDataObject',
        'DashboardQuickLink',
        'DashboardRecentEditsPanel',
        'DashboardRecentFilesPanel',
        'DashboardRSSFeedPanel',
        'DashboardSectionEditorPanel',
        'DashboardWeatherPanel',
        'EcommerceDashboardPanel',
        'EcommerceDashboardPanelFavouriteProducts',
        'EcommerceDashboardPanelLatestOrders',
        'EcommerceDashboardPanelOrderCount',
        'EcommerceDashboardPanelSearchHistory',
    ];

    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        foreach ($this->tables as $table) {
            DB::alteration_message('deleting ' . $table, 'deleted');
            DB::query('DELETE FROM ' . $table . ';');
        }
        DB::alteration_message('------------------ END ------------------');
        return Command::SUCCESS;
    }
}
