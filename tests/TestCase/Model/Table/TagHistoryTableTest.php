<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\TagHistoryTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\TagHistoryTable Test Case
 */
class TagHistoryTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\TagHistoryTable
     */
    public $TagHistory;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.tag_history',
        'app.tags',
        'app.sites'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('TagHistory') ? [] : ['className' => TagHistoryTable::class];
        $this->TagHistory = TableRegistry::get('TagHistory', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->TagHistory);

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
