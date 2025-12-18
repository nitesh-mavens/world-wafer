<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\LanguageSettingHistoryTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\LanguageSettingHistoryTable Test Case
 */
class LanguageSettingHistoryTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\LanguageSettingHistoryTable
     */
    public $LanguageSettingHistory;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.language_setting_history',
        'app.language_settings'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('LanguageSettingHistory') ? [] : ['className' => LanguageSettingHistoryTable::class];
        $this->LanguageSettingHistory = TableRegistry::get('LanguageSettingHistory', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->LanguageSettingHistory);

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
