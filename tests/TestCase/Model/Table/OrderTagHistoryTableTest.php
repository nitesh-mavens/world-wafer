<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\OrderTagHistoryTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\OrderTagHistoryTable Test Case
 */
class OrderTagHistoryTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\OrderTagHistoryTable
     */
    public $OrderTagHistory;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.order_tag_history',
        'app.order_tags',
        'app.orders',
        'app.order_details',
        'app.order_lot_details',
        'app.recipes',
        'app.tools',
        'app.process_type',
        'app.process_parameters',
        'app.users',
        'app.user_roles',
        'app.business_units',
        'app.departments',
        'app.business_units_left',
        'app.sites',
        'app.bu',
        'app.department_merge',
        'app.roleusers',
        'app.priority',
        'app.messages',
        'app.groups',
        'app.process_parameter_values',
        'app.process_parameters_left',
        'app.measurement_type',
        'app.measurement_type_values',
        'app.process_type_left',
        'app.recipe_parameter_values',
        'app.recipe_parameters',
        'app.recipe_parameter_values_left',
        'app.synonym_values',
        'app.synonyms',
        'app.process_parameter_values1',
        'app.tools_area',
        'app.recipe_group_relations',
        'app.recipe_groups',
        'app.wafer_types',
        'app.tool_equivalent_ids',
        'app.recipe_dependent_ids',
        'app.recipes_inner',
        'app.sites_left',
        'app.tools_left',
        'app.recipes_left',
        'app.order_details_new',
        'app.wafer_details',
        'app.required_documents',
        'app.order_notes',
        'app.order_history',
        'app.order_detail_history',
        'app.required_document_history',
        'app.order_lot_detail_history',
        'app.wafer_detail_history',
        'app.orders_left',
        'app.order_history_new',
        'app.users_left',
        'app.users1',
        'app.wafer_types_left',
        'app.order_history_ver_count',
        'app.order_history_to_ver_count',
        'app.order_transport_status',
        'app.order_status_documents',
        'app.departments_left',
        'app.order_request_ids',
        'app.tags'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('OrderTagHistory') ? [] : ['className' => OrderTagHistoryTable::class];
        $this->OrderTagHistory = TableRegistry::get('OrderTagHistory', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->OrderTagHistory);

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
