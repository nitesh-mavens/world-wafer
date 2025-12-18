<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\DocumentsCategoryHistoryTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\DocumentsCategoryHistoryTable Test Case
 */
class DocumentsCategoryHistoryTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\DocumentsCategoryHistoryTable
     */
    public $DocumentsCategoryHistory;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.documents_category_history',
        'app.documents_categories'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('DocumentsCategoryHistory') ? [] : ['className' => DocumentsCategoryHistoryTable::class];
        $this->DocumentsCategoryHistory = TableRegistry::get('DocumentsCategoryHistory', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->DocumentsCategoryHistory);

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
