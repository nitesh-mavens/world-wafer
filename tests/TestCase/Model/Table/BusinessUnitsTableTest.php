<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\BusinessUnitsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\BusinessUnitsTable Test Case
 */
class BusinessUnitsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\BusinessUnitsTable
     */
    public $BusinessUnits;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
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
        'app.process_parameters_left',
        'app.measurement_type',
        'app.measurement_type_values',
        'app.process_type_left',
        'app.recipe_parameter_values',
        'app.recipe_parameters',
        'app.recipe_parameter_values_left',
        'app.tools_area',
        'app.sites',
        'app.recipe_group_relations',
        'app.recipe_groups',
        'app.wafer_types',
        'app.tool_equivalent_ids',
        'app.recipe_dependent_ids',
        'app.recipes_inner',
        'app.tools_left',
        'app.recipes_left',
        'app.wafer_details',
        'app.required_documents',
        'app.order_notes',
        'app.order_history',
        'app.order_detail_history',
        'app.order_lot_detail_history',
        'app.wafer_detail_history',
        'app.orders_left',
        'app.order_history_new',
        'app.users_left',
        'app.wafer_types_left',
        'app.order_history_ver_count',
        'app.order_history_to_ver_count',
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
        $config = TableRegistry::exists('BusinessUnits') ? [] : ['className' => BusinessUnitsTable::class];
        $this->BusinessUnits = TableRegistry::get('BusinessUnits', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->BusinessUnits);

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
     * Test beforeFind method
     *
     * @return void
     */
    public function testBeforeFind()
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
     * Test validationUser method
     *
     * @return void
     */
    public function testValidationUser()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test validationStatus method
     *
     * @return void
     */
    public function testValidationStatus()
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
