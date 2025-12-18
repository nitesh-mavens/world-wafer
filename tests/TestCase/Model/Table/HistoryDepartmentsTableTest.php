<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\HistoryDepartmentsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\HistoryDepartmentsTable Test Case
 */
class HistoryDepartmentsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\HistoryDepartmentsTable
     */
    public $HistoryDepartments;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.history_departments',
        'app.departments',
        'app.business_units',
        'app.tools',
        'app.process_type',
        'app.process_parameters',
        'app.users',
        'app.user_roles',
        'app.messages',
        'app.orders',
        'app.order_details',
        'app.order_lot_details',
        'app.recipes',
        'app.recipe_parameter_values',
        'app.recipe_parameters',
        'app.process_parameter_values',
        'app.recipe_group_relations',
        'app.recipe_groups',
        'app.wafer_types',
        'app.tools_left',
        'app.tools_area',
        'app.recipes_left',
        'app.wafer_details',
        'app.users_left',
        'app.wafer_types_left',
        'app.order_status_documents',
        'app.groups',
        'app.approver_emails',
        'app.approver_users',
        'app.sales_people',
        'app.ship_people',
        'app.purchase_people'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('HistoryDepartments') ? [] : ['className' => HistoryDepartmentsTable::class];
        $this->HistoryDepartments = TableRegistry::get('HistoryDepartments', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->HistoryDepartments);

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
