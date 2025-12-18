<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\WaferTypeHistoryTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\WaferTypeHistoryTable Test Case
 */
class WaferTypeHistoryTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\WaferTypeHistoryTable
     */
    public $WaferTypeHistory;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.wafer_type_history',
        'app.wafer_types',
        'app.users',
        'app.user_roles',
        'app.messages',
        'app.orders',
        'app.order_details',
        'app.order_lot_details',
        'app.recipes',
        'app.tools',
        'app.process_type',
        'app.process_parameters',
        'app.process_parameter_values',
        'app.business_units',
        'app.departments',
        'app.tools_area',
        'app.recipe_group_relations',
        'app.recipe_groups',
        'app.recipe_parameter_values',
        'app.recipe_parameters',
        'app.tools_left',
        'app.recipes_left',
        'app.wafer_details',
        'app.users_left',
        'app.wafer_types_left',
        'app.order_status_documents',
        'app.groups'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('WaferTypeHistory') ? [] : ['className' => WaferTypeHistoryTable::class];
        $this->WaferTypeHistory = TableRegistry::get('WaferTypeHistory', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->WaferTypeHistory);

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
