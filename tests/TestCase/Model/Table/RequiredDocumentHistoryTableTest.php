<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\RequiredDocumentHistoryTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\RequiredDocumentHistoryTable Test Case
 */
class RequiredDocumentHistoryTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\RequiredDocumentHistoryTable
     */
    public $RequiredDocumentHistory;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.required_document_history',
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
        'app.recipe_parameter_values',
        'app.recipe_parameters',
        'app.tools_left',
        'app.recipes_left',
        'app.wafer_details',
        'app.required_documents',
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
        $config = TableRegistry::exists('RequiredDocumentHistory') ? [] : ['className' => RequiredDocumentHistoryTable::class];
        $this->RequiredDocumentHistory = TableRegistry::get('RequiredDocumentHistory', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->RequiredDocumentHistory);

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
