<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\UploadFlowTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\UploadFlowTable Test Case
 */
class UploadFlowTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\UploadFlowTable
     */
    public $UploadFlow;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.UploadFlow',
        'app.Orders',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::getTableLocator()->exists('UploadFlow') ? [] : ['className' => UploadFlowTable::class];
        $this->UploadFlow = TableRegistry::getTableLocator()->get('UploadFlow', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->UploadFlow);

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
