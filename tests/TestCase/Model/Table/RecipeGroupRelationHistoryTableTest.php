<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\RecipeGroupRelationHistoryTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\RecipeGroupRelationHistoryTable Test Case
 */
class RecipeGroupRelationHistoryTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\RecipeGroupRelationHistoryTable
     */
    public $RecipeGroupRelationHistory;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.recipe_group_relation_history',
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
        'app.tools_left',
        'app.tools_area',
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
        $config = TableRegistry::exists('RecipeGroupRelationHistory') ? [] : ['className' => RecipeGroupRelationHistoryTable::class];
        $this->RecipeGroupRelationHistory = TableRegistry::get('RecipeGroupRelationHistory', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->RecipeGroupRelationHistory);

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
