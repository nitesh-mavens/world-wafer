<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ToolEquivalentIdsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ToolEquivalentIdsTable Test Case
 */
class ToolEquivalentIdsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\ToolEquivalentIdsTable
     */
    public $ToolEquivalentIds;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.tool_equivalent_ids',
        'app.tools',
        'app.process_type',
        'app.process_parameters',
        'app.process_parameter_values',
        'app.business_units',
        'app.tools_equivalents'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('ToolEquivalentIds') ? [] : ['className' => ToolEquivalentIdsTable::class];
        $this->ToolEquivalentIds = TableRegistry::get('ToolEquivalentIds', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->ToolEquivalentIds);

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
