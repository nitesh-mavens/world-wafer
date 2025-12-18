<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ProcessFlowTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ProcessFlowTable Test Case
 */
class ProcessFlowTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\ProcessFlowTable
     */
    public $ProcessFlow;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.process_flow'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('ProcessFlow') ? [] : ['className' => ProcessFlowTable::class];
        $this->ProcessFlow = TableRegistry::get('ProcessFlow', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->ProcessFlow);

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
}
