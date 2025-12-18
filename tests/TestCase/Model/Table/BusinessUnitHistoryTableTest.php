<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\BusinessUnitHistoryTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\BusinessUnitHistoryTable Test Case
 */
class BusinessUnitHistoryTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\BusinessUnitHistoryTable
     */
    public $BusinessUnitHistory;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.business_unit_history',
        'app.business_units',
        'app.departments',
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
        'app.tools_area',
        'app.recipe_group_relations',
        'app.recipe_groups',
        'app.wafer_types',
        'app.tool_equivalent_ids',
        'app.recipe_parameter_values',
        'app.recipe_parameters',
        'app.recipe_dependent_ids',
        'app.recipes_inner',
        'app.tools_left',
        'app.recipes_left',
        'app.wafer_details',
        'app.required_documents',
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
        $config = TableRegistry::exists('BusinessUnitHistory') ? [] : ['className' => BusinessUnitHistoryTable::class];
        $this->BusinessUnitHistory = TableRegistry::get('BusinessUnitHistory', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->BusinessUnitHistory);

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
