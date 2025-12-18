<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\NotificationReadStatusTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\NotificationReadStatusTable Test Case
 */
class NotificationReadStatusTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\NotificationReadStatusTable
     */
    public $NotificationReadStatus;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.notification_read_status',
        'app.notifications',
        'app.orders',
        'app.order_details',
        'app.order_lot_details',
        'app.recipes',
        'app.tools',
        'app.process_type',
        'app.process_parameters',
        'app.users',
        'app.user_roles',
        'app.messages',
        'app.process_parameter_values',
        'app.business_units',
        'app.departments',
        'app.tools_area',
        'app.recipe_parameter_values',
        'app.recipe_parameters',
        'app.recipes_left',
        'app.wafer_details',
        'app.wafer_types',
        'app.order_status_documents'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('NotificationReadStatus') ? [] : ['className' => NotificationReadStatusTable::class];
        $this->NotificationReadStatus = TableRegistry::get('NotificationReadStatus', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->NotificationReadStatus);

        parent::tearDown();
    }

    /**
     * Test initialize method
     *
     * @return void
     */
    public function testInitialize()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test validationDefault method
     *
     * @return void
     */
    public function testValidationDefault()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     */
    public function testBuildRules()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
