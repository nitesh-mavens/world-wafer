<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ImecSettingHistoryTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ImecSettingHistoryTable Test Case
 */
class ImecSettingHistoryTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\ImecSettingHistoryTable
     */
    public $ImecSettingHistory;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.imec_setting_history',
        'app.imec_settings',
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
        $config = TableRegistry::exists('ImecSettingHistory') ? [] : ['className' => ImecSettingHistoryTable::class];
        $this->ImecSettingHistory = TableRegistry::get('ImecSettingHistory', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->ImecSettingHistory);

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
