<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\OrderHistoryTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\OrderHistoryTable Test Case
 */
class OrderHistoryTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\OrderHistoryTable
     */
    public $OrderHistory;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.order_history',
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
        'app.groups',
        'app.process_parameter_values',
        'app.business_units',
        'app.departments',
        'app.tools_area',
        'app.recipe_group_relations',
        'app.recipe_groups',
        'app.wafer_types',
        'app.recipe_parameter_values',
        'app.recipe_parameters',
        'app.tools_left',
        'app.recipes_left',
        'app.wafer_details',
        'app.users_left',
        'app.wafer_types_left',
        'app.order_status_documents',
        'app.requests',
        'app.user_sessions'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('OrderHistory') ? [] : ['className' => OrderHistoryTable::class];
        $this->OrderHistory = TableRegistry::get('OrderHistory', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->OrderHistory);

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
