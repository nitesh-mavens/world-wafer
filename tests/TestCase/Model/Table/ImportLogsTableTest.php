<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ImportLogsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ImportLogsTable Test Case
 */
class ImportLogsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\ImportLogsTable
     */
    public $ImportLogs;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.import_logs'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('ImportLogs') ? [] : ['className' => ImportLogsTable::class];
        $this->ImportLogs = TableRegistry::get('ImportLogs', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->ImportLogs);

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
