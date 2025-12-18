<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\PermissionHistoryNewTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\PermissionHistoryNewTable Test Case
 */
class PermissionHistoryNewTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\PermissionHistoryNewTable
     */
    public $PermissionHistoryNew;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.permission_history_new',
        'app.permissions',
        'app.roles'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('PermissionHistoryNew') ? [] : ['className' => PermissionHistoryNewTable::class];
        $this->PermissionHistoryNew = TableRegistry::get('PermissionHistoryNew', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->PermissionHistoryNew);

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
