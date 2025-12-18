<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\PermissionHistoryTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\PermissionHistoryTable Test Case
 */
class PermissionHistoryTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\PermissionHistoryTable
     */
    public $PermissionHistory;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.permission_history'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('PermissionHistory') ? [] : ['className' => PermissionHistoryTable::class];
        $this->PermissionHistory = TableRegistry::get('PermissionHistory', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->PermissionHistory);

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
     * Test defaultConnectionName method
     *
     * @return void
     */
    public function testDefaultConnectionName()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
