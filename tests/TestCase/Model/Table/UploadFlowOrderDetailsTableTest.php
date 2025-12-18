<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\UploadFlowOrderDetailsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\UploadFlowOrderDetailsTable Test Case
 */
class UploadFlowOrderDetailsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\UploadFlowOrderDetailsTable
     */
    public $UploadFlowOrderDetails;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.UploadFlowOrderDetails',
        'app.UploadFlows',
        'app.OrderLotDetails',
        'app.Orders',
        'app.Recipes',
        'app.PreviousRecipes',
        'app.OrderSites',
        'app.Dependents',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::getTableLocator()->exists('UploadFlowOrderDetails') ? [] : ['className' => UploadFlowOrderDetailsTable::class];
        $this->UploadFlowOrderDetails = TableRegistry::getTableLocator()->get('UploadFlowOrderDetails', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->UploadFlowOrderDetails);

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
