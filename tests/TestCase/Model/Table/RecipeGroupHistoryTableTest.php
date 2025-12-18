<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\RecipeGroupHistoryTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\RecipeGroupHistoryTable Test Case
 */
class RecipeGroupHistoryTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\RecipeGroupHistoryTable
     */
    public $RecipeGroupHistory;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.recipe_group_history',
        'app.recipe_groups',
        'app.recipe_group_relations',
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
        'app.tools_left',
        'app.tools_area',
        'app.wafer_details',
        'app.required_documents',
        'app.users_left',
        'app.wafer_types',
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
        $config = TableRegistry::exists('RecipeGroupHistory') ? [] : ['className' => RecipeGroupHistoryTable::class];
        $this->RecipeGroupHistory = TableRegistry::get('RecipeGroupHistory', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->RecipeGroupHistory);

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
