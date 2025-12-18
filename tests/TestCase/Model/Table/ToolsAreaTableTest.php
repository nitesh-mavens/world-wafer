<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ToolsAreaTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ToolsAreaTable Test Case
 */
class ToolsAreaTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\ToolsAreaTable
     */
    public $ToolsArea;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.tools_area'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('ToolsArea') ? [] : ['className' => ToolsAreaTable::class];
        $this->ToolsArea = TableRegistry::get('ToolsArea', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->ToolsArea);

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
