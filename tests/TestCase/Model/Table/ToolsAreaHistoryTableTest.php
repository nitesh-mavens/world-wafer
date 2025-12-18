<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ToolsAreaHistoryTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ToolsAreaHistoryTable Test Case
 */
class ToolsAreaHistoryTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\ToolsAreaHistoryTable
     */
    public $ToolsAreaHistory;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.tools_area_history',
        'app.tools_areas'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('ToolsAreaHistory') ? [] : ['className' => ToolsAreaHistoryTable::class];
        $this->ToolsAreaHistory = TableRegistry::get('ToolsAreaHistory', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->ToolsAreaHistory);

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
