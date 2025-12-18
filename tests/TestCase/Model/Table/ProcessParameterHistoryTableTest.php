<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ProcessParameterHistoryTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ProcessParameterHistoryTable Test Case
 */
class ProcessParameterHistoryTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\ProcessParameterHistoryTable
     */
    public $ProcessParameterHistory;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.process_parameter_history',
        'app.process_parameters',
        'app.process_type',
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
        'app.tools_area',
        'app.recipe_group_relations',
        'app.recipe_groups',
        'app.wafer_types',
        'app.recipe_parameter_values',
        'app.recipe_parameters',
        'app.process_parameter_values',
        'app.tools_left',
        'app.recipes_left',
        'app.wafer_details',
        'app.required_documents',
        'app.users_left',
        'app.wafer_types_left',
        'app.order_status_documents',
        'app.groups',
        'app.process_types',
        'app.measurement_types'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('ProcessParameterHistory') ? [] : ['className' => ProcessParameterHistoryTable::class];
        $this->ProcessParameterHistory = TableRegistry::get('ProcessParameterHistory', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->ProcessParameterHistory);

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
