<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\UploadFlowLotDetailsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\UploadFlowLotDetailsTable Test Case
 */
class UploadFlowLotDetailsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\UploadFlowLotDetailsTable
     */
    public $UploadFlowLotDetails;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.UploadFlowLotDetails',
        'app.UploadFlows',
        'app.Orders',
        'app.Lots',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::getTableLocator()->exists('UploadFlowLotDetails') ? [] : ['className' => UploadFlowLotDetailsTable::class];
        $this->UploadFlowLotDetails = TableRegistry::getTableLocator()->get('UploadFlowLotDetails', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->UploadFlowLotDetails);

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
