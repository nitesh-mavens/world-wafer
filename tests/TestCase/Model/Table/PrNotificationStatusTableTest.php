<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\PrNotificationStatusTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\PrNotificationStatusTable Test Case
 */
class PrNotificationStatusTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\PrNotificationStatusTable
     */
    public $PrNotificationStatus;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.pr_notification_status',
        'app.pr_notifications',
        'app.records',
        'app.user_roles',
        'app.users',
        'app.business_units',
        'app.departments',
        'app.business_units_left',
        'app.sites',
        'app.bu',
        'app.tools',
        'app.process_type',
        'app.process_parameters',
        'app.process_parameter_values',
        'app.process_parameters_left',
        'app.measurement_type',
        'app.measurement_type_values',
        'app.process_type_left',
        'app.recipe_parameter_values',
        'app.recipes',
        'app.recipe_parameters',
        'app.recipe_parameter_values_left',
        'app.recipe_group_relations',
        'app.recipe_groups',
        'app.orders',
        'app.order_details',
        'app.order_lot_details',
        'app.recipes_left',
        'app.recipe_dependent_ids',
        'app.recipes_inner',
        'app.sites_left',
        'app.tools_left',
        'app.tools_area',
        'app.tool_equivalent_ids',
        'app.order_details_new',
        'app.messages',
        'app.groups',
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
        'app.roleusers',
        'app.users1',
        'app.wafer_types_left',
        'app.order_history_ver_count',
        'app.order_history_to_ver_count',
        'app.order_transport_status',
        'app.wafer_types',
        'app.order_status_documents',
        'app.departments_left',
        'app.department_merge',
        'app.order_request_ids',
        'app.synonym_values',
        'app.synonyms'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('PrNotificationStatus') ? [] : ['className' => PrNotificationStatusTable::class];
        $this->PrNotificationStatus = TableRegistry::get('PrNotificationStatus', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->PrNotificationStatus);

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
