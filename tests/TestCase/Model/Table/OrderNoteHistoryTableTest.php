<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\OrderNoteHistoryTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\OrderNoteHistoryTable Test Case
 */
class OrderNoteHistoryTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\OrderNoteHistoryTable
     */
    public $OrderNoteHistory;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.order_note_history',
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
        'app.tool_equivalent_ids',
        'app.recipe_parameter_values',
        'app.recipe_parameters',
        'app.recipe_parameter_values_left',
        'app.recipe_dependent_ids',
        'app.recipes_inner',
        'app.tools_left',
        'app.recipes_left',
        'app.wafer_details',
        'app.required_documents',
        'app.order_notes',
        'app.users_left',
        'app.wafer_types_left',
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
        $config = TableRegistry::exists('OrderNoteHistory') ? [] : ['className' => OrderNoteHistoryTable::class];
        $this->OrderNoteHistory = TableRegistry::get('OrderNoteHistory', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->OrderNoteHistory);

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
