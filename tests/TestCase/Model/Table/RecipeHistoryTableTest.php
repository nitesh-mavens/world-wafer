<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\RecipeHistoryTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\RecipeHistoryTable Test Case
 */
class RecipeHistoryTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\RecipeHistoryTable
     */
    public $RecipeHistory;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.recipe_history',
        'app.recipes',
        'app.tools',
        'app.process_type',
        'app.process_parameters',
        'app.users',
        'app.user_roles',
        'app.messages',
        'app.orders',
        'app.order_details',
        'app.order_lot_details',
        'app.recipes_left',
        'app.recipe_parameter_values',
        'app.recipe_parameters',
        'app.process_parameter_values',
        'app.business_units',
        'app.departments',
        'app.recipe_group_relations',
        'app.recipe_groups',
        'app.wafer_types',
        'app.recipe_dependent_ids',
        'app.recipes_inner',
        'app.tools_left',
        'app.tools_area',
        'app.tool_equivalent_ids',
        'app.wafer_details',
        'app.required_documents',
        'app.users_left',
        'app.wafer_types_left',
        'app.order_status_documents',
        'app.groups',
        'app.pds',
        'app.recipe_depds'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('RecipeHistory') ? [] : ['className' => RecipeHistoryTable::class];
        $this->RecipeHistory = TableRegistry::get('RecipeHistory', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->RecipeHistory);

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
